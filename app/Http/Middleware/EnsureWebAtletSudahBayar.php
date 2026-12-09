<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureWebAtletSudahBayar
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->role === 'atlet' && $request->attributes->get('portal_locked', true)) {
            return redirect()->route('atlet.tagihan.index')->with('error', 'Selesaikan pembayaran pendaftaran untuk membuka fitur latihan dan rapor.');
        }

        return $next($request);
    }
}
