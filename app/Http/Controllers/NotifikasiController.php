<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notifikasi;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan daftar notifikasi (History/Riwayat)
     * Ini menjawab request: "Disimpan di riwayat saja tanpa hilang"
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $notifikasis = Notifikasi::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere(function ($sub) use ($user) {
                      $sub->whereNull('user_id')
                          ->where(function ($roleQ) use ($user) {
                              $roleQ->whereNull('target_role')
                                    ->orWhere('target_role', 'semua')
                                    ->orWhere('target_role', $user->role);
                          });
                  });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->adaptivePerPage($request))
            ->withQueryString();

        // Arahkan ke view pengumuman
        if (view()->exists('atlet.notifikasi.index')) {
            return view('atlet.notifikasi.index', compact('notifikasis'));
        } else {
            return redirect()->back();
        }
    }

    /**
     * Menandai notifikasi sudah dibaca & arahkan ke halaman tujuan jika ada.
     */
    public function markAsRead(Request $request, $id)
    {
        $user = Auth::user();
        $notif = Notifikasi::where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere(function ($sub) use ($user) {
                      $sub->whereNull('user_id')
                          ->where(function ($roleQ) use ($user) {
                              $roleQ->whereNull('target_role')
                                    ->orWhereIn('target_role', ['semua', 'all', $user->role]);
                          });
                  });
            })
            ->first();

        if (!$notif) {
            abort(403, 'Akses ditolak.');
        }

        $notif->is_read = 1;
        $notif->save();

        $redirectTo = $request->query('redirect');
        if ($redirectTo && str_starts_with($redirectTo, '/') && !str_starts_with($redirectTo, '//')) {
            return redirect($redirectTo);
        }

        return redirect()->back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    /**
     * Menandai semua notifikasi user sebagai sudah dibaca.
     */
    public function markAllRead(Request $request)
    {
        $user = Auth::user();

        Notifikasi::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere(function ($sub) use ($user) {
                      $sub->whereNull('user_id')
                          ->where(function ($roleQ) use ($user) {
                              $roleQ->whereNull('target_role')
                                    ->orWhere('target_role', 'semua')
                                    ->orWhere('target_role', $user->role);
                          });
                  });
            })
            ->where('is_read', false)
            ->update(['is_read' => 1]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}