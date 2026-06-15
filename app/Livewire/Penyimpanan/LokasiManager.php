<?php

namespace App\Livewire\Penyimpanan;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\LokasiPenyimpanan;
use App\Models\KodeCabang;
use App\Models\AuditLog;

class LokasiManager extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $filterCabang = '';
    public string $filterTipe   = '';

    public ?int   $editId       = null;
    public int    $kode_cabang_id = 0;
    public string $tipe         = 'kabinet';
    public string $kode_lokasi  = '';
    public string $nama         = '';
    public string $kapasitas    = '';
    public bool   $is_aktif     = true;
    public bool   $showForm     = false;
    public bool   $showDelete   = false;
    public ?int   $deleteId     = null;

    protected $rules = [
        'kode_cabang_id' => 'required|exists:kode_cabang,id',
        'tipe'           => 'required|in:kabinet,rak,box,ruangan,digital',
        'kode_lokasi'    => 'required|string|max:30',
        'nama'           => 'required|string|max:100',
        'kapasitas'      => 'nullable|integer|min:1',
        'is_aktif'       => 'boolean',
    ];

    public function updatingSearch() { $this->resetPage(); }

    public function render()
    {
        $query = LokasiPenyimpanan::with('kodeCabang')->withCount([
            'arsipLokasi as jumlah_arsip' => fn($q) => $q->where('is_aktif', true)
        ]);

        if ($this->search)       $query->where(fn($q) => $q->where('kode_lokasi','like',"%{$this->search}%")->orWhere('nama','like',"%{$this->search}%"));
        if ($this->filterCabang) $query->where('kode_cabang_id', $this->filterCabang);
        if ($this->filterTipe)   $query->where('tipe', $this->filterTipe);

        return view('livewire.penyimpanan.lokasi-manager', [
            'items'      => $query->orderBy('kode_lokasi')->paginate(20),
            'cabangList' => KodeCabang::where('is_aktif', true)->orderBy('kode')->get(),
        ])->layout('layouts.app');
    }

    public function openCreate(): void
    {
        $this->reset(['editId','kode_lokasi','nama','kapasitas']);
        $this->kode_cabang_id = 0;
        $this->tipe    = 'kabinet';
        $this->is_aktif = true;
        $this->showForm = true;
        $this->resetValidation();
    }

    public function openEdit(int $id): void
    {
        $item = LokasiPenyimpanan::findOrFail($id);
        $this->editId        = $id;
        $this->kode_cabang_id = $item->kode_cabang_id;
        $this->tipe          = $item->tipe;
        $this->kode_lokasi   = $item->kode_lokasi;
        $this->nama          = $item->nama;
        $this->kapasitas     = $item->kapasitas ?? '';
        $this->is_aktif      = $item->is_aktif;
        $this->showForm      = true;
        $this->resetValidation();
    }

    public function save(): void
    {
        $rules = $this->rules;
        $rules['kode_lokasi'] .= '|'.($this->editId
            ? 'unique:lokasi_penyimpanan,kode_lokasi,'.$this->editId
            : 'unique:lokasi_penyimpanan,kode_lokasi');

        $v = $this->validate($rules);
        if (empty($v['kapasitas'])) $v['kapasitas'] = null;

        if ($this->editId) {
            $item = LokasiPenyimpanan::findOrFail($this->editId);
            $item->update($v);
            AuditLog::catat('update','LokasiPenyimpanan',$this->editId);
            session()->flash('success','Lokasi penyimpanan diperbarui.');
        } else {
            $item = LokasiPenyimpanan::create($v);
            AuditLog::catat('create','LokasiPenyimpanan',$item->id);
            session()->flash('success','Lokasi penyimpanan ditambahkan.');
        }
        $this->showForm = false;
    }

    public function confirmDelete(int $id): void { $this->deleteId=$id; $this->showDelete=true; }

    public function delete(): void
    {
        $item = LokasiPenyimpanan::withCount(['arsipLokasi as aktif' => fn($q)=>$q->where('is_aktif',true)])->findOrFail($this->deleteId);
        if ($item->aktif > 0) {
            session()->flash('error','Tidak dapat dihapus: masih ada arsip yang tersimpan di lokasi ini.');
            $this->showDelete = false; return;
        }
        AuditLog::catat('delete','LokasiPenyimpanan',$this->deleteId);
        $item->delete();
        session()->flash('success','Lokasi dihapus.');
        $this->showDelete = false;
    }

    public function toggleAktif(int $id): void
    {
        $item = LokasiPenyimpanan::findOrFail($id);
        $item->update(['is_aktif' => !$item->is_aktif]);
    }
}
