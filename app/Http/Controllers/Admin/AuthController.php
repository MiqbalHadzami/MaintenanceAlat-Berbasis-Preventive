<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Gunakan guard admin untuk mengecek status login backend
        if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->role === 1) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // 1. Cek kredensial menggunakan guard admin tanpa langsung login
        if (Auth::guard('admin')->validate($credentials)) {
            $user = \App\Models\User::where('email', $credentials['email'])->first();

            // 2. Cegah di awal jika rolenya bukan Admin
            if ($user->role !== 1) {
                return back()->with('error', 'Akun ini bukan Admin. Gunakan portal Pelanggan.');
            }

            if ($user->status !== 1) {
                return back()->with('error', 'Akun Admin tidak aktif.');
            }

            // 3. Login resmi di-bind ke dalam guard admin saja
            if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'));
            }
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah.');
    }

    public function logout(Request $request)
    {
        // Mengeluarkan sesi dari guard admin saja
        Auth::guard('admin')->logout();

        // Invalidate session & token agar aman
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Berhasil logout dari Panel Admin.');
    }
}
