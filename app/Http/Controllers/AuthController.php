<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Ambil user untuk mengetahui role-nya
        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()->with('error', 'Email atau password salah.');
        }

        $role = $user->role;

        // Sesuaikan guard dengan role
        if ($role === 'pelanggan') {
            if (Auth::guard('pelanggan')->attempt($credentials)) {
                $request->session()->regenerate();

                if (!$user->pelanggan || $user->pelanggan->status === 'nonaktif') {
                    Auth::guard('pelanggan')->logout();
                    return back()->with('error', 'Status pelanggan anda tidak aktif. Silakan hubungi admin atau petugas.');
                }
                return redirect()->intended('/home');
            }
        }

        if ($role === 'petugas') {
            if (Auth::guard('petugas')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->intended('/petugas/dashboard');
            }
        }

        if ($role === 'admin') {
            if (Auth::guard('web')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->intended('/admin/dashboard');
            }
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('pelanggan')->check()) {
            Auth::guard('pelanggan')->logout();
        } elseif (Auth::guard('petugas')->check()) {
            Auth::guard('petugas')->logout();
        } elseif (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
