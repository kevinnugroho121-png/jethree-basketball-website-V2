<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah user sudah login
        if (!$request->user()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        }

        // Normalisasi roles jika dikirim sebagai satu string terpisah koma (misal: "pelatih,owner,admin")
        $allowedRoles = [];
        foreach ($roles as $r) {
            $allowedRoles = array_merge($allowedRoles, explode(',', $r));
        }
        $allowedRoles = array_map('trim', $allowedRoles);

        // 2. Cek apakah role user yang login diizinkan
        if (!in_array($request->user()->role, $allowedRoles, true)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses Ditolak! Anda tidak memiliki otoritas.',
                ], 403);
            }

            // Jika tidak sesuai dan bukan request API, lempar dia kembali ke halaman dashboard biasa
            return redirect('/dashboard');
        }

        return $next($request);
    }
}