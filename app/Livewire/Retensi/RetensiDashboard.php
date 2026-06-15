<?php

namespace App\Livewire\Retensi;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Arsip;
use App\Models\PenilaianRetensi;
use App\Models\PenilaianRetensiDetail;
use App\Models\AuditLog;

class RetensiDashboard extends Component
{
    use WithPagination;

    public string $tab          = 'melewati'; // melewati | mendekati | semua
    public string $filterFungsi = '';
    public string $filterCabang = '';
    public string $search       = '';

    // Quick action
    public bool   $showBuatPenilaian  = false;
    public array  $arsipDipilih       = [];
    public string $deskripsiPenilaian = '';

    public function updatingTab()    { $this->resetPage(); $this->arsipDipilih = []; }
    public function updatingSearch() { $this->resetPage(); }

    public function render()
    {
        $query = Arsip::with(['kodeSubFungsi.kodeFungsi','kodeCabang','jraMaster'])
                      ->whereNotNull('akhir_retensi_inaktif')
                      ->whereNotIn('status',['musnah','permanen']);

        if ($this->tab === 'melewati') {
            $query->whereDate('akhir_retensi_inaktif','<',now());
        } elseif ($this->tab === 'mendekati') {
            $query->whereDate('akhir_retensi_inaktif','>=',now())
                  ->whereDate('akhir_retensi_inaktif','<=',now()->addMonths(6));
        }
        if ($this->search)       $query->where(fn($q)=>$q->where('kode_arsip','like',"%{$this->search}%")->orWhere('judul','like',"%{$this->search}%"));
        if ($this->filterFungsi) $query->whereHas('kodeSubFungsi.kodeFungsi',fn($q)=>$q->where('id',$this->filterFungsi));
        if ($this->filterCabang) $query->where('kode_cabang_id',$this->filterCabang);

        $stats = [
            'melewati'  => Arsip::whereNotNull('akhir_retensi_inaktif')->whereDate('akhir_retensi_inaktif','<',now())->whereNotIn('status',['musnah','permanen'])->count(),
            'mendekati' => Arsip::whereNotNull('akhir_retensi_inaktif')->whereDate('akhir_retensi_inaktif','>=',now())->whereDate('akhir_retensi_inaktif','<=',now()->addMonths(6))->whereNotIn('status',['musnah','permanen'])->count(),
            'penilaian_aktif' => PenilaianRetensi::whereIn('status',['draft','proses'])->count(),
        ];

        return view('livewire.retensi.retensi-dashboard',[
            'arsipList'   => $query->orderBy('akhir_retensi_inaktif')->paginate(20),
            'stats'       => $stats,
            'fungsiList'  => \App\Models\KodeFungsi::where('is_aktif',true)->orderBy('kode')->get(),
            'cabangList'  => \App\Models\KodeCabang::where('is_aktif',true)->orderBy('kode')->get(),
        ])->layout('layouts.app');
    }

    public function togglePilih(int $id): void
    {
        if (in_array($id,$this->arsipDipilih)) {
            $this->arsipDipilih = array_values(array_filter($this->arsipDipilih,fn($x)=>$x!==$id));
        } else {
            $this->arsipDipilih[] = $id;
        }
    }

    public function buatPenilaian(): void
    {
        if (empty($this->arsipDipilih)) {
            session()->flash('error','Pilih minimal 1 arsip untuk dinilai.');
            return;
        }
        $this->validate(['deskripsiPenilaian'=>'nullable|string|max:500']);

        $no = 'PR-'.date('Y').'-'.str_pad(PenilaianRetensi::whereYear('created_at',date('Y'))->count()+1,4,'0',STR_PAD_LEFT);

        $penilaian = PenilaianRetensi::create([
            'no_penilaian'     => $no,
            'tanggal_penilaian'=> now()->toDateString(),
            'tahun_pemantauan' => (int)date('Y'),
            'deskripsi'        => $this->deskripsiPenilaian ?: null,
            'status'           => 'draft',
            'created_by'       => auth()->id(),
        ]);

        foreach ($this->arsipDipilih as $arsipId) {
            PenilaianRetensiDetail::create([
                'penilaian_retensi_id' => $penilaian->id,
                'arsip_id'             => $arsipId,
            ]);
        }

        AuditLog::catat('create','PenilaianRetensi',$penilaian->id,[],['no'=>$no,'jumlah'=>count($this->arsipDipilih)]);
        session()->flash('success',"Penilaian retensi {$no} berhasil dibuat dengan ".count($this->arsipDipilih)." arsip.");
        $this->showBuatPenilaian = false;
        $this->arsipDipilih      = [];
        $this->redirect(route('arsip.retensi.penilaian'));
    }
}
