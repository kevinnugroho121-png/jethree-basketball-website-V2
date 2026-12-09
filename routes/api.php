<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ==============================================================================
// 1. IMPORT CONTROLLER (SEMUA CONTROLLER DIKUMPULKAN DI SINI BIAR RAPI)
// ==============================================================================
use App\Http\Controllers\Api\AuthController;          // Login & Logout
use App\Http\Controllers\Api\ApiPelatihController;    // Fitur Pelatih (Baru)
use App\Http\Controllers\Api\ApiAtletController;      // Fitur Atlet (Baru)
use App\Http\Controllers\Api\TagihanController;       // Tagihan Lama (Sudah Jalan)
use App\Http\Controllers\Api\JadwalController;        // Jadwal Umum
use App\Http\Controllers\Api\ApiNotifikasiController; // Notifikasi (Baru)
use App\Http\Controllers\Api\ApiPaymentController;    // Midtrans (Paling Baru)
use App\Http\Controllers\Api\RegistrationController;
use App\Http\Controllers\Api\AttendanceQrController;
use App\Http\Middleware\EnsureAtletSudahBayar;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ===================================================
// A. RUTE PUBLIK (BISA DIAKSES TANPA LOGIN)
// ===================================================

// 1. Login (Dilindungi Throttle Anti-Bruteforce: Max 6 percobaan per menit)
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
Route::post('/register', [RegistrationController::class, 'store'])->middleware('throttle:3,1');

// 2. Midtrans Callback (WAJIB di luar middleware karena diakses server Midtrans)
Route::post('/payment/callback', [ApiPaymentController::class, 'midtransCallback']);


// ===================================================
// B. RUTE PRIVAT (WAJIB LOGIN / PUNYA TOKEN)
// ===================================================
Route::middleware('auth:sanctum')->group(function () {

    // 1. LOGOUT
    Route::post('/logout', [AuthController::class, 'logout']);


    // 2b. UPLOAD FOTO PROFIL MANDIRI (Poin 19 - Bisa Diakses Semua Role)
    Route::post('/user/update-foto', [AuthController::class, 'updateFotoProfil']);



    // ===================================================
    // 3. KHUSUS PELATIH & OWNER (Akses Dibuka untuk Pelatih, Owner, dan Admin)
    // ===================================================
    Route::middleware('role:pelatih,owner,admin')->group(function () {

        // 🟢 SUNTIKAN BARU: Jalur untuk dropdown daftar nama pelatih aktif bagi Owner
        Route::get('/pelatih', [ApiPelatihController::class, 'listPelatih']); 

        Route::get('/pelatih/profile', [ApiPelatihController::class, 'profile']);
        Route::get('/pelatih/dashboard', [ApiPelatihController::class, 'dashboard']);
        // 🟢 BARU: Jalur API untuk menarik data lonceng notifikasi personal Coach (Remind Absen & Takeover)
        Route::get('/pelatih/notifications', [ApiPelatihController::class, 'notifications']);
        Route::get('/pelatih/jadwal', [ApiPelatihController::class, 'listJadwal']);
        Route::get('/pelatih/jadwal/{id}/atlet', [ApiPelatihController::class, 'getAtletByJadwal']);
        Route::get('/pelatih/kalender-full', [ApiPelatihController::class, 'kalenderJadwal']);
        Route::post('/pelatih/absensi/store', [ApiPelatihController::class, 'storeAbsensi']);
        Route::post('/pelatih/jadwal/{id}/attendance/open', [AttendanceQrController::class, 'open']);
        Route::post('/pelatih/jadwal/{id}/attendance/scan', [AttendanceQrController::class, 'scan']);
        Route::post('/pelatih/jadwal/{id}/attendance/manual', [AttendanceQrController::class, 'manual']);
        Route::post('/pelatih/jadwal/{id}/attendance/close', [AttendanceQrController::class, 'close']);

        // 💡 SINKRONISASI MOBILE: Daftarkan rute penampung kiriman broadcast dari HP Owner & Admin
        Route::middleware('role:owner,admin')->group(function () {
            Route::post('/owner/broadcast', [ApiNotifikasiController::class, 'broadcast']);
        });
        
        // 💡 FITUR HISTORI TAKEOVER: Menyediakan data riwayat ambil alih untuk Owner di Flutter
        Route::get('/owner/histori-takeover', [ApiPelatihController::class, 'historiTakeover']);

        // 📈 GRAFIK KEHADIRAN OWNER: Menjawab request grafik di Dashboard Mobile Pelatih/Owner
        Route::get('/owner/grafik-kehadiran', [ApiPelatihController::class, 'grafikKehadiran']);

        // ⚡ WORKFLOW V2: Rute untuk pelatih mengisi materi dan merilis jadwal kosongan dari Admin
        Route::post('/pelatih/jadwal/{id}/rilis', [ApiPelatihController::class, 'releaseJadwal']);
        Route::get('/pelatih/master-materi', [ApiPelatihController::class, 'listMasterMateri']);
    });

    // ===================================================
    // 4. KHUSUS ATLET / ORANG TUA (Hanya User Ber-Role "atlet" yang Bisa Masuk)
    // ===================================================
    Route::middleware('role:atlet')->group(function () {

        Route::get('/atlet/dashboard', [ApiAtletController::class, 'dashboard']); 
        Route::get('/atlet/profile', [ApiAtletController::class, 'profile']); 
        Route::get('/atlet/attendance-history', [ApiAtletController::class, 'attendanceHistory'])->middleware(EnsureAtletSudahBayar::class);
        Route::get('/atlet/rapor', [ApiAtletController::class, 'rapor'])->middleware(EnsureAtletSudahBayar::class);
        Route::get('/atlet/attendance-qr', [AttendanceQrController::class, 'token'])->middleware(EnsureAtletSudahBayar::class);
        // 🟢 BARU: Jalur API untuk menarik data lonceng notifikasi dinamis (SPP & Sesi SKS)
        Route::get('/atlet/notifications', [ApiAtletController::class, 'notifications']);
        

        // Jadwal Latihan (Agar menu kalender di HP Orang Tua jalan)
        Route::get('/jadwal', [JadwalController::class, 'index'])->middleware(EnsureAtletSudahBayar::class);

        // REVISI POIN 4: Amankan rute payment & tagihan ke dalam grup ini agar token pelatih otomatis ditolak server
        Route::post('/payment/token', [ApiPaymentController::class, 'getSnapToken']);
        Route::get('/tagihan', [TagihanController::class, 'index']); 
        Route::post('/tagihan/{id}/upload', [TagihanController::class, 'uploadBukti']); 

        // PERBAIKAN SINKRONISASI: Tambahkan rute fallback notifikasi khusus atlet agar sinkron dengan Flutter
        Route::get('/atlet/notifikasi', [ApiNotifikasiController::class, 'index']);
    });





    // ===================================================
    // 6. NOTIFIKASI
    // ===================================================
    // Menggunakan Controller Notifikasi yang BARU sesuai permintaan
    Route::get('/notifikasi', [ApiNotifikasiController::class, 'index']);

});
