<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as FacadesView;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $query = Payment::with(['user', 'product'])->latest();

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
            'total_amount' => Payment::completed()->sum('amount'),
        ];

        if ($request->ajax()) {
            $html = FacadesView::make('admin.pages.payment.list', compact('payments'))->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        return view('admin.pages.payment.index', compact('payments', 'stats'));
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

        $payment->update(['status' => $request->status]);

        return back()->with('success', 'Payment status updated successfully');
    }

    public function destroy(Payment $payment)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Payment record deleted successfully');
    }

    public function createOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email',
            'contact' => 'required|string|min:10|max:15',
            'address' => 'required|string|min:10|max:500',
            'payment_method' => 'required|in:upi,card,netbanking,wallet',
        ], [
            'name.required' => 'Please enter your full name',
            'name.min' => 'Name must be at least 2 characters',
            'email.required' => 'Please enter your email address',
            'email.email' => 'Please enter a valid email address',
            'contact.required' => 'Please enter your phone number',
            'contact.min' => 'Phone number must be at least 10 digits',
            'address.required' => 'Please enter your delivery address',
            'address.min' => 'Address must be at least 10 characters',
            'payment_method.required' => 'Please select a payment method',
        ]);

        $product = \App\Models\Product::findOrFail($request->product_id);

        if (! $product->price || $product->price <= 0) {
            return response()->json(['error' => 'Invalid product price'], 400);
        }

        $demoOrderId = 'demo_order_'.uniqid();
        $demoPaymentId = 'demo_pay_'.uniqid();

        $paymentMethod = match ($request->payment_method) {
            'upi' => 'UPI',
            'card' => 'Card',
            'netbanking' => 'Net Banking',
            'wallet' => 'Wallet',
            default => 'UPI',
        };

        $payment = Payment::create([
            'user_id' => auth()->check() ? auth()->id() : null,
            'product_id' => $product->id,
            'razorpay_order_id' => $demoOrderId,
            'razorpay_payment_id' => $demoPaymentId,
            'amount' => $product->price,
            'currency' => 'INR',
            'name' => $request->name,
            'email' => $request->email,
            'contact' => $request->contact,
            'address' => $request->address,
            'status' => 'completed',
            'method' => $paymentMethod,
        ]);

        return response()->json([
            'demo_mode' => true,
            'order_id' => $demoOrderId,
            'payment_id' => $demoPaymentId,
            'success' => true,
        ]);
    }

    public function verifyPayment(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Payment verified successfully (Demo Mode)',
        ]);
    }

    public function success()
    {
        return view('user.payment-success');
    }

    public function failed()
    {
        return view('user.payment-failed');
    }
}
