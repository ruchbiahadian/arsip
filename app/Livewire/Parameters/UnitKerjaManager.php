<?php
namespace App\Livewire\Parameters;
use Livewire\Component; use Livewire\WithPagination;
use App\Models\UnitKerja; use App\Models\KodeCabang; use App\Models\AuditLog;

class UnitKerjaManager extends Component {
    use WithPagination;
    public string $search=''; public string $filterCabang='';
    public ?int $editId=null; public int $kode_cabang_id=0; public string $kode=''; public string $nama='';
    public bool $is_aktif=true; public bool $showForm=false; public bool $showDelete=false; public ?int $deleteId=null;
    protected $rules=['kode_cabang_id'=>'required|exists:kode_cabang,id','kode'=>'required|string|max:20','nama'=>'required|string|max:100','is_aktif'=>'boolean'];
    public function updatingSearch() { $this->resetPage(); }
    public function render() {
        $q=UnitKerja::with('kodeCabang');
        if ($this->search) $q->where(fn($q)=>$q->where('kode','like',"%{$this->search}%")->orWhere('nama','like',"%{$this->search}%"));
        if ($this->filterCabang) $q->where('kode_cabang_id',$this->filterCabang);
        return view('livewire.parameters.unit-kerja-manager',['items'=>$q->orderBy('kode')->paginate(20),'cabangList'=>KodeCabang::where('is_aktif',true)->orderBy('kode')->get()])->layout('layouts.app');
    }
    public function openCreate() { $this->reset(['editId','kode','nama']); $this->kode_cabang_id=0; $this->is_aktif=true; $this->showForm=true; $this->resetValidation(); }
    public function openEdit(int $id) { $i=UnitKerja::findOrFail($id); $this->editId=$id; $this->kode_cabang_id=$i->kode_cabang_id; $this->kode=$i->kode; $this->nama=$i->nama; $this->is_aktif=$i->is_aktif; $this->showForm=true; $this->resetValidation(); }
    public function save() {
        $rules=$this->rules; $rules['kode'].='|'.($this->editId?'unique:unit_kerja,kode,'.$this->editId:'unique:unit_kerja,kode');
        $v=$this->validate($rules);
        if ($this->editId) { $i=UnitKerja::findOrFail($this->editId); $i->update($v); AuditLog::catat('update','UnitKerja',$this->editId); session()->flash('success','Unit kerja diperbarui.'); }
        else { $v['created_by']=auth()->id(); $i=UnitKerja::create($v); AuditLog::catat('create','UnitKerja',$i->id); session()->flash('success','Unit kerja ditambahkan.'); }
        $this->showForm=false;
    }
    public function confirmDelete(int $id) { $this->deleteId=$id; $this->showDelete=true; }
    public function delete() { $i=UnitKerja::findOrFail($this->deleteId); AuditLog::catat('delete','UnitKerja',$this->deleteId); $i->delete(); session()->flash('success','Unit kerja dihapus.'); $this->showDelete=false; }
    public function toggleAktif(int $id) { $i=UnitKerja::findOrFail($id); $i->update(['is_aktif'=>!$i->is_aktif]); }
}
