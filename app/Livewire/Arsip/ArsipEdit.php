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

class ArsipEdit extends Component
{
    public int $arsipId;
    public Arsip $arsip;

    // Form fields (same as ArsipCreate but pre-populated)
    public bool   $isPembiayaan         = false;
    public int    $kode_sub_fungsi_id   = 0;
    public int    $kode_fungsi_id       = 0;
    public int    $kode_cabang_id       = 0;
    public int    $unit_kerja_id        = 0;
    public int    $tingkat_kerahasiaan_id = 0;
    public int    $jra_master_id        = 0;
    public string $judul                = '';
    public string $deskripsi            = '';
    public string $tanggal_dibuat       = '';
    public string $tanggal_mulai_retensi= '';
    public string $no_register          = '';
    public string $no_kontrak           = '';
    public string $no_cif               = '';
    public string $nama_nasabah         = '';
    public string $status               = 'aktif';
    public string $catatan              = '';
    public bool   $rekalkulasiRetensi   = false;

    protected function rules(): array
    {
        return [
            'unit_kerja_id'           => 'required|exists:unit_kerja,id',
            'tingkat_kerahasiaan_id'  => 'required|exists:tingkat_kerahasiaan,id',
            'judul'                   => 'required|string|max:255',
            'deskripsi'               => 'nullable|string',
            'tanggal_dibuat'          => 'required|date',
            'tanggal_mulai_retensi'   => 'required|date',
            'status'                  => 'required|in:aktif,inaktif,dipinjam,didigitalisasi,menunggu_musnah,permanen',
            'catatan'                 => 'nullable|string',
            'nama_nasabah'            => 'nullable|string|max:100',
            'no_kontrak'              => 'nullable|string|max:50',
            'no_cif'                  => 'nullable|string|max:30',
        ];
    }

    public function mount(int $id): void
    {
        $this->arsipId = $id;
        $this->arsip   = Arsip::with(['kodeSubFungsi.kodeFungsi'])->findOrFail($id);
        $this->fill([
            'isPembiayaan'           => $this->arsip->is_pembiayaan,
            'kode_sub_fungsi_id'     => $this->arsip->kode_sub_fungsi_id ?? 0,
            'kode_fungsi_id'         => $this->arsip->kodeSubFungsi?->kode_fungsi_id ?? 0,
            'kode_cabang_id'         => $this->arsip->kode_cabang_id,
            'unit_kerja_id'          => $this->arsip->unit_kerja_id,
            'tingkat_kerahasiaan_id' => $this->arsip->tingkat_kerahasiaan_id,
            'jra_master_id'          => $this->arsip->jra_master_id ?? 0,
            'judul'                  => $this->arsip->judul,
            'deskripsi'              => $this->arsip->deskripsi ?? '',
            'tanggal_dibuat'         => $this->arsip->tanggal_dibuat?->format('Y-m-d') ?? '',
            'tanggal_mulai_retensi'  => $this->arsip->tanggal_mulai_retensi?->format('Y-m-d') ?? '',
            'no_register'            => $this->arsip->no_register ?? '',
            'no_kontrak'             => $this->arsip->no_kontrak ?? '',
            'no_cif'                 => $this->arsip->no_cif ?? '',
            'nama_nasabah'           => $this->arsip->nama_nasabah ?? '',
            'status'                 => $this->arsip->status,
            'catatan'                => $this->arsip->catatan ?? '',
        ]);
    }

    public function render()
    {
        $subFungsiList = $this->kode_fungsi_id
            ? KodeSubFungsi::where('kode_fungsi_id', $this->kode_fungsi_id)->where('is_aktif', true)->orderBy('kode')->get()
            : collect();
        $unitKerjaList = UnitKerja::where('is_aktif', true)->orderBy('nama')->get();

        return view('livewire.arsip.arsip-edit', [
            'fungsiList'      => KodeFungsi::where('is_aktif', true)->orderBy('kode')->get(),
            'subFungsiList'   => $subFungsiList,
            'cabangList'      => KodeCabang::where('is_aktif', true)->orderBy('kode')->get(),
            'unitKerjaList'   => $unitKerjaList,
            'kerahasiaanList' => TingkatKerahasiaan::where('is_aktif', true)->orderBy('urutan')->get(),
            'jraList'         => JraMaster::with('kodeSubFungsi')->where('is_aktif', true)->orderBy('id')->get(),
        ])->layout('layouts.app');
    }

    public function save(): void
    {
        $this->validate();
        $old = $this->arsip->toArray();

        $updateData = [
            'unit_kerja_id'          => $this->unit_kerja_id,
            'tingkat_kerahasiaan_id' => $this->tingkat_kerahasiaan_id,
            'jra_master_id'          => $this->jra_master_id ?: null,
            'judul'                  => $this->judul,
            'deskripsi'              => $this->deskripsi ?: null,
            'tanggal_dibuat'         => $this->tanggal_dibuat,
            'tanggal_mulai_retensi'  => $this->tanggal_mulai_retensi,
            'no_kontrak'             => $this->no_kontrak ?: null,
            'no_cif'                 => $this->no_cif ?: null,
            'nama_nasabah'           => $this->nama_nasabah ?: null,
            'status'                 => $this->status,
            'catatan'                => $this->catatan ?: null,
            'updated_by'             => auth()->id(),
        ];

        // Rekalkulasi retensi jika diminta
        if ($this->rekalkulasiRetensi && $this->jra_master_id && $this->tanggal_mulai_retensi) {
            $dates = ArsipService::hitungRetensi(Carbon::parse($this->tanggal_mulai_retensi), $this->jra_master_id);
            $updateData = array_merge($updateData, [
                'akhir_retensi_aktif'   => $dates['akhir_retensi_aktif'],
                'akhir_retensi_inaktif' => $dates['akhir_retensi_inaktif'],
            ]);
        }

        $this->arsip->update($updateData);
        AuditLog::catat('update', 'Arsip', $this->arsipId, $old, $this->arsip->fresh()->toArray());

        session()->flash('success', 'Data arsip berhasil diperbarui.');
        $this->redirect(route('arsip.show', $this->arsipId));
    }
}
