<?php
// ─────────────────────────────────────────────
// KodeCabangManager
// ─────────────────────────────────────────────
namespace App\Livewire\Parameters;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\KodeCabang;
use App\Models\AuditLog;

class KodeCabangManager extends Component
{
    use WithPagination;
    public string $search=''; public ?int $editId=null;
    public string $kode=''; public string $nama=''; public string $alamat=''; public string $telepon='';
    public bool $is_aktif=true; public bool $showForm=false; public bool $showDelete=false; public ?int $deleteId=null;

    protected $rules = ['kode'=>'required|string|max:5','nama'=>'required|string|max:100','alamat'=>'nullable|string|max:255','telepon'=>'nullable|string|max:20','is_aktif'=>'boolean'];

    public function updatingSearch() { $this->resetPage(); }

    public function render() {
        $q = KodeCabang::query();
        if ($this->search) $q->where(fn($q)=>$q->where('kode','like',"%{$this->search}%")->orWhere('nama','like',"%{$this->search}%"));
        return view('livewire.parameters.kode-cabang-manager',['items'=>$q->withCount('unitKerja')->orderBy('kode')->paginate(20)])->layout('layouts.app');
    }

    public function openCreate() { $this->reset(['editId','kode','nama','alamat','telepon']); $this->is_aktif=true; $this->showForm=true; $this->resetValidation(); }

    public function openEdit(int $id) {
        $item=$this->find($id); $this->editId=$id; $this->kode=$item->kode; $this->nama=$item->nama;
        $this->alamat=$item->alamat??''; $this->telepon=$item->telepon??''; $this->is_aktif=$item->is_aktif;
        $this->showForm=true; $this->resetValidation();
    }

    public function save() {
        $rules=$this->rules;
        $rules['kode'].='|'.($this->editId?'unique:kode_cabang,kode,'.$this->editId:'unique:kode_cabang,kode');
        $v=$this->validate($rules);
        if ($this->editId) { $i=$this->find($this->editId); $old=$i->toArray(); $i->update($v); AuditLog::catat('update','KodeCabang',$this->editId,$old,$i->fresh()->toArray()); session()->flash('success','Kode cabang diperbarui.'); }
        else { $v['created_by']=auth()->id(); $i=KodeCabang::create($v); AuditLog::catat('create','KodeCabang',$i->id,[],$i->toArray()); session()->flash('success','Kode cabang ditambahkan.'); }
        $this->showForm=false; $this->reset(['editId','kode','nama','alamat','telepon']);
    }

    public function confirmDelete(int $id) { $this->deleteId=$id; $this->showDelete=true; }
    public function delete() {
        $item=$this->find($this->deleteId);
        if ($item->unitKerja()->count()>0) { session()->flash('error','Tidak dapat dihapus: masih ada unit kerja yang terkait.'); $this->showDelete=false; return; }
        AuditLog::catat('delete','KodeCabang',$this->deleteId,$item->toArray(),[]);
        $item->delete(); session()->flash('success','Kode cabang dihapus.'); $this->showDelete=false; $this->deleteId=null;
    }
    public function toggleAktif(int $id) { $i=KodeCabang::findOrFail($id); $i->update(['is_aktif'=>!$i->is_aktif]); }
    private function find(int $id) { return KodeCabang::findOrFail($id); }
}
