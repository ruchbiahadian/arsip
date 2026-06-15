<?php
namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\LogPeminjaman;
use App\Models\LogPenerimaan;
use App\Models\AuditLog;
use App\Models\KodeFungsi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // KPI cards
        $kpi = [
            ['label'=>'Total Arsip','value'=>Arsip::count(),'color'=>'#1A3A5C','sub'=>'terdaftar'],
            ['label'=>'Arsip Aktif','value'=>Arsip::where('status','aktif')->count(),'color'=>'#1A7A4A'],
            ['label'=>'Arsip Inaktif','value'=>Arsip::where('status','inaktif')->count(),'color'=>'#0D7A8A'],
            ['label'=>'Dipinjam','value'=>Arsip::where('status','dipinjam')->count(),'color'=>'#E67E22'],
            ['label'=>'Didigitalisasi','value'=>Arsip::where('status','didigitalisasi')->count(),'color'=>'#5D3A8E'],
            ['label'=>'Menunggu Musnah','value'=>Arsip::where('status','menunggu_musnah')->count(),'color'=>'#C0392B'],
        ];

        // Alert: arsip terlambat
        $terlambat = LogPeminjaman::with('arsip')
            ->where('status','dipinjam')
            ->where('tanggal_wajib_kembali','<',now())
            ->orderBy('tanggal_wajib_kembali')
            ->limit(10)->get();

        // Alert: retensi mendekati/melewati batas
        $retensiAlert = Arsip::with('unitKerja')
            ->whereNotNull('akhir_retensi_inaktif')
            ->whereDate('akhir_retensi_inaktif', '<=', now()->addMonths(6))
            ->whereNotIn('status', ['musnah','permanen'])
            ->orderBy('akhir_retensi_inaktif')
            ->limit(10)->get();

        return view('dashboard', compact('kpi','terlambat','retensiAlert'));
    }
}
