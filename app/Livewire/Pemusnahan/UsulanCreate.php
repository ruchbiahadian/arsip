<?php

namespace App\Livewire\Pemusnahan;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Arsip;
use App\Models\UsulanPemusnahan;
use App\Models\UsulanPemusnahanDetail;
use App\Models\AuditLog;

class UsulanCreate extends Component
{
    use WithPagination;

    public string $search        = '';
    public string $filterFungsi  = '';
    public string $filterCabang  = '';

    public array  $arsipDipilih  = [];
    public string $deskripsi     = '';

    // Default metode per arsip [id => metode]
    public array  $metode        = [];

    public function updatingSearch()      { $this->resetPage(); }
    public function updatingFilterFungsi(){ $this->resetPage(); }

    public function render()
    {
        $query = Arsip::with(['kodeSubFungsi.kodeFungsi','kodeCabang','unitKerja','jraMaster'])
                      ->where('status','menunggu_musnah');

        if ($this->search)       $query->where(fn($q)=>$q->where('kode_arsip','like',"%{$this->search}%")->orWhere('judul','like',"%{$this->search}%"));
        if ($this->filterFungsi) $query->whereHas('kodeSubFungsi.kodeFungsi',fn($q)=>$q->where('id',$this->filterFungsi));
        if ($this->filterCabang) $query->where('kode_cabang_id',$this->filterCabang);

        return view('livewire.pemusnahan.usulan-create',[
            'arsipList'  => $query->orderBy('kode_arsip')->paginate(20),
            'fungsiList' => \App\Models\KodeFungsi::where('is_aktif',true)->orderBy('kode')->get(),
            'cabangList' => \App\Models\KodeCabang::where('is_aktif',true)->orderBy('kode')->get(),
        ])->layout('layouts.app');
    }

    public function togglePilih(int $id): void
    {
        if (in_array($id,$this->arsipDipilih)) {
            $this->arsipDipilih = array_values(array_filter($this->arsipDipilih,fn($x)=>$x!==$id));
            unset($this->metode[$id]);
        } else {
            $this->arsipDipilih[] = $id;
            $this->metode[$id]    = 'shredding'; // default
        }
    }

    public function pilihSemua(): void
    {
        $ids = Arsip::where('status','menunggu_musnah')->pluck('id')->toArray();
        foreach ($ids as $id) {
            if (!in_array($id,$this->arsipDipilih)) {
                $this->arsipDipilih[] = $id;
                $this->metode[$id]    = 'shredding';
            }
        }
    }

    public function batalPilihSemua(): void
    {
        $this->arsipDipilih = [];
        $this->metode       = [];
    }

    public function save(): void
    {
        if (empty($this->arsipDipilih)) {
            session()->flash('error','Pilih minimal 1 arsip untuk diusulkan musnah.'); return;
        }

        $no = 'UP-'.date('Y').'-'.str_pad(UsulanPemusnahan::whereYear('created_at',date('Y'))->count()+1,4,'0',STR_PAD_LEFT);

        $usulan = UsulanPemusnahan::create([
            'no_usulan'      => $no,
            'tanggal_usulan' => now()->toDateString(),
            'deskripsi'      => $this->deskripsi ?: null,
            'status'         => 'draft',
            'created_by'     => auth()->id(),
        ]);

        foreach ($this->arsipDipilih as $arsipId) {
            UsulanPemusnahanDetail::create([
                'usulan_pemusnahan_id' => $usulan->id,
                'arsip_id'             => $arsipId,
                'metode_usul'          => $this->metode[$arsipId] ?? 'shredding',
            ]);
        }

        AuditLog::catat('create','UsulanPemusnahan',$usulan->id,[],['no'=>$no,'jumlah'=>count($this->arsipDipilih)]);
        session()->flash('success',"Usulan pemusnahan {$no} berhasil dibuat dengan ".count($this->arsipDipilih)." arsip.");
        $this->redirect(route('arsip.pemusnahan.detail',$usulan->id));
    }
}
