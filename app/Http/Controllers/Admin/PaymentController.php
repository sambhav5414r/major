<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View as FacadesView;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $showDeleted = $request->input('view') === 'deleted';
        $query = Payment::with(['user', 'product'])->latest();

        if ($showDeleted) {
            $query->onlyTrashed();
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('razorpay_payment_id', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $payments = $query->get();

        $stats = [
            'total' => Payment::count(),
            'completed' => Payment::completed()->count(),
            'pending' => Payment::pending()->count(),
            'failed' => Payment::failed()->count(),
            'deleted' => Payment::onlyTrashed()->count(),
            'total_amount' => Payment::completed()->sum('amount'),
        ];

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.payment.list', compact('payments', 'showDeleted'))->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        return view('admin.pages.payment.index', compact('payments', 'stats', 'showDeleted'));
    }

    public function show(Payment $payment)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        return view('admin.pages.payment.show', compact('payment'));
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $request->validate([
            'status' => 'required|in:pending,completed,failed,refunded',
        ]);

        DB::transaction(function () use ($payment, $request) {
            $payment->update(['status' => $request->status]);

            $order = $payment->order;
            if ($order) {
                $order->update([
                    'status' => $request->status,
                    'shipping_status' => $this->resolveShippingStatusFromOrderStatus($request->status, $order->shipping_status),
                ]);
            }
        });

        return back()->with('success', 'Payment status updated successfully');
    }

    public function updateShipping(Request $request, Payment $payment)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $request->validate([
            'shipping_status' => 'required|in:processing,shipped,out_for_delivery,delivered',
            'current_location' => 'nullable|string|max:255',
        ]);

        $order = $payment->order;
        if ($order) {
            $orderStatus = $this->resolveOrderStatusFromShippingStatus($request->shipping_status);

            $order->update([
                'shipping_status' => $request->shipping_status,
                'current_location' => $request->current_location,
                'status' => $orderStatus,
            ]);

            $payment->update(['status' => $orderStatus]);
        }

        return back()->with('success', 'Shipping status updated successfully');
    }

    public function destroy(Payment $payment)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment record deleted successfully');
    }

    public function restore($paymentId)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        Payment::onlyTrashed()->findOrFail($paymentId)->restore();

        return back()->with('success', 'Payment record recovered successfully');
    }

    public function createOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'checkout_type' => 'nullable|string',
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email',
            'contact' => 'required|string|min:10|max:15',
            'address' => 'required|string|min:10|max:500',
            'payment_method' => 'required|in:upi,card,netbanking',
        ]);

        $amount = 0;
        if ($request->product_id) {
            $product = \App\Models\Product::findOrFail($request->product_id);
            $amount = $product->price;
        } else {
            // For cart checkout - get user ID if logged in
            $userId = auth()->check() ? auth()->id() : null;
            if ($userId) {
                $cartItems = \App\Models\Cart::where('user_id', $userId)->with('product')->get();
                $amount = $cartItems->sum(function ($item) {
                    return $item->product->price * $item->quantity;
                });
            }

            if ($amount <= 0) {
                return response()->json(['error' => 'Cart is empty or no items selected'], 400);
            }
        }

        // Demo implementation - in real app use Razorpay PHP SDK
        $demoOrderId = 'order_'.uniqid();

        return response()->json([
            'id' => $demoOrderId,
            'amount' => $amount * 100, // in paise
            'currency' => 'INR',
            'success' => true,
        ]);
    }

    public function verifyPayment(Request $request)
    {
        // For demo, we assume payment is successful
        $user = auth()->check() ? auth()->user() : null;
        $userId = $user ? $user->id : null;

        $email = $request->email;
        $name = $request->name;
        $contact = $request->contact;
        $address = $request->address;

        // Make Razorpay fields optional for direct simulation
        $orderId = $request->razorpay_order_id ?? 'DEMO_ORDER_'.uniqid();
        $paymentId = $request->razorpay_payment_id ?? 'DEMO_PAY_'.uniqid();
        $signature = $request->razorpay_signature ?? 'DEMO_SIG_'.uniqid();

        $totalAmount = 0;
        $items = [];

        // Check if it's a cart checkout (guest or logged in)
        if ($request->checkout_type === 'cart') {
            if ($userId) {
                // Logged in user - get from database
                $cartItems = \App\Models\Cart::where('user_id', $userId)->with('product')->get();
                $totalAmount = $cartItems->sum(function ($item) {
                    return $item->product->price * $item->quantity;
                });
                foreach ($cartItems as $item) {
                    $items[] = [
                        'product_id' => $item->product->id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price,
                    ];
                }
                \App\Models\Cart::where('user_id', $userId)->delete();
            } else {
                // Guest checkout - get from session
                $guestCart = session('guest_cart', []);
                foreach ($guestCart as $cartItem) {
                    $product = \App\Models\Product::find($cartItem['product_id']);
                    if ($product) {
                        $totalAmount += $product->price * $cartItem['quantity'];
                        $items[] = [
                            'product_id' => $product->id,
                            'quantity' => $cartItem['quantity'],
                            'price' => $product->price,
                        ];
                    }
                }
                session()->forget('guest_cart');
            }
        } elseif ($request->product_id) {
            // Single product checkout
            $product = \App\Models\Product::findOrFail($request->product_id);
            $totalAmount = $product->price;
            $items[] = [
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price,
            ];
        }

        if (empty($items)) {
            \Log::info('Checkout failed - empty items. UserId: '.$userId.', checkout_type: '.$request->checkout_type.', guest_cart: '.json_encode(session('guest_cart', [])));

            return response()->json(['success' => false, 'message' => 'No items to checkout. Please add items to cart.'], 400);
        }

        // Create Order
        $order = \App\Models\Order::create([
            'user_id' => $userId,
            'total_amount' => $totalAmount,
            'status' => 'completed',
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
            'billing_address' => $address,
            'contact_number' => $contact,
        ]);

        foreach ($items as $item) {
            $order->items()->create($item);
        }

        // Legacy Payment record for admin dashboard
        Payment::create([
            'user_id' => $userId,
            'product_id' => $items[0]['product_id'] ?? null,
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'amount' => $totalAmount,
            'currency' => 'INR',
            'name' => $name,
            'email' => $email,
            'contact' => $contact,
            'address' => $address,
            'status' => 'completed',
            'method' => $request->payment_method ?? 'Direct',
        ]);

        // Store contact in session for finding order later
        session(['last_contact' => $contact]);

        return response()->json([
            'success' => true,
            'message' => 'Payment verified successfully and order created.',
            'order_id' => $order->id,
        ]);
    }

    public function success()
    {
        $userId = auth()->check() ? auth()->id() : null;
        $latestOrder = \App\Models\Order::where('user_id', $userId)
            ->orWhere('contact_number', session('last_contact'))
            ->orderBy('created_at', 'desc')
            ->first();

        return view('user.payment-success', compact('latestOrder'));
    }

    public function failed()
    {
        return view('user.payment-failed');
    }

    // Order Status Pages
    public function allOrders(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $query = \App\Models\Order::with(['items.product', 'payment'])->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('razorpay_payment_id', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%")
                    ->orWhere('billing_address', 'like', "%{$search}%");
            });
        }

        $orders = $query->get();

        $stats = [
            'total' => \App\Models\Order::count(),
            'completed' => \App\Models\Order::completed()->count(),
            'pending' => \App\Models\Order::pending()->count(),
            'failed' => \App\Models\Order::failed()->count(),
            'refunded' => \App\Models\Order::refunded()->count(),
            'total_amount' => \App\Models\Order::completed()->sum('total_amount'),
        ];

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.orders.partials.table', compact('orders'))->render();

            return response()->json(['html' => $html]);
        }

        return view('admin.pages.orders.index', compact('orders', 'stats'))->with('status', 'all');
    }

    public function pending(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $query = \App\Models\Order::with(['items.product', 'payment'])->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%");
            });
        }

        $orders = $query->where('status', 'pending')->get();

        $stats = [
            'total' => \App\Models\Order::count(),
            'completed' => \App\Models\Order::completed()->count(),
            'pending' => \App\Models\Order::pending()->count(),
            'failed' => \App\Models\Order::failed()->count(),
            'refunded' => \App\Models\Order::refunded()->count(),
            'total_amount' => \App\Models\Order::completed()->sum('total_amount'),
        ];

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.orders.partials.table', compact('orders'))->render();

            return response()->json(['html' => $html]);
        }

        return view('admin.pages.orders.index', compact('orders', 'stats'))->with('status', 'pending');
    }

    public function completed(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $query = \App\Models\Order::with(['items.product', 'payment'])->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%");
            });
        }

        $orders = $query->where('status', 'completed')->get();

        $stats = [
            'total' => \App\Models\Order::count(),
            'completed' => \App\Models\Order::completed()->count(),
            'pending' => \App\Models\Order::pending()->count(),
            'failed' => \App\Models\Order::failed()->count(),
            'refunded' => \App\Models\Order::refunded()->count(),
            'total_amount' => \App\Models\Order::completed()->sum('total_amount'),
        ];

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.orders.partials.table', compact('orders'))->render();

            return response()->json(['html' => $html]);
        }

        return view('admin.pages.orders.index', compact('orders', 'stats'))->with('status', 'completed');
    }

    public function orderFailed(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $query = \App\Models\Order::with(['items.product', 'payment'])->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%");
            });
        }

        $orders = $query->where('status', 'failed')->get();

        $stats = [
            'total' => \App\Models\Order::count(),
            'completed' => \App\Models\Order::completed()->count(),
            'pending' => \App\Models\Order::pending()->count(),
            'failed' => \App\Models\Order::failed()->count(),
            'refunded' => \App\Models\Order::refunded()->count(),
            'total_amount' => \App\Models\Order::completed()->sum('total_amount'),
        ];

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.orders.partials.table', compact('orders'))->render();

            return response()->json(['html' => $html]);
        }

        return view('admin.pages.orders.index', compact('orders', 'stats'))->with('status', 'failed');
    }

    public function refunded(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $query = \App\Models\Order::with(['items.product', 'payment'])->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%");
            });
        }

        $orders = $query->where('status', 'refunded')->get();

        $stats = [
            'total' => \App\Models\Order::count(),
            'completed' => \App\Models\Order::completed()->count(),
            'pending' => \App\Models\Order::pending()->count(),
            'failed' => \App\Models\Order::failed()->count(),
            'refunded' => \App\Models\Order::refunded()->count(),
            'total_amount' => \App\Models\Order::completed()->sum('total_amount'),
        ];

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.orders.partials.table', compact('orders'))->render();

            return response()->json(['html' => $html]);
        }

        return view('admin.pages.orders.index', compact('orders', 'stats'))->with('status', 'refunded');
    }

    public function updateOrderStatus(Request $request, \App\Models\Order $order)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $request->validate([
            'status' => 'required|in:pending,completed,failed,refunded',
        ]);

        DB::transaction(function () use ($order, $request) {
            $order->update(['status' => $request->status]);

            $order->payment()?->update(['status' => $request->status]);

            $resolvedShippingStatus = $this->resolveShippingStatusFromOrderStatus($request->status, $order->shipping_status);
            if ($resolvedShippingStatus !== $order->shipping_status) {
                $order->update(['shipping_status' => $resolvedShippingStatus]);
            }
        });

        return back()->with('success', 'Order status updated successfully');
    }

    public function refundOrder(Request $request, \App\Models\Order $order)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'refunded']);

            $order->payment()?->update(['status' => 'refunded']);
        });

        return back()->with('success', 'Order marked as refunded');
    }

    public function destroyOrder(\App\Models\Order $order)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        if ($order->status !== 'failed') {
            return back()->with('error', 'Only failed orders can be deleted.');
        }

        DB::transaction(function () use ($order) {
            $payment = $order->payment;

            if ($payment) {
                $payment->delete();
            }

            $order->delete();
        });

        return back()->with('success', 'Failed order deleted successfully');
    }

    private function resolveOrderStatusFromShippingStatus(string $shippingStatus): string
    {
        return match ($shippingStatus) {
            'delivered' => 'completed',
            'processing', 'shipped', 'out_for_delivery' => 'pending',
            default => 'pending',
        };
    }

    private function resolveShippingStatusFromOrderStatus(string $orderStatus, ?string $currentShippingStatus = null): ?string
    {
        return match ($orderStatus) {
            'completed' => 'delivered',
            'pending' => in_array($currentShippingStatus, ['processing', 'shipped', 'out_for_delivery'], true) ? $currentShippingStatus : 'processing',
            'failed', 'refunded' => $currentShippingStatus,
            default => $currentShippingStatus,
        };
    }
}
