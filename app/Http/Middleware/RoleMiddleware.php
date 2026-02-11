<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): mixed
    {
        $user = null;

        // Coba cek user dari semua guard
        foreach (['web', 'petugas', 'pelanggan'] as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();
                break;
            }
        }

        // Jika belum login sama sekali
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Jika role-nya tidak sesuai
        if (!in_array($user->role, $roles)) {
            switch ($user->role) {
                case 'admin':
                    return redirect('/admin/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
                case 'petugas':
                    return redirect('/petugas/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
                case 'pelanggan':
                    return redirect('/home')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
                default:
                    return redirect('/login')->with('error', 'Akses tidak valid.');
            }
        }

        return $next($request);
    }
}
