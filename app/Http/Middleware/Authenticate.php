<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            // Jika URL yang diakses mengandung '/admin', arahkan ke login admin
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }

            // Jika bukan admin, arahkan ke login pelanggan biasa
            return route('pelanggan.login'); // Sesuaikan dengan nama route login frontend Anda
        }

        return null;
    }
}
