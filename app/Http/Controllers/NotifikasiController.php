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
        // Kita ambil SEMUA notifikasi (Baik yang sudah dibaca maupun belum)
        // Jadi history-nya tidak akan hilang.
        $notifikasis = Notifikasi::where('user_id', Auth::id())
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
     * Menandai notifikasi sudah dibaca (Agar Pop-up BERHENTI MUNCUL)
     */
    public function markAsRead($id)
    {
        $notif = Notifikasi::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$notif) {
            abort(403, 'Akses ditolak.');
        }

        $notif->is_read = 1;
        $notif->save();

        // Redirect back agar halaman refresh dan pop-up hilang
        return redirect()->back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}