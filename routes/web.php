<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Parameter
use App\Livewire\Parameters\KodeFungsiManager;
use App\Livewire\Parameters\KodeSubFungsiManager;
use App\Livewire\Parameters\KodeCabangManager;
use App\Livewire\Parameters\UnitKerjaManager;
use App\Livewire\Parameters\JraManager;
use App\Livewire\Parameters\TingkatKerahasiaanManager;

// User Management
use App\Livewire\Users\UserIndex;
use App\Livewire\Users\RoleIndex;
use App\Livewire\AuditLogIndex;

// M1 & M2
use App\Livewire\Arsip\ArsipIndex;
use App\Livewire\Arsip\ArsipCreate;
use App\Livewire\Arsip\ArsipEdit;
use App\Livewire\Arsip\FukaManager;
use App\Livewire\Penerimaan\PenerimaanIndex;
use App\Livewire\Penerimaan\PenerimaanCreate;

// M3 & M4
use App\Livewire\Penyimpanan\LokasiManager;
use App\Livewire\Penyimpanan\PenyimpananIndex;
use App\Livewire\Retensi\RetensiDashboard;
use App\Livewire\Retensi\PenilaianIndex;
use App\Livewire\Retensi\PenilaianDetail;

// M5 & M6
use App\Livewire\Peminjaman\PeminjamanIndex;
use App\Livewire\Peminjaman\PeminjamanCreate;
use App\Livewire\Peminjaman\PeminjamanDetail;
use App\Livewire\Digitalisasi\DigitalisasiIndex;
use App\Livewire\Digitalisasi\DigitalisasiCreate;
use App\Livewire\Digitalisasi\QcManager;

// M7 & Laporan
use App\Livewire\Pemusnahan\UsulanIndex;
use App\Livewire\Pemusnahan\UsulanCreate;
use App\Livewire\Pemusnahan\UsulanDetail;
use App\Livewire\Laporan\LaporanIndex;
use App\Services\PemusnahanService;
use Illuminate\Http\Request;

// ── Auth (login / logout) ────────────────────────────────────────
// File ini wajib ada — sudah disertakan di routes/auth.php
require __DIR__ . '/auth.php';

// ── Protected routes (wajib login) ──────────────────────────────
// Catatan: tidak menggunakan middleware 'verified' karena sistem
// internal BPRS tidak memerlukan verifikasi email.
Route::middleware(['auth'])->group(function () {

    // ── Dashboard ───────────────────────────────────────────────
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Parameter Setup ─────────────────────────────────────────
    Route::prefix('parameter')->name('parameter.')->group(function () {
        Route::get('kode-fungsi',         KodeFungsiManager::class)->name('kode-fungsi');
        Route::get('kode-sub-fungsi',     KodeSubFungsiManager::class)->name('kode-sub-fungsi');
        Route::get('kode-cabang',         KodeCabangManager::class)->name('kode-cabang');
        Route::get('unit-kerja',          UnitKerjaManager::class)->name('unit-kerja');
        Route::get('jra',                 JraManager::class)->name('jra');
        Route::get('tingkat-kerahasiaan', TingkatKerahasiaanManager::class)->name('tingkat-kerahasiaan');
    });

    // ── User Management ─────────────────────────────────────────
    Route::get('users',     UserIndex::class)->name('users.index');
    Route::get('roles',     RoleIndex::class)->name('roles.index');
    Route::get('audit-log', AuditLogIndex::class)->name('audit-log');

    // ── Arsip (M1–M7) ───────────────────────────────────────────
    Route::prefix('arsip')->name('arsip.')->group(function () {

        // M1 — Klasifikasi & Pengkodean
        Route::get('/',           ArsipIndex::class)->name('index');
        Route::get('/baru',       ArsipCreate::class)->name('create');
        Route::get('/{id}/edit',  ArsipEdit::class)->name('edit');
        Route::get('/fuka/daftar', FukaManager::class)->name('fuka');
        // Route::get('/{id}', function (int $id) {
        //     return view('livewire.arsip.arsip-detail')->with('arsipId', $id);
        // })->name('show');
        Route::get('/{id}', function ($id) {
            return view('livewire.arsip.arsip-detail')
                ->with('arsipId', (int) $id);
        })->whereNumber('id')->name('show');

        // M2 — Penerimaan & Pencatatan
        Route::get('/penerimaan',        PenerimaanIndex::class)->name('penerimaan');
        Route::get('/penerimaan/catat',  PenerimaanCreate::class)->name('penerimaan.create');

        // M3 — Penyimpanan
        Route::prefix('penyimpanan')->name('penyimpanan.')->group(function () {
            Route::get('/',       PenyimpananIndex::class)->name('index');
            Route::get('/lokasi', LokasiManager::class)->name('lokasi');
        });

        // M4 — Retensi
        Route::prefix('retensi')->name('retensi.')->group(function () {
            Route::get('/',              RetensiDashboard::class)->name('index');
            Route::get('/penilaian',     PenilaianIndex::class)->name('penilaian');
            Route::get('/penilaian/{id}', PenilaianDetail::class)->name('penilaian.detail');
        });

        // M5 — Peminjaman & Pengembalian
        Route::prefix('peminjaman')->name('peminjaman.')->group(function () {
            Route::get('/',      PeminjamanIndex::class)->name('index');
            Route::get('/catat', PeminjamanCreate::class)->name('create');
            Route::get('/{id}',  PeminjamanDetail::class)->name('detail');
        });

        // M6 — Digitalisasi
        Route::prefix('digitalisasi')->name('digitalisasi.')->group(function () {
            Route::get('/',        DigitalisasiIndex::class)->name('index');
            Route::get('/upload',  DigitalisasiCreate::class)->name('create');
            Route::get('/qc/{id}', QcManager::class)->name('qc');
        });

        // M7 — Pemusnahan
        Route::prefix('pemusnahan')->name('pemusnahan.')->group(function () {
            Route::get('/',     UsulanIndex::class)->name('index');
            Route::get('/buat', UsulanCreate::class)->name('buat');
            // Route::get('/ba/{id}', function (int $id) {
            //     return PemusnahanService::generateBAResponse($id);
            // })->name('ba');
            Route::get('/ba/{id}', function (string $id) {
                return PemusnahanService::generateBAResponse((int) $id);
            })->whereNumber('id')->name('ba');
            Route::get('/{id}', UsulanDetail::class)->name('detail');
        });
    });

    // ── Laporan & Export ─────────────────────────────────────────
    Route::get('laporan', LaporanIndex::class)->name('laporan.index');
    Route::get('/laporan/arsip/pdf', function (Request $request) {
        return PemusnahanService::generateLaporanArsipPDF([
            'status'      => $request->status,
            'kode_cabang' => $request->kode_cabang,
            'tahun'       => $request->tahun,
            'kode_fungsi' => $request->kode_fungsi,
        ]);
    })->name('laporan.arsip.pdf');
});
