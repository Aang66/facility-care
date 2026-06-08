<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('google_id', $googleUser->id)->first();

            if ($user) {
                Auth::login($user);
                return redirect()->route('dashboard');
            }

            // Jika tidak ada google_id, cari berdasarkan email (akun sudah ada tapi daftar normal)
            $userByEmail = User::where('email', $googleUser->email)->first();

            if ($userByEmail) {
                $userByEmail->update([
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                ]);
                Auth::login($userByEmail);
                return redirect()->route('dashboard');
            }

            // Buat user baru jika tidak ada sama sekali
            $newUser = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'password' => null, // Password nullable
                'role' => 'user',
            ]);

            // verifikasi email secara otomatis untuk user baru yang daftar dari Google
            $newUser->markEmailAsVerified();

            Auth::login($newUser);

            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Socialite Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->route('login')->withErrors(['email' => 'Gagal login menggunakan Google. Silakan coba lagi. Error: ' . $e->getMessage()]);
        }
    }
}
