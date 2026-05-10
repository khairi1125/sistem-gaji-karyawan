<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Cek apakah status akun aktif
        if ($user->status !== 'active') {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Akun kamu belum aktif atau ditolak!'
            ]);
        }

        // Cek apakah role sesuai
        if ($user->role !== $role) {
            abort(403, 'Anda tidak punya akses ke halaman ini!');
        }

        return $next($request);
    }
}