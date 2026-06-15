<?php

namespace App\Services;

use App\Models\BeritaAcaraPemusnahan;
use Barryvdh\DomPDF\Facade\Pdf;

class PemusnahanService
{
    public static function getTipeBA(string $metode): string
    {
        return in_array($metode,['secure_delete','degaussing']) ? 'digital' : 'fisik';
    }

    /**
     * Generate PDF Berita Acara Pemusnahan dan return sebagai response download
     */
    public static function generateBAResponse(int $baId): \Illuminate\Http\Response
    {
        $ba = BeritaAcaraPemusnahan::with([
            'usulanPemusnahan.detail.arsip.kodeSubFungsi.kodeFungsi',
            'usulanPemusnahan.detail.arsip.kodeCabang',
        ])->findOrFail($baId);

        $pdf = Pdf::loadView('pdf.berita-acara-pemusnahan', compact('ba'))
                  ->setPaper('a4','portrait');

        return $pdf->download("BA_Pemusnahan_{$ba->no_ba}.pdf");
    }

    /**
     * Generate PDF Laporan Daftar Arsip
     */
    public static function generateLaporanArsipPDF(array $filters = []): \Illuminate\Http\Response
    {
        $query = \App\Models\Arsip::with(['kodeSubFungsi.kodeFungsi','kodeCabang','unitKerja','tingkatKerahasiaan']);
        if (!empty($filters['status']))       $query->where('status',$filters['status']);
        if (!empty($filters['kode_cabang']))  $query->where('kode_cabang_id',$filters['kode_cabang']);
        if (!empty($filters['tahun']))        $query->where('tahun_arsip',$filters['tahun']);
        if (!empty($filters['kode_fungsi']))  $query->whereHas('kodeSubFungsi.kodeFungsi',fn($q)=>$q->where('id',$filters['kode_fungsi']));

        $arsipList   = $query->orderBy('kode_arsip')->get();
        $tanggalCetak= now()->isoFormat('D MMMM Y');
        $filterLabel = self::buildFilterLabel($filters);

        $pdf = Pdf::loadView('pdf.laporan-arsip', compact('arsipList','tanggalCetak','filterLabel'))
                  ->setPaper('a4','landscape');

        return $pdf->download('Laporan_Arsip_'.date('Ymd').'.pdf');
    }

    private static function buildFilterLabel(array $filters): string
    {
        $labels = ['Semua data'];
        if (!empty($filters['status']))    $labels[] = 'Status: '.ucfirst($filters['status']);
        if (!empty($filters['tahun']))     $labels[] = 'Tahun: '.$filters['tahun'];
        return implode(' · ',$labels);
    }
}
