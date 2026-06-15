<?php
namespace App\Livewire\Parameters;
use Livewire\Component; use Livewire\WithPagination;
use App\Models\JraMaster; use App\Models\KodeSubFungsi; use App\Models\AuditLog;

class JraManager extends Component {
    use WithPagination;
    public string $search=''; public string $filterNasib='';
    public ?int $editId=null; public int $kode_sub_fungsi_id=0;
    public int $retensi_aktif=2; public int $retensi_inaktif=3;
    public string $nasib_akhir='M'; public string $keterangan=''; public string $dasar_hukum='';
    public bool $is_aktif=true; public bool $showForm=false; public bool $showDelete=false; public ?int $deleteId=null;

    protected $rules=[
        'kode_sub_fungsi_id'=>'required|exists:kode_sub_fungsi,id',
        'retensi_aktif'=>'required|integer|min:0|max:99',
        'retensi_inaktif'=>'required|integer|min:0|max:99',
        'nasib_akhir'=>'required|in:M,P,DK',
        'keterangan'=>'nullable|string|max:500',
        'dasar_hukum'=>'nullable|string|max:255',
        'is_aktif'=>'boolean',
    ];

    public function updatingSearch() { $this->resetPage(); }

    public function render() {
        $q=JraMaster::with(['kodeSubFungsi.kodeFungsi']);
        if ($this->search) $q->whereHas('kodeSubFungsi',fn($q)=>$q->where('nama','like',"%{$this->search}%")->orWhere('kode','like',"%{$this->search}%"));
        if ($this->filterNasib) $q->where('nasib_akhir',$this->filterNasib);
        return view('livewire.parameters.jra-manager',[
            'items'=>$q->orderBy('id')->paginate(20),
            'subFungsiList'=>KodeSubFungsi::with('kodeFungsi')->where('is_aktif',true)->orderBy('kode')->get(),
        ])->layout('layouts.app');
    }

    public function openCreate() { $this->reset(['editId','keterangan','dasar_hukum']); $this->kode_sub_fungsi_id=0; $this->retensi_aktif=2; $this->retensi_inaktif=3; $this->nasib_akhir='M'; $this->is_aktif=true; $this->showForm=true; $this->resetValidation(); }

    public function openEdit(int $id) {
        $i=JraMaster::findOrFail($id);
        $this->editId=$id; $this->kode_sub_fungsi_id=$i->kode_sub_fungsi_id;
        $this->retensi_aktif=$i->retensi_aktif; $this->retensi_inaktif=$i->retensi_inaktif;
        $this->nasib_akhir=$i->nasib_akhir; $this->keterangan=$i->keterangan??''; $this->dasar_hukum=$i->dasar_hukum??'';
        $this->is_aktif=$i->is_aktif; $this->showForm=true; $this->resetValidation();
    }

    public function save() {
        $v=$this->validate($this->rules);
        if ($this->editId) { $i=JraMaster::findOrFail($this->editId); $old=$i->toArray(); $i->update($v); AuditLog::catat('update','JraMaster',$this->editId,$old,$i->fresh()->toArray()); session()->flash('success','JRA diperbarui.'); }
        else { $v['created_by']=auth()->id(); $i=JraMaster::create($v); AuditLog::catat('create','JraMaster',$i->id); session()->flash('success','JRA ditambahkan.'); }
        $this->showForm=false;
    }

    public function confirmDelete(int $id) { $this->deleteId=$id; $this->showDelete=true; }
    public function delete() { $i=JraMaster::findOrFail($this->deleteId); AuditLog::catat('delete','JraMaster',$this->deleteId,$i->toArray(),[]); $i->delete(); session()->flash('success','JRA dihapus.'); $this->showDelete=false; }
    public function toggleAktif(int $id) { $i=JraMaster::findOrFail($id); $i->update(['is_aktif'=>!$i->is_aktif]); }
}
