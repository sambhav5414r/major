<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public $payment;

    public $attachments;

    public function __construct(Order $order, $payment, $attachments = [])
    {
        $this->order = $order;
        $this->payment = $payment;
        $this->attachments = $attachments;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Order Confirmed - Vertex Enterprise | Invoice Attached',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmation',
        );
    }

    public function attachments(): array
    {
        $attach = [];

        if (! empty($this->attachments['invoice']) && file_exists($this->attachments['invoice'])) {
            $attach[] = Attachment::fromPath($this->attachments['invoice'])
                ->as('Invoice-INV-'.str_pad($this->order->id, 6, '0', STR_PAD_LEFT).'.pdf')
                ->withMime('application/pdf');
        }

        if (! empty($this->attachments['warranty']) && file_exists($this->attachments['warranty'])) {
            $attach[] = Attachment::fromPath($this->attachments['warranty'])
                ->as('Warranty-Card-WAR-'.str_pad($this->order->id, 6, '0', STR_PAD_LEFT).'.pdf')
                ->withMime('application/pdf');
        }

        if (! empty($this->attachments['challan']) && file_exists($this->attachments['challan'])) {
            $attach[] = Attachment::fromPath($this->attachments['challan'])
                ->as('Delivery-Challan-DEL-'.str_pad($this->order->id, 6, '0', STR_PAD_LEFT).'.pdf')
                ->withMime('application/pdf');
        }

        return $attach;
    }
}
