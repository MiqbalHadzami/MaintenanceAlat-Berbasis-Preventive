<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Petani;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Gunakan guard web untuk mengecek status login frontend
        if (Auth::guard('web')->check() && Auth::guard('web')->user()->role === 2) {
            return redirect()->route('beranda');
        }

        return view('pelanggan.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // 1. Cek validitas data menggunakan guard web
        if (Auth::guard('web')->validate($credentials)) {
            $user = \App\Models\User::where('email', $credentials['email'])->first();

            // 2. Cegah jika rolenya bukan Pelanggan
            if ($user->role !== 2) {
                return back()->with('error', 'Akun ini bukan Pelanggan. Gunakan portal Admin.');
            }

            if ($user->status !== 1) {
                return back()->with('error', 'Akun tidak aktif. Hubungi administrator.');
            }

            // 3. Eksekusi login pada guard web saja
            if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();
                return redirect()->intended(route('beranda'))
                    ->with('success', 'Selamat datang, ' . Auth::guard('web')->user()->name . '!');
            }
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah.');
    }

    public function logout(Request $request)
    {
        // Mengeluarkan sesi dari guard web saja
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Berhasil logout.');
    }

    public function showRegister()
    {
        if (Auth::guard('web')->check() && Auth::guard('web')->user()->role === 2) {
            return redirect()->route('beranda');
        }

        return view('pelanggan.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|string|email|max:100|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string',
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => bcrypt($request->password),
            'role'      => 2, // Petani
            'status'    => 1, // Aktif
            'no_hp'     => $request->no_hp,
            'alamat'    => $request->alamat,
        ]);

        Petani::create([
            'id_user'     => $user->id,
            'nama_petani' => $user->name,
            'email'       => $user->email,
            'no_hp'       => $request->no_hp,
            'alamat'      => $request->alamat,
        ]);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->route('beranda')
            ->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->name . '.');
    }

    // =========================================================
    // GOOGLE OAUTH — Redirect ke halaman consent Google
    // =========================================================
    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // =========================================================
    // GOOGLE OAUTH — Callback setelah user login di Google
    // =========================================================
    public function callbackGoogle()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('pelanggan.login')
                ->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }

        // Cari user berdasarkan google_id ATAU email
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if (!$user) {
            // --- USER BARU: Buat akun otomatis ---
            $user = User::create([
                'name'      => $googleUser->getName(),
                'email'     => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password'  => bcrypt(Str::random(24)), // password acak, tidak dipakai
                'role'      => 2,  // Petani/Pelanggan
                'status'    => 1,  // Aktif
            ]);

            // Buat profil Petani secara otomatis
            Petani::create([
                'id_user'     => $user->id,
                'nama_petani' => $googleUser->getName(),
                'email'       => $googleUser->getEmail(),
            ]);
        } else {
            // --- USER LAMA: Pastikan google_id tersimpan ---
            if (!$user->google_id) {
                $user->update(['google_id' => $googleUser->getId()]);
            }

            // Tolak jika akun nonaktif
            if ($user->status !== 1) {
                return redirect()->route('pelanggan.login')
                    ->with('error', 'Akun Anda tidak aktif. Hubungi administrator.');
            }

            // Tolak jika akun ini adalah Admin
            if ($user->role !== 2) {
                return redirect()->route('pelanggan.login')
                    ->with('error', 'Akun Google ini terdaftar sebagai Admin. Gunakan portal Admin.');
            }
        }

        // Login Google dimasukkan ke dalam guard web saja
        Auth::guard('web')->login($user, true);
        request()->session()->regenerate();

        return redirect()->route('beranda')
            ->with('success', 'Selamat datang, ' . $user->name . '! Login via Google berhasil.');
    }
}
