<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.kegiatan.index');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Membuat key pembatas berdasarkan username dan IP
        $key = Str::lower($request->username) . '|' . $request->ip();

        // Jika sudah mencapai 5 kali gagal, kunci login selama 1 menit
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->with(
                'error',
                'Login terkunci. Silakan coba kembali dalam ' . $seconds . ' detik.'
            );
        }

        $admin = Admin::where('username', $request->username)->first();

        // Jika username atau password salah
        if (!$admin || !Hash::check($request->password, $admin->password)) {
            RateLimiter::hit($key, 60);

            if (RateLimiter::tooManyAttempts($key, 5)) {
                return back()->with(
                    'error',
                    'Anda telah gagal login 5 kali. Login dikunci selama 1 menit.'
                );
            }

            $remaining = 5 - RateLimiter::attempts($key);

            return back()->with(
                'error',
                'Username atau password salah. Sisa percobaan: ' . $remaining . ' kali.'
            );
        }

        // Reset percobaan gagal jika login berhasil
        RateLimiter::clear($key);

        $request->session()->regenerate();

        session([
            'admin_id' => $admin->id_admin,
            'admin_username' => $admin->username,
        ]);

        error_log('CEK_LOGIN: driver=' . config('session.driver')
    . ' | admin_id=' . var_export(session('admin_id'), true));

        return redirect()->route('admin.kegiatan.index');
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_id',
            'admin_username',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
