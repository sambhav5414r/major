<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    public function index()
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.pages.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin role required.');
        }

        try {
            // Handle WhatsApp API Key
            if ($request->filled('whatsapp_api_key')) {
                Setting::updateOrCreate(
                    ['key' => 'whatsapp_api_key'],
                    ['value' => $request->whatsapp_api_key]
                );
                $this->updateEnvFile('WHATSAPP_API_KEY', $request->whatsapp_api_key);
            }

            // Handle WhatsApp Phone
            if ($request->filled('whatsapp_phone')) {
                Setting::updateOrCreate(
                    ['key' => 'whatsapp_phone'],
                    ['value' => $request->whatsapp_phone]
                );
                $this->updateEnvFile('WHATSAPP_PHONE', $request->whatsapp_phone);
            }

            // Handle Email (Mail Password / Brevo API Key)
            if ($request->filled('mail_password')) {
                Setting::updateOrCreate(
                    ['key' => 'mail_password'],
                    ['value' => $request->mail_password]
                );
                $this->updateEnvFile('MAIL_PASSWORD', $request->mail_password);
            }

            return redirect()->back()->with('success', 'Settings saved successfully!');
        } catch (\Exception $e) {
            Log::error('Settings update error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to save settings: '.$e->getMessage());
        }
    }

    protected function updateEnvFile($key, $value)
    {
        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);

        if (preg_match('/^'.preg_quote($key, '/').'=.*$/m', $envContent)) {
            $envContent = preg_replace('/^'.preg_quote($key, '/').'=.*$/m', $key.'='.$value, $envContent);
        } else {
            $envContent .= "\n".$key.'='.$value;
        }

        file_put_contents($envPath, $envContent);
    }
}
