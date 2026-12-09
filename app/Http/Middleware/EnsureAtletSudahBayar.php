<?php

namespace App\Http\Middleware;

use App\Models\Atlet;
use App\Models\Tagihan;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAtletSudahBayar
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || $user->role !== 'atlet') return $next($request);

        $athleteIds = $user->athletes()->pluck('atlets.id')->merge(
            Atlet::where('user_id', $user->id)->pluck('id')
        )->unique();
        $requestedId = $request->integer('atlet_id');
        $athleteId = $requestedId ?: $athleteIds->first();

        if (!$athleteId || !$athleteIds->contains((int) $athleteId)) {
            return response()->json(['success' => false, 'message' => 'Profil atlet tidak terhubung ke akun ini.'], 403);
        }

        $registrationBill = Tagihan::where('atlet_id', $athleteId)
            ->where('jenis_tagihan', 'like', '%Pendaftaran%')->oldest('id')->first();
        $hasPaidRegistration = $registrationBill
            ? $registrationBill->status === 'Lunas'
            : Tagihan::where('atlet_id', $athleteId)->where('status', 'Lunas')->exists();
        if (!$hasPaidRegistration) {
            return response()->json([
                'success' => false,
                'locked' => true,
                'message' => 'Bayar tagihan pendaftaran pertama untuk membuka fitur akademi.',
            ], 423);
        }

        return $next($request);
    }
}
