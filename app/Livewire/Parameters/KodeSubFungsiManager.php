<?php
namespace App\Livewire\Parameters;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\KodeSubFungsi;
use App\Models\KodeFungsi;
use App\Models\AuditLog;

class KodeSubFungsiManager extends Component
{
    use WithPagination;

    public string $search      = '';
    public string $filterKF    = '';
    public string $filterAktif = '';

    public ?int  $editId      = null;
    public int   $kode_fungsi_id = 0;
    public string $kode        = '';
    public string $nama        = '';
    public string $cakupan_arsip = '';
    public bool  $is_aktif    = true;
    public bool  $showForm    = false;
    public bool  $showDelete  = false;
    public ?int  $deleteId    = null;

    protected $rules = [
        'kode_fungsi_id' => 'required|exists:kode_fungsi,id',
        'kode'           => 'required|string|max:10|regex:/^[A-Z]{2}\.\d{2}$/',
        'nama'           => 'required|string|max:150',
        'cakupan_arsip'  => 'nullable|string|max:500',
        'is_aktif'       => 'boolean',
    ];
    protected $messages = [
        'kode.regex'         => 'Format kode: KF.NN (contoh: PB.01, AK.02).',
        'kode_fungsi_id.required' => 'Kode fungsi induk wajib dipilih.',
    ];

    public function updatingSearch()   { $this->resetPage(); }
    public function updatingFilterKF() { $this->resetPage(); }

    public function render()
    {
        $query = KodeSubFungsi::with('kodeFungsi');
        if ($this->search)    { $query->where(fn($q)=>$q->where('kode','like',"%{$this->search}%")->orWhere('nama','like',"%{$this->search}%")); }
        if ($this->filterKF)  { $query->where('kode_fungsi_id',$this->filterKF); }
        if ($this->filterAktif !== '') { $query->where('is_aktif',(bool)$this->filterAktif); }

        return view('livewire.parameters.kode-sub-fungsi-manager', [
            'items'       => $query->orderBy('kode')->paginate(20),
            'kodeFungsiList' => KodeFungsi::where('is_aktif',true)->orderBy('kode')->get(),
        ])->layout('layouts.app');
    }

    public function openCreate(): void
    {
        $this->reset(['editId','kode','nama','cakupan_arsip']);
        $this->kode_fungsi_id = 0;
        $this->is_aktif = true;
        $this->showForm = true;
        $this->resetValidation();
    }

    public function openEdit(int $id): void
    {
        $item = KodeSubFungsi::findOrFail($id);
        $this->editId        = $id;
        $this->kode_fungsi_id = $item->kode_fungsi_id;
        $this->kode          = $item->kode;
        $this->nama          = $item->nama;
        $this->cakupan_arsip = $item->cakupan_arsip ?? '';
        $this->is_aktif      = $item->is_aktif;
        $this->showForm      = true;
        $this->resetValidation();
    }

    public function save(): void
    {
        $rules = $this->rules;
        $uniqueRule = $this->editId
            ? 'unique:kode_sub_fungsi,kode,'.$this->editId
            : 'unique:kode_sub_fungsi,kode';
        $rules['kode'] .= '|'.$uniqueRule;

        $validated = $this->validate($rules);
        $validated['kode'] = strtoupper($validated['kode']);

        if ($this->editId) {
            $item = KodeSubFungsi::findOrFail($this->editId);
            $old  = $item->toArray();
            $item->update($validated);
            AuditLog::catat('update','KodeSubFungsi',$this->editId,$old,$item->fresh()->toArray());
            session()->flash('success','Sub-fungsi berhasil diperbarui.');
        } else {
            $validated['created_by'] = auth()->id();
            $item = KodeSubFungsi::create($validated);
            AuditLog::catat('create','KodeSubFungsi',$item->id,[],$item->toArray());
            session()->flash('success','Sub-fungsi berhasil ditambahkan.');
        }
        $this->showForm = false;
        $this->reset(['editId','kode','nama','cakupan_arsip']);
    }

    public function confirmDelete(int $id): void { $this->deleteId=$id; $this->showDelete=true; }

    public function delete(): void
    {
        $item = KodeSubFungsi::findOrFail($this->deleteId);
        if ($item->arsip()->count() > 0) {
            session()->flash('error','Tidak dapat dihapus: masih ada arsip yang menggunakan kode ini.');
            $this->showDelete = false; return;
        }
        AuditLog::catat('delete','KodeSubFungsi',$this->deleteId,$item->toArray(),[]);
        $item->delete();
        session()->flash('success','Sub-fungsi berhasil dihapus.');
        $this->showDelete = false; $this->deleteId = null;
    }

    public function toggleAktif(int $id): void
    {
        $item = KodeSubFungsi::findOrFail($id);
        $item->update(['is_aktif'=>!$item->is_aktif]);
        AuditLog::catat('toggle_aktif','KodeSubFungsi',$id,[],['is_aktif'=>$item->is_aktif]);
    }
}
