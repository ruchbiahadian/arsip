<?php

namespace App\Services;

use App\Models\Arsip;
use App\Models\KodeFungsi;
use App\Models\KodeSubFungsi;
use App\Models\KodeCabang;
use App\Models\JraMaster;
use Carbon\Carbon;

class ArsipService
{
    /**
     * Generate kode arsip non-pembiayaan: KF.KS.KC-YYYY-NNN
     */
    public static function generateKode(int $ksFungsiId, int $cabangId, int $tahun): string
    {
        $ks = KodeSubFungsi::with('kodeFungsi')->findOrFail($ksFungsiId);
        $kc = KodeCabang::findOrFail($cabangId);

        $prefix = "{$ks->kode}.{$kc->kode}-{$tahun}-";

        $last = Arsip::where('kode_arsip', 'like', "{$prefix}%")
                     ->whereYear('tanggal_dibuat', $tahun)
                     ->max('nomor_urut');

        $next = ($last ?? 0) + 1;

        return $prefix . str_pad($next, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Hitung tanggal akhir retensi dari tanggal mulai + JRA
     */
    public static function hitungRetensi(Carbon $tanggalMulai, int $jraId): array
    {
        $jra = JraMaster::findOrFail($jraId);

        $akhirAktif   = $tanggalMulai->copy()->addYears($jra->retensi_aktif);
        $akhirInaktif = $akhirAktif->copy()->addYears($jra->retensi_inaktif);

        return [
            'akhir_retensi_aktif'   => $akhirAktif,
            'akhir_retensi_inaktif' => $akhirInaktif,
        ];
    }

    /**
     * Lookup JRA dari kode_sub_fungsi_id
     */
    public static function getJraBySubFungsi(int $ksFungsiId): ?JraMaster
    {
        return JraMaster::where('kode_sub_fungsi_id', $ksFungsiId)
                        ->where('is_aktif', true)
                        ->first();
    }

    /**
     * Hitung nomor urut berikutnya dalam kelompok kode
     */
    public static function nextNomorUrut(string $prefix, int $tahun): int
    {
        $last = Arsip::where('kode_arsip', 'like', "{$prefix}%")
                     ->whereYear('tanggal_dibuat', $tahun)
                     ->max('nomor_urut');
        return ($last ?? 0) + 1;
    }

    /**
     * Get statistik dashboard arsip
     */
    public static function getStats(): array
    {
        return [
            'total'            => Arsip::count(),
            'aktif'            => Arsip::where('status', 'aktif')->count(),
            'inaktif'          => Arsip::where('status', 'inaktif')->count(),
            'dipinjam'         => Arsip::where('status', 'dipinjam')->count(),
            'didigitalisasi'   => Arsip::where('status', 'didigitalisasi')->count(),
            'menunggu_musnah'  => Arsip::where('status', 'menunggu_musnah')->count(),
            'retensi_melewati' => Arsip::whereNotNull('akhir_retensi_inaktif')
                                       ->whereDate('akhir_retensi_inaktif', '<', now())
                                       ->whereNotIn('status', ['musnah','permanen'])
                                       ->count(),
            'retensi_mendekati'=> Arsip::whereNotNull('akhir_retensi_inaktif')
                                       ->whereDate('akhir_retensi_inaktif', '<=', now()->addMonths(6))
                                       ->whereDate('akhir_retensi_inaktif', '>=', now())
                                       ->whereNotIn('status', ['musnah','permanen'])
                                       ->count(),
        ];
    }
}
