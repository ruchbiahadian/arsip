<?php

namespace App\Livewire\Penyimpanan;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Arsip;
use App\Models\ArsipLokasi;
use App\Models\LokasiPenyimpanan;
use App\Models\KodeCabang;
use App\Models\AuditLog;

class PenyimpananIndex extends Component
{
    use WithPagination;

    // Filter
    public string $search        = '';
    public string $filterCabang  = '';
    public string $filterLokasi  = '';
    public string $filterStatus  = 'semua'; // semua | belum_ditetapkan | sudah_ditetapkan

    // Modal: assign lokasi
    public bool   $showAssign    = false;
    public ?int   $arsipIdAssign = null;
    public string $arsipKode     = '';
    public string $arsipJudul    = '';

    // Form assign
    public int    $lokasi_id     = 0;
    public string $no_box        = '';
    public string $no_rak        = '';
    public string $tanggal_masuk = '';

    // Modal: pindah lokasi
    public bool   $showPindah    = false;
    public ?int   $arsipLokasiId = null;
    public int    $lokasi_baru_id= 0;
    public string $no_box_baru   = '';
    public string $catatan_pindah= '';

    protected $rules = [
        'lokasi_id'     => 'required|exists:lokasi_penyimpanan,id',
        'tanggal_masuk' => 'required|date',
        'no_box'        => 'nullable|string|max:20',
        'no_rak'        => 'nullable|string|max:20',
    ];

    public function updatingSearch()       { $this->resetPage(); }
    public function updatingFilterLokasi() { $this->resetPage(); }
    public function updatingFilterCabang() { $this->resetPage(); }

    public function render()
    {
        $query = Arsip::with(['kodeSubFungsi','kodeCabang','lokasiAktif.lokasi','unitKerja'])
                      ->whereNotIn('status', ['musnah']);

        if ($this->search) {
            $query->where(fn($q) =>
                $q->where('kode_arsip','like',"%{$this->search}%")
                  ->orWhere('judul','like',"%{$this->search}%")
            );
        }
        if ($this->filterCabang) $query->where('kode_cabang_id',$this->filterCabang);
        if ($this->filterStatus === 'belum_ditetapkan') {
            $query->whereDoesntHave('lokasiAktif');
        } elseif ($this->filterStatus === 'sudah_ditetapkan') {
            $query->whereHas('lokasiAktif');
        }
        if ($this->filterLokasi) {
            $query->whereHas('lokasiAktif', fn($q) => $q->where('lokasi_penyimpanan_id',$this->filterLokasi));
        }

        // Stats
        $statsBelum  = Arsip::whereDoesntHave('lokasiAktif')->whereNotIn('status',['musnah'])->count();
        $statsSudah  = Arsip::whereHas('lokasiAktif')->count();

        // Lokasi list untuk filter dropdown
        $lokasiList = LokasiPenyimpanan::where('is_aktif',true)->orderBy('kode_lokasi')->get();

        return view('livewire.penyimpanan.penyimpanan-index', [
            'arsipList'   => $query->orderBy('kode_arsip')->paginate(20),
            'cabangList'  => KodeCabang::where('is_aktif',true)->orderBy('kode')->get(),
            'lokasiList'  => $lokasiList,
            'statsBelum'  => $statsBelum,
            'statsSudah'  => $statsSudah,
        ])->layout('layouts.app');
    }

    public function openAssign(int $arsipId): void
    {
        $arsip = Arsip::findOrFail($arsipId);
        $this->arsipIdAssign  = $arsipId;
        $this->arsipKode      = $arsip->kode_arsip;
        $this->arsipJudul     = $arsip->judul;
        $this->lokasi_id      = 0;
        $this->no_box         = '';
        $this->no_rak         = '';
        $this->tanggal_masuk  = date('Y-m-d');
        $this->showAssign     = true;
        $this->resetValidation();
    }

    public function simpanLokasi(): void
    {
        $this->validate($this->rules);

        $arsip = Arsip::findOrFail($this->arsipIdAssign);

        // Nonaktifkan lokasi lama jika ada
        ArsipLokasi::where('arsip_id', $this->arsipIdAssign)
                   ->where('is_aktif', true)
                   ->update(['is_aktif' => false, 'tanggal_keluar' => date('Y-m-d')]);

        // Buat lokasi baru
        ArsipLokasi::create([
            'arsip_id'             => $this->arsipIdAssign,
            'lokasi_penyimpanan_id'=> $this->lokasi_id,
            'no_box'               => $this->no_box ?: null,
            'no_rak'               => $this->no_rak ?: null,
            'tanggal_masuk'        => $this->tanggal_masuk,
            'is_aktif'             => true,
            'created_by'           => auth()->id(),
        ]);

        // Update status arsip ke 'inaktif' jika lokasi adalah ruangan/record center
        $lokasi = LokasiPenyimpanan::find($this->lokasi_id);
        if ($lokasi && $lokasi->tipe === 'ruangan' && $arsip->status === 'aktif') {
            $arsip->update(['status' => 'inaktif']);
        }

        AuditLog::catat('assign_lokasi','Arsip',$this->arsipIdAssign,[],['lokasi_id'=>$this->lokasi_id]);
        session()->flash('success',"Lokasi penyimpanan arsip {$this->arsipKode} berhasil ditetapkan.");
        $this->showAssign = false;
    }

    public function openPindah(int $arsipLokasiId): void
    {
        $this->arsipLokasiId  = $arsipLokasiId;
        $this->lokasi_baru_id = 0;
        $this->no_box_baru    = '';
        $this->catatan_pindah = '';
        $this->showPindah     = true;
    }

    public function pindahLokasi(): void
    {
        $this->validate([
            'lokasi_baru_id' => 'required|exists:lokasi_penyimpanan,id|different:arsipLokasiId',
        ]);

        $old = ArsipLokasi::findOrFail($this->arsipLokasiId);
        $old->update(['is_aktif'=>false,'tanggal_keluar'=>date('Y-m-d')]);

        $new = ArsipLokasi::create([
            'arsip_id'             => $old->arsip_id,
            'lokasi_penyimpanan_id'=> $this->lokasi_baru_id,
            'no_box'               => $this->no_box_baru ?: null,
            'tanggal_masuk'        => date('Y-m-d'),
            'is_aktif'             => true,
            'created_by'           => auth()->id(),
        ]);

        AuditLog::catat('pindah_lokasi','Arsip',$old->arsip_id,[
            'dari'=>$old->lokasi_penyimpanan_id
        ],['ke'=>$this->lokasi_baru_id]);

        session()->flash('success','Arsip berhasil dipindahkan ke lokasi baru.');
        $this->showPindah = false;
    }
}
