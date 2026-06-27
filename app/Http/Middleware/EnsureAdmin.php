<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || auth()->user()->role !== 1) {
            return redirect()->route('admin.login')
                ->with('error', 'Akses ditolak. Silakan login sebagai Admin.');
        }

        return $next($request);
    }
}
