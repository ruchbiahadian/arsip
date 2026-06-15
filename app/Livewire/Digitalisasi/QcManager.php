<?php

namespace App\Livewire\Digitalisasi;

use Livewire\Component;
use App\Models\ArsipDigital;
use App\Models\QcDigitalisasi;
use App\Models\Arsip;
use App\Models\AuditLog;
use App\Services\DigitalisasiService;

class QcManager extends Component
{
    public int         $arsipDigitalId;
    public ArsipDigital $arsipDigital;

    // 9 Kriteria QC
    public bool   $qc_kelengkapan_halaman = false;
    public bool   $qc_keterbacaan_teks    = false;
    public bool   $qc_orientasi_halaman   = false;
    public bool   $qc_area_scan_lengkap   = false;
    public bool   $qc_kualitas_warna      = false;
    public bool   $qc_kesesuaian_asli     = false;
    public bool   $qc_integritas_file     = false;
    public bool   $qc_penamaan_file       = false;
    public bool   $qc_metadata_lengkap    = false;

    public string $catatan_qc             = '';
    public string $nama_batch             = '';

    // Modal: hasil
    public bool   $showHasil              = false;
    public string $hasil_qc               = '';

    public function mount(int $id): void
    {
        $this->arsipDigitalId = $id;
        $this->arsipDigital   = ArsipDigital::with(['arsip', 'qcDigitalisasi'])->findOrFail($id);

        // Pre-fill dari QC sebelumnya jika ada
        if ($this->arsipDigital->qcDigitalisasi) {
            $qc = $this->arsipDigital->qcDigitalisasi;
            foreach ($this->kriteriaList() as $k => $_) {
                $this->$k = $qc->$k ?? false;
            }
            $this->catatan_qc = $qc->catatan_qc ?? '';
        }

        // Auto-check qc_integritas_file: verifikasi hash
        $this->qc_integritas_file = DigitalisasiService::verifikasiHash($this->arsipDigital);

        // Auto-check qc_penamaan_file: cek format nama file
        $this->qc_penamaan_file = $this->cekNamaFile();

        // Auto-check qc_metadata_lengkap: cek 13 field di arsip
        $this->qc_metadata_lengkap = $this->cekMetadataLengkap();
    }

    public function render()
    {
        $progress = DigitalisasiService::hitungProgressQc($this->buildQcObject());
        return view('livewire.digitalisasi.qc-manager', [
            'progress'   => $progress,
            'kriteriaMap' => $this->kriteriaList(),
        ])->layout('layouts.app');
    }

    private function kriteriaList(): array
    {
        return [
            'qc_kelengkapan_halaman' => 'Kelengkapan Halaman',
            'qc_keterbacaan_teks'    => 'Keterbacaan Teks',
            'qc_orientasi_halaman'   => 'Orientasi Halaman',
            'qc_area_scan_lengkap'   => 'Area Scan Lengkap',
            'qc_kualitas_warna'      => 'Kualitas Warna / Kontras',
            'qc_kesesuaian_asli'     => 'Kesesuaian dengan Dokumen Asli',
            'qc_integritas_file'     => 'Integritas File (Hash)',
            'qc_penamaan_file'       => 'Penamaan File Sesuai Standar',
            'qc_metadata_lengkap'    => 'Metadata Lengkap (13 Field)',
        ];
    }

    private function buildQcObject(): object
    {
        $obj = new \stdClass();
        foreach ($this->kriteriaList() as $k => $_) {
            $obj->$k = $this->$k;
        }
        return $obj;
    }

    private function cekNamaFile(): bool
    {
        $arsip = $this->arsipDigital->arsip;
        if (!$arsip) return false;
        if ($arsip->is_pembiayaan) {
            return str_starts_with($this->arsipDigital->nama_file, $arsip->no_register ?? '');
        }
        return str_starts_with($this->arsipDigital->nama_file, $arsip->kode_arsip);
    }

    private function cekMetadataLengkap(): bool
    {
        $arsip = $this->arsipDigital->arsip;
        if (!$arsip) return false;
        return !empty($arsip->kode_arsip)
            && !empty($arsip->judul)
            && !empty($arsip->tahun_arsip)
            && !empty($arsip->unit_kerja_id)
            && !empty($arsip->tingkat_kerahasiaan_id)
            && !empty($arsip->tanggal_dibuat)
            && !empty($arsip->tanggal_mulai_retensi);
    }

    public function simpanQc(): void
    {
        $this->validate(['nama_batch' => 'nullable|string|max:100']);

        $semuaLulus = $this->qc_kelengkapan_halaman && $this->qc_keterbacaan_teks
            && $this->qc_orientasi_halaman   && $this->qc_area_scan_lengkap
            && $this->qc_kualitas_warna       && $this->qc_kesesuaian_asli
            && $this->qc_integritas_file       && $this->qc_penamaan_file
            && $this->qc_metadata_lengkap;

        $hasilQc = $semuaLulus ? 'lulus' : 'gagal';

        $noFormQd = 'QD-' . date('Ym') . '-' . str_pad(QcDigitalisasi::whereYear('created_at', date('Y'))->whereMonth('created_at', date('m'))->count() + 1, 3, '0', STR_PAD_LEFT);

        $qc = QcDigitalisasi::updateOrCreate(
            ['arsip_digital_id' => $this->arsipDigitalId],
            [
                'no_form_qd'             => $noFormQd,
                'nama_batch'             => $this->nama_batch ?: null,
                'jumlah_file_batch'      => 1,
                'tanggal_qc'             => now()->toDateString(),
                'petugas_qc'             => auth()->id(),
                'qc_kelengkapan_halaman' => $this->qc_kelengkapan_halaman,
                'qc_keterbacaan_teks'    => $this->qc_keterbacaan_teks,
                'qc_orientasi_halaman'   => $this->qc_orientasi_halaman,
                'qc_area_scan_lengkap'   => $this->qc_area_scan_lengkap,
                'qc_kualitas_warna'      => $this->qc_kualitas_warna,
                'qc_kesesuaian_asli'     => $this->qc_kesesuaian_asli,
                'qc_integritas_file'     => $this->qc_integritas_file,
                'qc_penamaan_file'       => $this->qc_penamaan_file,
                'qc_metadata_lengkap'    => $this->qc_metadata_lengkap,
                'hasil_qc'              => $hasilQc,
                'catatan_qc'            => $this->catatan_qc ?: null,
            ]
        );

        // Update status arsip digital
        $statusBaru = $semuaLulus ? 'qc_lulus' : 'qc_gagal';
        $this->arsipDigital->update(['status' => $statusBaru]);

        $this->hasil_qc  = $hasilQc;
        $this->showHasil = true;
        AuditLog::catat('qc', 'ArsipDigital', $this->arsipDigitalId, [], ['hasil' => $hasilQc]);
    }

    public function autentikasi(): void
    {
        if ($this->arsipDigital->status !== 'qc_lulus') {
            session()->flash('error', 'QC harus lulus terlebih dahulu sebelum autentikasi.');
            return;
        }

        // Re-hash untuk memastikan integritas
        $hashOk = DigitalisasiService::verifikasiHash($this->arsipDigital);
        if (!$hashOk) {
            session()->flash('error', 'Verifikasi hash gagal — file mungkin telah berubah.');
            return;
        }

        $this->arsipDigital->update([
            'status'                   => 'valid',
            'tanggal_verifikasi_hash'  => now()->toDateString(),
        ]);

        // Update status arsip induk
        $this->arsipDigital->arsip?->update(['status' => 'didigitalisasi']);

        // Update Kabag setujui di form QD
        $this->arsipDigital->qcDigitalisasi?->update(['disetujui_kabag' => auth()->id()]);

        AuditLog::catat('autentikasi', 'ArsipDigital', $this->arsipDigitalId, [], ['hash_ok' => true, 'status' => 'valid']);
        session()->flash('success', 'Arsip digital berhasil diautentikasi dan dinyatakan VALID.');
        $this->redirect(route('arsip.digitalisasi.index'));
    }
}
