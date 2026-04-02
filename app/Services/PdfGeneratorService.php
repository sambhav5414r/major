<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfGeneratorService
{
    public function generateInvoice(Order $order)
    {
        $data = [
            'order' => $order,
            'payment' => $order->payment,
            'generatedDate' => now()->format('d-m-Y'),
        ];

        $pdf = Pdf::loadView('pdf.invoice', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'invoices/INV-'.str_pad($order->id, 6, '0', STR_PAD_LEFT).'.pdf';
        Storage::disk('public')->put($filename, $pdf->output());

        return $filename;
    }

    public function generateWarrantyCard(Order $order)
    {
        $data = [
            'order' => $order,
            'payment' => $order->payment,
            'warrantyPeriod' => $this->getWarrantyPeriod($order),
            'generatedDate' => now()->format('d-m-Y'),
        ];

        $pdf = Pdf::loadView('pdf.warranty-card', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'warranty/WAR-'.str_pad($order->id, 6, '0', STR_PAD_LEFT).'.pdf';
        Storage::disk('public')->put($filename, $pdf->output());

        return $filename;
    }

    public function generateDeliveryChallan(Order $order)
    {
        $data = [
            'order' => $order,
            'payment' => $order->payment,
            'generatedDate' => now()->format('d-m-Y'),
        ];

        $pdf = Pdf::loadView('pdf.delivery-challan', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'challans/DEL-'.str_pad($order->id, 6, '0', STR_PAD_LEFT).'.pdf';
        Storage::disk('public')->put($filename, $pdf->output());

        return $filename;
    }

    protected function getWarrantyPeriod(Order $order)
    {
        $product = $order->items->first()->product ?? null;
        if ($product) {
            return $product->warranty_months ?? 12;
        }

        return 12;
    }

    public function getPdfUrl($filename)
    {
        return Storage::disk('public')->url($filename);
    }
}
