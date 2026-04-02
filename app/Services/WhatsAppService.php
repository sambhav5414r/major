<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $apiUrl;

    protected string $phone;

    protected string $apiKey;

    public function __construct()
    {
        $this->apiUrl = config('services.whatsapp.api_url', 'https://api.callmebot.com/whatsapp.php');
        $this->phone = config('services.whatsapp.phone', '');
        $this->apiKey = config('services.whatsapp.api_key', '');
    }

    public function sendMessage(string $recipient, string $message): bool
    {
        try {
            if (empty($this->apiKey) || empty($recipient)) {
                Log::warning('WhatsApp API key or recipient not configured');

                return false;
            }

            $url = $this->apiUrl.'?phone='.urlencode($recipient).'&text='.urlencode($message).'&apikey='.$this->apiKey;

            $response = @file_get_contents($url);

            if ($response !== false) {
                Log::info('WhatsApp message sent successfully', [
                    'recipient' => $recipient,
                    'response' => $response,
                ]);

                return true;
            }

            Log::error('WhatsApp message failed');

            return false;
        } catch (\Exception $e) {
            Log::error('WhatsApp message exception: '.$e->getMessage());

            return false;
        }
    }

    public function sendOrderConfirmation(string $phone, string $customerName, string $orderId, float $amount, string $productName): bool
    {
        $message = "🛒 *Order Confirmed!*\n\n";
        $message .= "Hi {$customerName},\n\n";
        $message .= "Thank you for your order!\n\n";
        $message .= "📦 *Order ID:* {$orderId}\n";
        $message .= "📦 *Product:* {$productName}\n";
        $message .= '💰 *Amount:* ₹'.number_format($amount, 2)."\n\n";
        $message .= "We will contact you shortly for delivery details.\n\n";
        $message .= "Regards,\n";
        $message .= "*Vertex Enterprise*\n";
        $message .= 'Premium Food Machinery Solutions';

        return $this->sendMessage($phone, $message);
    }
}
