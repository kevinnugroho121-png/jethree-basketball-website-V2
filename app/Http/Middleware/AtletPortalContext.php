<?php

namespace App\Http\Middleware;

use App\Models\Atlet;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class AtletPortalContext
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'atlet') return $next($request);

        $athletes = $user->athletes()->orderBy('nama_lengkap')->get();
        $legacy = Atlet::where('user_id', $user->id)->get();
        $athletes = $athletes->concat($legacy)->unique('id')->values();
        $activeId = (int) $request->session()->get('active_atlet_id', 0);
        $active = $athletes->firstWhere('id', $activeId) ?? $athletes->first();
        if ($active) $request->session()->put('active_atlet_id', $active->id);

        $registrationBill = $active?->tagihans()->where('jenis_tagihan', 'like', '%Pendaftaran%')->oldest('id')->first();
        $paid = $active && ($registrationBill
            ? $registrationBill->status === 'Lunas'
            : $active->tagihans()->where('status', 'Lunas')->exists());
        $request->attributes->set('portal_atlets', $athletes);
        $request->attributes->set('active_atlet', $active);
        $request->attributes->set('portal_locked', !$paid);
        View::share(['portalAtlets' => $athletes, 'activeAtlet' => $active, 'portalLocked' => !$paid]);

        return $next($request);
    }
}
