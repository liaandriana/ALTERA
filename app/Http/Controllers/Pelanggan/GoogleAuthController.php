<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\User;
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

            if (!$googleUser->getEmail()) {
                return redirect()
                    ->route('katalog.index')
                    ->with('error', 'Email Google tidak ditemukan.');
            }

            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName() ?? 'Pelanggan',
                    'password' => Str::random(40),
                    'email_verified_at' => now(),
                ]
            );

            Auth::login($user);

            request()->session()->regenerate();

            return redirect()->intended(route('katalog.index'));

        } catch (\Exception $e) {
            return redirect()
                ->route('katalog.index')
                ->with('error', 'Login Google gagal. Silakan coba kembali.');
        }
    }

    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('katalog.index');
    }
}
