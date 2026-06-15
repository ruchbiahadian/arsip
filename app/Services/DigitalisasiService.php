<?php

namespace App\Services;

use App\Models\ArsipDigital;
use App\Models\QcDigitalisasi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DigitalisasiService
{
    /**
     * Simpan file digital arsip ke storage dan hitung hash
     */
    public static function simpanFile(UploadedFile $file, string $namaFile): array
    {
        $path = 'arsip-digital/' . date('Y/m') . '/' . $namaFile;
        Storage::disk('local')->put($path, file_get_contents($file->getRealPath()));

        $hash = hash_file('sha256', $file->getRealPath());

        return [
            'path_file'    => $path,
            'ukuran_file'  => $file->getSize(),
            'hash_sha256'  => $hash,
            'mime_type'    => $file->getMimeType() ?? 'application/pdf',
        ];
    }

    /**
     * Verifikasi integritas file menggunakan hash
     */
    public static function verifikasiHash(ArsipDigital $digital): bool
    {
        $fullPath = Storage::disk('local')->path($digital->path_file);
        if (!file_exists($fullPath)) return false;

        $hashSekarang = hash_file('sha256', $fullPath);
        return $hashSekarang === $digital->hash_sha256;
    }

    /**
     * Generate nama file digital sesuai standar SOP Klasifikasi
     * Non-pembiayaan: KF.KS.KC-YYYY-NNN_JudulSingkat.pdf
     * Pembiayaan:     [NoRegister] [KodeProduk] [NAMA].pdf
     */
    public static function generateNamaFile(\App\Models\Arsip $arsip, string $ekstensi = 'pdf'): string
    {
        $judul = substr(preg_replace('/[^a-zA-Z0-9_-]/', '', str_replace(' ', '_', $arsip->judul)), 0, 30);

        if ($arsip->is_pembiayaan) {
            return "{$arsip->no_register}_{$arsip->nama_nasabah}.{$ekstensi}";
        }

        return "{$arsip->kode_arsip}_{$judul}.{$ekstensi}";
    }

    /**
     * Hitung progress QC — berapa kriteria yang sudah lulus
     */
    public static function hitungProgressQc(QcDigitalisasi $qc): array
    {
        $kriteria = [
            'qc_kelengkapan_halaman',
            'qc_keterbacaan_teks',
            'qc_orientasi_halaman',
            'qc_area_scan_lengkap',
            'qc_kualitas_warna',
            'qc_kesesuaian_asli',
            'qc_integritas_file',
            'qc_penamaan_file',
            'qc_metadata_lengkap',
        ];

        $lulus = collect($kriteria)->filter(fn($k) => $qc->$k)->count();
        return ['total' => 9, 'lulus' => $lulus, 'persen' => round($lulus / 9 * 100)];
    }

    /**
     * Cek apakah semua kriteria QC lulus
     */
    public static function semuaKriteriaLulus(QcDigitalisasi $qc): bool
    {
        return self::hitungProgressQc($qc)['lulus'] === 9;
    }

    /**
     * Auto-update hash pada semua arsip digital (untuk scheduled verification)
     * Return: jumlah yang gagal verifikasi
     */
    public static function verifikasiSemuaHash(): array
    {
        $gagal = []; $ok = 0;

        ArsipDigital::where('status','valid')
            ->chunk(50, function($chunk) use (&$gagal, &$ok) {
                foreach ($chunk as $d) {
                    if (self::verifikasiHash($d)) {
                        $ok++;
                    } else {
                        $gagal[] = $d->id;
                        $d->update(['status' => 'qc_gagal']);
                    }
                }
            });

        return ['ok' => $ok, 'gagal' => $gagal];
    }
}
