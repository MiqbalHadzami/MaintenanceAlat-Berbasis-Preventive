<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePelanggan
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || auth()->user()->role !== 2) {
            return redirect()->route('pelanggan.login')
                ->with('error', 'Silakan login sebagai Petani/Pelanggan terlebih dahulu.');
        }

        if (!auth()->user()->petani) {
            return redirect()->route('beranda')
                ->with('error', 'Profil petani tidak ditemukan. Hubungi administrator.');
        }

        return $next($request);
    }
}
