<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsUser
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Ambil data user yang sedang login
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 2. Cek apakah user sudah login
        if (Auth::check()) {
            
            // 3. Jika is_admin bernilai true, berarti dia ADMIN
            // Admin tidak boleh masuk ke halaman user, arahkan ke Panel Filament
            if ($user->is_admin) {
                return redirect('/admin');
            }

            // 4. Jika is_admin bernilai false, berarti dia SISWA
            // Izinkan akses ke halaman selanjutnya
            return $next($request);
        }

        // 5. Jika belum login, lempar ke halaman login
        return redirect()->route('login');
    }
}