<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Models\Footer;
use App\Models\Header;
use App\Models\HeroSection;
use App\Models\Order;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function home()
    {
        $heros = HeroSection::isActive()->get();
        $footer = $this->getFooter('home');

        return view('user.home', compact('heros', 'footer'));
    }

    public function about()
    {
        $header = $this->getHeader('about-us');
        $footer = $this->getFooter('about-us');

        return view('user.about', compact('header', 'footer'));
    }

    public function gallery()
    {
        $header = $this->getHeader('gallery');
        $footer = $this->getFooter('gallery');

        return view('user.gallery', compact('header', 'footer'));
    }

    public function contact()
    {
        $header = $this->getHeader('contact-us');
        $footer = $this->getFooter('contact-us');

        return view('user.contact', compact('header', 'footer'));
    }

    public function store(ContactRequest $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $data = $request->validated();
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();

            Contact::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your message! We will get back to you soon.',
            ]);
        }

        $data = $request->validated();
        $data['ip_address'] = $request->ip();
        $data['user_agent'] = $request->userAgent();

        Contact::create($data);

        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }

    public function blog()
    {
        $header = $this->getHeader('blog');

        return view('user.blog', compact('header'));
    }

    public function blogDetail($id)
    {
        $blogs = [
            1 => [
                'slug' => 'advanced-chapati-making-machine',
                'title' => 'Advanced Chapati Making Machine For Consistent Size & Soft Rotis',
                'image' => 'Product (3).jpg',
                'email' => 'hello.vertexenterprise@gmail.com',
                'website' => 'www.vertexenterprise.com',
                'date' => '21-Nov-2025',
                'excerpt' => 'This Advanced Chapati Making Machine makes chapati preparation very simple and fast.',
                'content' => [
                    'This Advanced Chapati Making Machine makes chapati preparation very simple and fast. Anyone can use it without any special skill. It helps you make soft, round, and same-size chapatis in large quantity every day. This machine saves time, reduces hard manual work, and gives smooth and quick chapati production.',
                    'This machine is perfect for hotels, restaurants, canteens, hostels, mess, catering services, and food industries. Wherever chapatis are required in bulk, this machine is a great help. It keeps the same quality and size of chapatis from morning to night, so customers get the best taste every time.',
                    'The machine is made from strong and long-lasting material. It requires very little maintenance and works with low electricity use, which helps you save money. You can easily set the chapati size and thickness as per your need. It runs smoothly and gives nonstop chapati output, making your kitchen work easier.',
                ],
                'features' => [
                    'Fast Production Capacity - Produces a large number of chapatis quickly to save time and increase output.',
                    'Hygienic & No Hand Touch - Chapatis are made without hand touch, keeping food clean and safe.',
                    'Saves Labour Cost - Reduces the need for many workers, helping you save money on labour.',
                    'Easy to Use - Simple operation anyone can run the machine without special training.',
                    'Low Electricity Use - Consumes less power, helping you reduce running cost.',
                    'Adjustable Size & Thickness - You can set chapati size and thickness as per your requirement.',
                ],
            ],

            2 => [
                'slug' => 'energy-efficient-dough-ball-cutting-machine',
                'title' => 'Energy-Efficient Dough Ball Cutting Machine For Fast Output',
                'image' => 'Product (4).png',
                'email' => 'hello.vertexenterprise@gmail.com',
                'website' => 'www.vertexenterprise.com',
                'date' => '11-Nov-2025',
                'excerpt' => 'Energy-efficient dough ball cutting machine for fast output.',
                'content' => [
                    'Detailed description for Dough Ball Cutting Machine...',
                ],
                'features' => [],
            ],
        ];

        $blog = $blogs[$id] ?? abort(404);

        $header = $this->getHeader('blog-detail');

        return view('user.blog-detail', compact('blog', 'header'));
    }

    public function service()
    {
        $header = $this->getHeader('service');

        return view('user.service');
    }

    public function warranty(Request $request)
    {
        $header = $this->getHeader('warranty');
        $warrantyLookup = null;

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'invoice_number' => ['required', 'string', 'max:50'],
                'contact_number' => ['required', 'string', 'max:20'],
            ]);

            $invoiceId = $this->extractInvoiceId($validated['invoice_number']);
            $normalizedInputContact = $this->normalizePhone($validated['contact_number']);

            $order = $invoiceId
                ? Order::with(['items.product', 'payment'])->find($invoiceId)
                : null;

            if (! $order || ! $normalizedInputContact || ! $this->contactMatchesOrder($order, $normalizedInputContact)) {
                return view('user.warranty', compact('header'))->withErrors([
                    'invoice_number' => 'We could not find a matching warranty record for that invoice number and phone number.',
                ])->withInput();
            }

            $itemSummaries = $order->items->map(function ($item) use ($order) {
                $warrantyMonths = max((int) ($item->product->warranty_months ?? 12), 1);
                $startDate = $order->created_at->copy()->startOfDay();
                $expiryDate = $startDate->copy()->addMonthsNoOverflow($warrantyMonths);
                $isActive = now()->lte($expiryDate->copy()->endOfDay());

                return [
                    'title' => $item->product->title,
                    'quantity' => $item->quantity,
                    'warranty_months' => $warrantyMonths,
                    'purchase_date' => $startDate,
                    'expiry_date' => $expiryDate,
                    'is_active' => $isActive,
                    'days_left' => now()->diffInDays($expiryDate, false),
                ];
            });

            $latestExpiry = $itemSummaries->max('expiry_date');
            $hasActiveWarranty = $itemSummaries->contains(fn ($item) => $item['is_active']);

            $warrantyLookup = [
                'invoice_number' => 'INV-'.str_pad($order->id, 6, '0', STR_PAD_LEFT),
                'order_id' => $order->id,
                'purchase_date' => $order->created_at,
                'contact_number' => $order->contact_number ?: optional($order->payment)->contact,
                'status' => $hasActiveWarranty ? 'Active' : 'Expired',
                'status_class' => $hasActiveWarranty ? 'text-green-600 bg-green-100' : 'text-red-600 bg-red-100',
                'valid_until' => $latestExpiry,
                'items' => $itemSummaries,
            ];
        }

        return view('user.warranty', compact('header', 'warrantyLookup'));
    }

    public function video()
    {
        $footer = $this->getFooter('home');

        return view('user.video', compact('footer'));
    }

    public function terms()
    {
        $header = $this->getHeader('terms-and-conditions');
        $footer = $this->getFooter('home');

        return view('user.terms', compact('header', 'footer'));
    }

    public function orders()
    {
        $orders = auth()->user()->orders()->with('items.product')->latest()->get();
        $footer = $this->getFooter('home');

        return view('user.orders', compact('orders', 'footer'));
    }

    public function profile()
    {
        $user = auth()->user();
        $footer = $this->getFooter('home');

        return view('user.profile', compact('user', 'footer'));
    }

    public function getHeader($slug)
    {
        $header = Header::isActive()->where('slug', $slug)->first();

        return $header;
    }

    public function getFooter($slug)
    {
        $footer = Footer::isActive()->where('slug', $slug)->first();

        return $footer;
    }

    private function extractInvoiceId(string $invoiceNumber): ?int
    {
        $invoiceNumber = trim($invoiceNumber);

        if (preg_match('/INV-(\d+)/i', $invoiceNumber, $matches)) {
            return (int) $matches[1];
        }

        if (preg_match('/^\d+$/', $invoiceNumber)) {
            return (int) $invoiceNumber;
        }

        return null;
    }

    private function normalizePhone(?string $phone): string
    {
        return preg_replace('/\D+/', '', (string) $phone) ?? '';
    }

    private function contactMatchesOrder(Order $order, string $inputContact): bool
    {
        $orderContact = $this->normalizePhone($order->contact_number);
        $paymentContact = $this->normalizePhone(optional($order->payment)->contact);

        $contacts = array_filter([$orderContact, $paymentContact]);

        foreach ($contacts as $contact) {
            if ($contact === $inputContact) {
                return true;
            }

            if (strlen($contact) >= 10 && strlen($inputContact) >= 10 && substr($contact, -10) === substr($inputContact, -10)) {
                return true;
            }
        }

        return false;
    }
}
