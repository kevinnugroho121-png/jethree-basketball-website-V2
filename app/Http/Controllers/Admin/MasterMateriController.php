<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterMateri;

class MasterMateriController extends Controller
{
    // 1. Tampilkan semua daftar materi
    public function index(Request $request)
    {
        $query = MasterMateri::query();

        if ($request->filled('search')) {
            $query->where('judul_materi', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('gender')) {
            if ($request->gender === 'Umum') {
                $query->whereNull('gender');
            } else {
                $query->where('gender', $request->gender);
            }
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }

        $materis = $query->orderByRaw('bulan IS NULL ASC')
            ->orderBy('bulan', 'desc')
            ->orderBy('kategori', 'asc')
            ->orderBy('gender', 'asc')
            ->orderBy('pertemuan_ke', 'asc')
            ->paginate($this->adaptivePerPage($request))
            ->withQueryString();
        return view('admin.master_materi.index', compact('materis'));
    }

    // 2. Form tambah materi
    public function create()
    {
        return view('admin.master_materi.create');
    }

    // 3. Simpan materi ke database (mendukung multi kategori+gender & kalender tanggal/pertemuan)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'targets'           => 'required|array|min:1',
            'targets.*'         => 'required|string',
            'bulan'             => 'required|date_format:Y-m',
            'pertemuan_dates'   => 'required|array|min:1',
            'pertemuan_dates.*' => 'required|integer|min:1|max:31',
            'judul_materi'      => 'required|string|max:255',
            'deskripsi'         => 'nullable|string',
        ], [
            'targets.required'         => 'Pilih minimal 1 kategori usia & gender.',
            'bulan.required'           => 'Pilih bulan periode silabus.',
            'pertemuan_dates.required' => 'Pilih minimal 1 tanggal/pertemuan pada kalender.',
        ]);

        $savedCount = 0;
        foreach ($validated['targets'] as $target) {
            $parts = explode('|', $target);
            $kategori = trim($parts[0]);
            $gender = isset($parts[1]) && $parts[1] !== '' ? trim($parts[1]) : null;

            foreach ($validated['pertemuan_dates'] as $hari) {
                MasterMateri::updateOrCreate(
                    [
                        'kategori'     => $kategori,
                        'gender'       => $gender,
                        'bulan'        => $validated['bulan'],
                        'pertemuan_ke' => (int) $hari,
                    ],
                    [
                        'judul_materi' => $validated['judul_materi'],
                        'deskripsi'    => $validated['deskripsi'] ?? null,
                    ]
                );
                $savedCount++;
            }
        }

        return redirect()->route('master-materi.index')
            ->with('success', "Berhasil menyimpan {$savedCount} entri silabus materi latihan!");
    }

    // 4. Form edit materi
    public function edit($id)
    {
        $materi = MasterMateri::findOrFail($id);
        return view('admin.master_materi.edit', compact('materi'));
    }

    // 5. Update materi
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kategori'     => 'required|string',
            'gender'       => 'nullable|in:Putra,Putri',
            'bulan'        => 'nullable|date_format:Y-m',
            'pertemuan_ke' => 'required|integer|min:1|max:31',
            'judul_materi' => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
        ]);

        $materi = MasterMateri::findOrFail($id);
        $materi->update([
            'kategori'     => $validated['kategori'],
            'gender'       => $validated['gender'] ?? null,
            'bulan'        => $validated['bulan'] ?? null,
            'pertemuan_ke' => (int) $validated['pertemuan_ke'],
            'judul_materi' => $validated['judul_materi'],
            'deskripsi'    => $validated['deskripsi'] ?? null,
        ]);

        return redirect()->route('master-materi.index')
            ->with('success', 'Silabus materi latihan berhasil diperbarui!');
    }

    // 6. Hapus materi
    public function destroy($id)
    {
        $materi = MasterMateri::findOrFail($id);
        $materi->delete();

        return redirect()->route('master-materi.index')
            ->with('success', 'Data silabus berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:master_materis,id'],
        ])['ids'];

        $count = MasterMateri::whereIn('id', $ids)->delete();

        return redirect()->route('master-materi.index')
            ->with('success', "{$count} data silabus berhasil dihapus.");
    }

    // --- FUNGSI KHUSUS UNTUK AJAX ---
    public function getByKategori(Request $request)
    {
        $kategori = $request->kategori;
        $gender = $request->gender;
        $bulan = $request->bulan;

        $query = MasterMateri::where('kategori', $kategori);

        if (!empty($gender)) {
            $query->where(function ($q) use ($gender) {
                $q->where('gender', $gender)->orWhereNull('gender');
            });
        }

        if (!empty($bulan)) {
            $query->where(function ($q) use ($bulan) {
                $q->where('bulan', $bulan)->orWhereNull('bulan');
            });
        }

        $materis = $query->orderByRaw('bulan IS NULL ASC')
            ->orderBy('bulan', 'desc')
            ->orderBy('pertemuan_ke', 'asc')
            ->get();

        return response()->json($materis);
    }

    // --- FUNGSI AJAX UNTUK CEK PERTEMUAN / TANGGAL YANG SUDAH ADA DI KALENDER ---
    public function getExistingPertemuan(Request $request)
    {
        if ($request->filled('bulan') && $request->filled('targets')) {
            $bulan = $request->bulan;
            $targets = is_array($request->targets)
                ? $request->targets
                : array_filter(explode(',', $request->targets));

            if (empty($targets)) {
                return response()->json(['occupied' => [], 'details' => []]);
            }

            $rows = MasterMateri::where('bulan', $bulan)
                ->where(function ($q) use ($targets) {
                    foreach ($targets as $target) {
                        $parts = explode('|', $target);
                        $kat = trim($parts[0]);
                        $gen = isset($parts[1]) && $parts[1] !== '' ? trim($parts[1]) : null;
                        $q->orWhere(function ($sub) use ($kat, $gen) {
                            $sub->where('kategori', $kat);
                            if ($gen) {
                                $sub->where('gender', $gen);
                            } else {
                                $sub->whereNull('gender');
                            }
                        });
                    }
                })
                ->get();

            $occupied = $rows->pluck('pertemuan_ke')->unique()->values()->toArray();
            $details = [];
            foreach ($rows as $row) {
                $label = $row->kategori . ($row->gender ? ' ' . $row->gender : '');
                $details[$row->pertemuan_ke][] = "{$label}: {$row->judul_materi}";
            }

            return response()->json([
                'occupied' => $occupied,
                'details'  => $details,
            ]);
        }

        $kategori = $request->kategori;
        $existingPertemuan = MasterMateri::where('kategori', $kategori)->pluck('pertemuan_ke')->toArray();

        return response()->json($existingPertemuan);
    }
}