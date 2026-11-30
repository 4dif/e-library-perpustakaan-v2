<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Auth;

/**
 * PERBAIKAN: Pada modul, perubahan ini dilakukan langsung di file
 * vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php.
 * File di folder vendor akan hilang/tertimpa saat composer install/update,
 * jadi logikanya dipindahkan ke middleware milik aplikasi ini dan
 * didaftarkan sebagai alias 'auth' di bootstrap/app.php.
 */
class Authenticate extends Middleware
{
    public function handle($request, Closure $next, ...$guards)
    {
        if (!Auth::check()) {
            return redirect()->route('member.index')->with('error', 'Akses ditolak, Anda belum login.');
        }

        return $next($request);
    }
}
