<?php

namespace App\Livewire\Arsip;

use Livewire\Component;
use App\Models\Arsip;
use App\Models\KodeFungsi;
use App\Models\KodeSubFungsi;
use App\Models\KodeCabang;
use App\Models\UnitKerja;
use App\Models\JraMaster;
use App\Models\TingkatKerahasiaan;
use App\Services\ArsipService;
use App\Models\AuditLog;
use Carbon\Carbon;

class ArsipCreate extends Component
{
    // Mode: pembiayaan atau non-pembiayaan
    public bool $isPembiayaan = false;

    // Kode fields (non-pembiayaan)
    public int    $kode_fungsi_id    = 0;
    public int    $kode_sub_fungsi_id = 0;
    public int    $kode_cabang_id    = 0;
    public int    $tahun_arsip       = 0;
    public string $kodePreview       = '';

    // Kode fields (pembiayaan)
    public string $no_register       = '';
    public string $no_kontrak        = '';
    public string $no_cif            = '';
    public string $nama_nasabah      = '';

    // Metadata
    public int    $unit_kerja_id          = 0;
    public int    $tingkat_kerahasiaan_id = 0;
    public string $judul                  = '';
    public string $deskripsi              = '';
    public string $tanggal_dibuat         = '';

    // Retensi
    public int    $jra_master_id         = 0;
    public string $tanggal_mulai_retensi = '';
    public string $retensiInfo           = '';

    // Status & catatan
    public string $status   = 'aktif';
    public string $catatan  = '';

    // UI
    public bool $showKodePreview = false;
    public bool $jraAutoLoaded   = false;

    protected function rules(): array
    {
        $rules = [
            'unit_kerja_id'         => 'required|exists:unit_kerja,id',
            'tingkat_kerahasiaan_id'=> 'required|exists:tingkat_kerahasiaan,id',
            'judul'                 => 'required|string|max:255',
            'deskripsi'             => 'nullable|string',
            'tanggal_dibuat'        => 'required|date',
            'tanggal_mulai_retensi' => 'required|date',
            'status'                => 'required|in:aktif,inaktif',
            'catatan'               => 'nullable|string',
        ];

        if ($this->isPembiayaan) {
            $rules['no_register']  = 'required|string|max:30|unique:arsip,no_register';
            $rules['no_kontrak']   = 'nullable|string|max:50';
            $rules['no_cif']       = 'nullable|string|max:30';
            $rules['nama_nasabah'] = 'required|string|max:100';
        } else {
            $rules['kode_fungsi_id']     = 'required|integer|min:1';
            $rules['kode_sub_fungsi_id'] = 'required|integer|min:1';
            $rules['kode_cabang_id']     = 'required|integer|min:1';
            $rules['tahun_arsip']        = 'required|integer|min:2000|max:2099';
            $rules['jra_master_id']      = 'required|integer|min:1';
        }

        return $rules;
    }

    protected $messages = [
        'kode_fungsi_id.min'         => 'Kode fungsi wajib dipilih.',
        'kode_sub_fungsi_id.min'     => 'Sub-fungsi wajib dipilih.',
        'kode_cabang_id.min'         => 'Kode cabang wajib dipilih.',
        'tahun_arsip.min'            => 'Tahun arsip wajib diisi.',
        'unit_kerja_id.required'     => 'Unit kerja wajib dipilih.',
        'tingkat_kerahasiaan_id.required' => 'Tingkat kerahasiaan wajib dipilih.',
        'no_register.unique'         => 'No. Register sudah terdaftar dalam sistem.',
    ];

    public function mount(): void
    {
        $this->tahun_arsip        = (int) date('Y');
        $this->tanggal_dibuat     = date('Y-m-d');
        $this->tanggal_mulai_retensi = date('Y-m-d');
    }

    // ── Reactive: generate preview kode saat field berubah ──────
    public function updatedKodeFungsiId(): void
    {
        $this->kode_sub_fungsi_id = 0;
        $this->kodePreview        = '';
        $this->jraAutoLoaded      = false;
        $this->retensiInfo        = '';
    }

    public function updatedKodeSubFungsiId(): void
    {
        $this->generateKodePreview();
        $this->autoLoadJra();
    }

    public function updatedKodeCabangId(): void  { $this->generateKodePreview(); }
    public function updatedTahunArsip(): void     { $this->generateKodePreview(); }

    private function generateKodePreview(): void
    {
        if ($this->kode_sub_fungsi_id && $this->kode_cabang_id && $this->tahun_arsip >= 2000) {
            $this->kodePreview      = ArsipService::generateKode(
                $this->kode_sub_fungsi_id,
                $this->kode_cabang_id,
                $this->tahun_arsip
            );
            $this->showKodePreview = true;
        } else {
            $this->kodePreview     = '';
            $this->showKodePreview = false;
        }
    }

    private function autoLoadJra(): void
    {
        if ($this->kode_sub_fungsi_id) {
            $jra = ArsipService::getJraBySubFungsi($this->kode_sub_fungsi_id);
            if ($jra) {
                $this->jra_master_id = $jra->id;
                $this->jraAutoLoaded = true;
                $this->retensiInfo   = "Retensi Aktif: {$jra->retensi_aktif} thn | Inaktif: {$jra->retensi_inaktif} thn | Nasib: {$jra->nasib_akhir_label}";
            } else {
                $this->jra_master_id = 0;
                $this->jraAutoLoaded = false;
                $this->retensiInfo   = 'Belum ada JRA untuk sub-fungsi ini — pilih manual atau ajukan FUKA.';
            }
        }
    }

    public function render()
    {
        $subFungsiList = $this->kode_fungsi_id
            ? KodeSubFungsi::where('kode_fungsi_id', $this->kode_fungsi_id)
                           ->where('is_aktif', true)
                           ->orderBy('kode')
                           ->get()
            : collect();

        $unitKerjaList = $this->kode_cabang_id
            ? UnitKerja::where('kode_cabang_id', $this->kode_cabang_id)
                       ->where('is_aktif', true)
                       ->orderBy('nama')
                       ->get()
            : UnitKerja::where('is_aktif', true)->orderBy('nama')->get();

        $jraList = KodeSubFungsi::with('jraMaster')
                                ->whereHas('jraMaster', fn($q) => $q->where('is_aktif', true))
                                ->orderBy('kode')
                                ->get()
                                ->map(fn($ks) => [
                                    'id'    => $ks->jraMaster->id,
                                    'label' => "{$ks->kode} — {$ks->jraMaster->retensi_aktif}+{$ks->jraMaster->retensi_inaktif} thn ({$ks->jraMaster->nasib_akhir})",
                                ]);

        return view('livewire.arsip.arsip-create', [
            'fungsiList'    => KodeFungsi::where('is_aktif', true)->orderBy('kode')->get(),
            'subFungsiList' => $subFungsiList,
            'cabangList'    => KodeCabang::where('is_aktif', true)->orderBy('kode')->get(),
            'unitKerjaList' => $unitKerjaList,
            'kerahasiaanList' => TingkatKerahasiaan::where('is_aktif', true)->orderBy('urutan')->get(),
            'jraList'       => $jraList,
        ])->layout('layouts.app');
    }

    public function save(): void
    {
        $validated = $this->validate();

        // Hitung kode arsip
        if ($this->isPembiayaan) {
            $kodeArsip  = $this->no_register;
            $nomorUrut  = null;
        } else {
            $kodeArsip  = $this->kodePreview ?: ArsipService::generateKode(
                $this->kode_sub_fungsi_id,
                $this->kode_cabang_id,
                $this->tahun_arsip
            );
            $nomorUrut  = (int) substr($kodeArsip, -3);
        }

        // Hitung akhir retensi
        $retensiDates = [];
        if ($this->jra_master_id && $this->tanggal_mulai_retensi) {
            $retensiDates = ArsipService::hitungRetensi(
                Carbon::parse($this->tanggal_mulai_retensi),
                $this->jra_master_id
            );
        }

        $arsip = Arsip::create([
            'kode_arsip'              => $kodeArsip,
            'kode_sub_fungsi_id'      => $this->isPembiayaan ? null : $this->kode_sub_fungsi_id,
            'kode_cabang_id'          => $this->kode_cabang_id ?: $this->getCabangFromUnit(),
            'unit_kerja_id'           => $this->unit_kerja_id,
            'jra_master_id'           => $this->jra_master_id ?: null,
            'tingkat_kerahasiaan_id'  => $this->tingkat_kerahasiaan_id,
            'judul'                   => $this->judul,
            'deskripsi'               => $this->deskripsi,
            'tahun_arsip'             => $this->isPembiayaan ? (int)date('Y', strtotime($this->tanggal_dibuat)) : $this->tahun_arsip,
            'nomor_urut'              => $nomorUrut,
            'is_pembiayaan'           => $this->isPembiayaan,
            'no_register'             => $this->isPembiayaan ? $this->no_register : null,
            'no_kontrak'              => $this->no_kontrak ?: null,
            'no_cif'                  => $this->no_cif ?: null,
            'nama_nasabah'            => $this->isPembiayaan ? $this->nama_nasabah : null,
            'tanggal_dibuat'          => $this->tanggal_dibuat,
            'tanggal_mulai_retensi'   => $this->tanggal_mulai_retensi ?: null,
            'akhir_retensi_aktif'     => $retensiDates['akhir_retensi_aktif'] ?? null,
            'akhir_retensi_inaktif'   => $retensiDates['akhir_retensi_inaktif'] ?? null,
            'status'                  => $this->status,
            'catatan'                 => $this->catatan ?: null,
            'created_by'              => auth()->id(),
        ]);

        AuditLog::catat('create', 'Arsip', $arsip->id, [], $arsip->only(['kode_arsip', 'judul']));

        session()->flash('success', "Arsip berhasil didaftarkan dengan kode: {$kodeArsip}");
        $this->redirect(route('arsip.index'));
    }

    private function getCabangFromUnit(): int
    {
        if (!$this->unit_kerja_id) return 1;
        return \App\Models\UnitKerja::find($this->unit_kerja_id)?->kode_cabang_id ?? 1;
    }
}
