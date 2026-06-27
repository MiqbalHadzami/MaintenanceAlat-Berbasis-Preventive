<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Jika yang login adalah admin, arahkan ke dashboard admin
                if ($guard === 'admin') {
                    return redirect()->route('admin.dashboard');
                }

                // Jika pelanggan biasa, arahkan ke beranda
                return redirect()->route('beranda');
            }
        }

        return $next($request);
    }
}
