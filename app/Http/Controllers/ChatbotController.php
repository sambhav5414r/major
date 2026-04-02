<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChatbotController extends Controller
{
    public function inquiry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
            'email' => 'nullable|email',
            'name' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid message.',
            ], 422);
        }

        $data = $validator->validated();

        $inquiry = Contact::create([
            'name' => $data['name'] ?? 'Chat User',
            'email' => $data['email'] ?? null,
            'phone' => null,
            'subject' => 'Chatbot Inquiry',
            'message' => $data['message'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your inquiry has been submitted. Our team will contact you soon.',
            'inquiry_id' => $inquiry->id,
        ]);
    }

    public function quickResponse(Request $request)
    {
        $message = strtolower($request->input('message', ''));

        $responses = $this->getBotResponses($message);

        return response()->json([
            'success' => true,
            'message' => $responses,
        ]);
    }

    private function getBotResponses($msg)
    {
        $today = date('d-M-Y');

        if (str_contains($msg, 'roti') || str_contains($msg, 'chapati') || str_contains($msg, 'rm300') || str_contains($msg, 'rm900')) {
            return "🍞 <strong>Roti Machines - Available Today: {$today}</strong><br><br>• <strong>RM300:</strong> 300 Roti/hr<br>• <strong>RM900:</strong> 900 Roti/hr (Stainless Steel Automatic)<br>• 360° baking tech<br>• SS304 food grade<br><br>Installation: 1 day | Warranty: 1 year<br><br><a href='".route('products')."' class='font-bold underline'>View All →</a>";
        } elseif (str_contains($msg, 'khakhra') || str_contains($msg, 'km-01') || str_contains($msg, 'kb-01')) {
            return "🥙 <strong>Khakhra Machines - Stock Ready: {$today}</strong><br><br>• <strong>KM-01:</strong> 500 kg/hr (SS Automatic)<br>• <strong>KB-01:</strong> 400 kg/hr (Khakhra & Bhakhri)<br>• Hygienic process, Fast production<br>• Easy to operate & clean<br><br>Perfect for commercial! <a href='".route('products')."' class='font-bold underline'>Details →</a>";
        } elseif (str_contains($msg, 'dough') || str_contains($msg, 'knead') || str_contains($msg, 'dd-01') || str_contains($msg, 'fk-01')) {
            return "🥣 <strong>Dough Machines - Dispatch {$today}</strong><br><br>• <strong>DD-01:</strong> Dough Divider (Precise portions)<br>• <strong>FK-01:</strong> Flour Kneader (Uniform dough)<br>• Heavy duty motor<br>• Low maintenance, Saves 80% labor<br><br><a href='".route('products')."' class='font-bold underline'>Explore →</a>";
        } elseif (str_contains($msg, 'price') || str_contains($msg, 'cost')) {
            return "💰 <strong>Latest Prices ({$today})</strong><br><br>• Roti RM300: ₹2.5L | RM900: ₹4.8L<br>• Khakhra KM-01: ₹3.2L | KB-01: ₹3.5L<br>• Dough Kneader FK-01: ₹1.8L | Divider DD-01: ₹2.2L<br><br><strong>Get Instant Quote →</strong> <a href='".route('contact')."' class='font-bold underline'>Contact</a>";
        } elseif (str_contains($msg, 'today') || str_contains($msg, 'date')) {
            return "📅 <strong>Today's Date:</strong> {$today}<br><br>✅ Factory: 24/7<br>✅ Sales team: Available<br>✅ Demo machines: Running<br>✅ 500+ Machines Installed Globally<br><br>Ready to serve you!";
        } elseif (str_contains($msg, 'contact') || str_contains($msg, 'reach') || str_contains($msg, 'email') || str_contains($msg, 'phone')) {
            return "📞 <strong>Contact Us ({$today})</strong><br><br>Visit: <a href='".route('contact')."' class='font-bold underline'>Contact Page</a><br><br>Or check Menu → Contact Us<br>Factory operating 24/7<br><strong>Quick response guaranteed!</strong>";
        } elseif (str_contains($msg, 'warranty') || str_contains($msg, 'service')) {
            return '🛠️ <strong>Support & Warranty</strong><br><br>• 1-Year Standard Warranty<br>• Dedicated Service Team<br>• Visit Menu → Support (Service | Warranty)<br><br>Menu → Support dropdown';
        } elseif (str_contains($msg, 'gallery') || str_contains($msg, 'images') || str_contains($msg, 'photos')) {
            return "🖼️ <strong>Machine Gallery</strong><br><br>View 100+ installation photos<br><a href='".route('gallery')."' class='font-bold underline'>Gallery Page →</a><br><br>Menu → Gallery";
        } elseif (str_contains($msg, 'about') || str_contains($msg, 'company') || str_contains($msg, 'since')) {
            return "🏢 <strong>About VERTEX ({$today})</strong><br><br>• Manufacturing since <strong>2010</strong><br>• Premium Food Machinery<br>• 500+ Machines Installed Worldwide<br>• Innovation For Life<br><br><a href='".route('about')."' class='font-bold underline'>About Us →</a>";
        } elseif (str_contains($msg, 'products') || str_contains($msg, 'machines') || str_contains($msg, 'list')) {
            return "🔥 <strong>Our Product Range</strong><br><br>6 Premium Machines:<br>• Khakhra Making (KM-01, KB-01)<br>• Roti Machines (RM300, RM900)<br>• Dough Processing (DD-01, FK-01)<br><br><a href='".route('products')."' class='font-bold underline'>Full Products →</a>";
        } else {
            return "🤖 <strong>VERTEX Assistant ({$today})</strong><br><br><strong>Try asking:</strong><br>• \"roti machine\" → Roti details<br>• \"khakhra\" → Khakhra specs<br>• \"dough divider\" → Dough machines<br>• \"price\" → Latest pricing<br>• \"warranty\" → Support info<br>• \"gallery\" → Photos<br>• \"about\" → Company info<br>• \"contact\" → Reach us<br><br><a href='".route('products')."' class='font-bold underline'>Products</a>";
        }
    }
}
