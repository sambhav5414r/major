<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function download(Order $order)
    {
        if (auth()->check() && auth()->user()->role !== 'admin' && $order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $order->load(['items.product']);

        // Get payment record using razorpay_order_id
        $payment = Payment::where('razorpay_order_id', $order->razorpay_order_id)->first();

        $data = [
            'order' => $order,
            'payment' => $payment,
            'generatedDate' => $order->created_at->format('d-m-Y'),
            'invoiceNumber' => 'INV-'.str_pad($order->id, 6, '0', STR_PAD_LEFT),
            'gstin' => 'XXXXXXXXXXXXXX',
            'pan' => 'XXXXXXXXX',
        ];

        $pdf = Pdf::loadView('pdf.user-invoice', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Invoice-VERTEX-'.str_pad($order->id, 6, '0', STR_PAD_LEFT).'.pdf';

        return $pdf->download($filename);
    }

    public function show(Order $order)
    {
        if (auth()->check() && auth()->user()->role !== 'admin' && $order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return view('user.order-invoice', compact('order'));
    }
}
