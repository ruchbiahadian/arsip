<?php
namespace App\Livewire\Parameters;
use Livewire\Component;
use App\Models\TingkatKerahasiaan; use App\Models\AuditLog;

class TingkatKerahasiaanManager extends Component {
    public ?int $editId=null; public string $kode=''; public string $nama=''; public string $deskripsi=''; public int $urutan=1; public bool $is_aktif=true;
    public bool $showForm=false; public bool $showDelete=false; public ?int $deleteId=null;
    protected $rules=['kode'=>'required|string|max:5','nama'=>'required|string|max:50','deskripsi'=>'nullable|string|max:255','urutan'=>'required|integer|min:1','is_aktif'=>'boolean'];

    public function render() {
        return view('livewire.parameters.tingkat-kerahasiaan-manager',['items'=>TingkatKerahasiaan::orderBy('urutan')->get()])->layout('layouts.app');
    }
    public function openCreate() { $this->reset(['editId','kode','nama','deskripsi']); $this->urutan=TingkatKerahasiaan::max('urutan')+1; $this->is_aktif=true; $this->showForm=true; $this->resetValidation(); }
    public function openEdit(int $id) { $i=TingkatKerahasiaan::findOrFail($id); $this->editId=$id; $this->kode=$i->kode; $this->nama=$i->nama; $this->deskripsi=$i->deskripsi??''; $this->urutan=$i->urutan; $this->is_aktif=$i->is_aktif; $this->showForm=true; $this->resetValidation(); }
    public function save() {
        $rules=$this->rules; $rules['kode'].='|'.($this->editId?'unique:tingkat_kerahasiaan,kode,'.$this->editId:'unique:tingkat_kerahasiaan,kode');
        $v=$this->validate($rules); $v['kode']=strtoupper($v['kode']);
        if ($this->editId) { $i=TingkatKerahasiaan::findOrFail($this->editId); $i->update($v); AuditLog::catat('update','TingkatKerahasiaan',$this->editId); session()->flash('success','Data diperbarui.'); }
        else { $i=TingkatKerahasiaan::create($v); AuditLog::catat('create','TingkatKerahasiaan',$i->id); session()->flash('success','Data ditambahkan.'); }
        $this->showForm=false;
    }
    public function confirmDelete(int $id) { $this->deleteId=$id; $this->showDelete=true; }
    public function delete() { $i=TingkatKerahasiaan::findOrFail($this->deleteId); if ($i->arsip()->count()>0) { session()->flash('error','Tidak dapat dihapus: masih digunakan arsip.'); $this->showDelete=false; return; } $i->delete(); session()->flash('success','Data dihapus.'); $this->showDelete=false; }
}
