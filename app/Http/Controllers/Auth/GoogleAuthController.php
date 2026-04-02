<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('google_id', $googleUser->id)->first();

            if ($user) {
                Auth::login($user);
                return redirect()->intended(route('home'));
            }

            // Create or Link user if google_id didn't match but email does
            $userByEmail = User::where('email', $googleUser->email)->first();
            
            if ($userByEmail) {
                $userByEmail->update(['google_id' => $googleUser->id]);
                Auth::login($userByEmail);
                return redirect()->intended(route('home'));
            }

            // Otherwise, create a new user entirely
            $newUser = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'password' => bcrypt(Str::random(16)), // Required field, generate random strong password
                'email_verified_at' => now(), // Assume Google's emails are verified
            ]);

            Auth::login($newUser);
            return redirect()->intended(route('home'));

        } catch (\Exception $e) {
            return redirect(route('login'))->withErrors([
                'email' => 'Unable to authenticate with Google. Please try again.',
            ]);
        }
    }
}
