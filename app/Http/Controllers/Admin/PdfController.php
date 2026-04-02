<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PdfGeneratorService;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    protected $pdfService;

    public function __construct()
    {
        $this->pdfService = new PdfGeneratorService;
    }

    public function invoice(Order $order)
    {
        $amount = $order->total_amount;
        $numberToWords = $this->numberToWords($amount);

        $data = [
            'order' => $order->load(['items.product', 'payment']),
            'payment' => $order->payment,
            'generatedDate' => $order->created_at->format('d-m-Y'),
            'numberToWords' => $numberToWords,
        ];

        $pdf = Pdf::loadView('pdf.invoice', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'INV-'.str_pad($order->id, 6, '0', STR_PAD_LEFT).'.pdf';

        return $pdf->download($filename);
    }

    public function warranty(Order $order)
    {
        $data = [
            'order' => $order->load(['items.product', 'payment']),
            'payment' => $order->payment,
            'warrantyPeriod' => $this->getWarrantyPeriod($order),
            'generatedDate' => $order->created_at->format('d-m-Y'),
        ];

        $pdf = Pdf::loadView('pdf.warranty-card', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'WAR-'.str_pad($order->id, 6, '0', STR_PAD_LEFT).'.pdf';

        return $pdf->download($filename);
    }

    public function challan(Order $order)
    {
        $data = [
            'order' => $order->load(['items.product', 'payment']),
            'payment' => $order->payment,
            'generatedDate' => $order->created_at->format('d-m-Y'),
        ];

        $pdf = Pdf::loadView('pdf.delivery-challan', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'DEL-'.str_pad($order->id, 6, '0', STR_PAD_LEFT).'.pdf';

        return $pdf->download($filename);
    }

    protected function getWarrantyPeriod(Order $order)
    {
        $product = $order->items->first()->product ?? null;
        if ($product) {
            return $product->warranty_months ?? 12;
        }

        return 12;
    }

    protected function numberToWords($amount)
    {
        $number = intval($amount);
        $words = '';

        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
            'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen',
            'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        if ($number == 0) {
            return 'Zero';
        }

        if ($number < 20) {
            return $ones[$number];
        }

        if ($number < 100) {
            return $tens[intval($number / 10)].($number % 10 ? ' '.$ones[$number % 10] : '');
        }

        if ($number < 1000) {
            return $ones[intval($number / 100)].' Hundred'.($number % 100 ? ' '.$this->numberToWords($number % 100) : '');
        }

        if ($number < 100000) {
            return $this->numberToWords(intval($number / 1000)).' Thousand'.($number % 1000 ? ' '.$this->numberToWords($number % 1000) : '');
        }

        if ($number < 10000000) {
            return $this->numberToWords(intval($number / 100000)).' Lakh'.($number % 100000 ? ' '.$this->numberToWords($number % 100000) : '');
        }

        return $this->numberToWords(intval($number / 10000000)).' Crore'.($number % 10000000 ? ' '.$this->numberToWords($number % 10000000) : '');
    }
}
