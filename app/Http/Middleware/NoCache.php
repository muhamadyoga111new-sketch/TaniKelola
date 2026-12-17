<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NoCache
{
    /**
     * Header keamanan untuk semua halaman, plus anti-cache untuk
     * halaman yang sudah login.
     *
     * Anti-cache: tanpa ini, setelah logout tombol Kembali (Back)
     * di browser masih bisa menampilkan halaman lama dari cache,
     * padahal sesi sudah berakhir di server. Dengan header ini
     * browser wajib memuat ulang halaman, lalu middleware auth
     * mengarahkan pengguna yang sudah logout kembali ke login.
     *
     * Header keamanan: mencegah halaman ditempel di dalam situs
     * lain (clickjacking) dan mencegah browser menebak tipe file.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        if (auth()->check()) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
        }

        return $response;
    }
}
