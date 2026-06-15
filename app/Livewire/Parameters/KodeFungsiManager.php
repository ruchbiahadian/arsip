<?php
namespace App\Livewire\Parameters;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\KodeFungsi;
use App\Models\AuditLog;

class KodeFungsiManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterAktif = '';

    // Form fields
    public ?int $editId = null;
    public string $kode = '';
    public string $nama = '';
    public string $deskripsi = '';
    public bool   $is_aktif = true;
    public bool   $showForm = false;
    public bool   $showDeleteConfirm = false;
    public ?int   $deleteId = null;

    protected $rules = [
        'kode'      => 'required|string|max:5|regex:/^[A-Z]+$/',
        'nama'      => 'required|string|max:100',
        'deskripsi' => 'nullable|string|max:500',
        'is_aktif'  => 'boolean',
    ];

    protected $messages = [
        'kode.required'  => 'Kode wajib diisi.',
        'kode.regex'     => 'Kode hanya boleh huruf kapital.',
        'kode.max'       => 'Kode maksimal 5 karakter.',
        'nama.required'  => 'Nama wajib diisi.',
    ];

    public function updatingSearch() { $this->resetPage(); }

    public function render()
    {
        $query = KodeFungsi::withTrashed(false)->withCount('subFungsi');
        if ($this->search) {
            $query->where(fn($q) =>
                $q->where('kode','like',"%{$this->search}%")
                  ->orWhere('nama','like',"%{$this->search}%")
            );
        }
        if ($this->filterAktif !== '') {
            $query->where('is_aktif', (bool)$this->filterAktif);
        }
        return view('livewire.parameters.kode-fungsi-manager', [
            'items' => $query->orderBy('kode')->paginate(15),
        ])->layout('layouts.app');
    }

    public function openCreate(): void
    {
        $this->reset(['editId','kode','nama','deskripsi']);
        $this->is_aktif = true;
        $this->showForm = true;
        $this->resetValidation();
    }

    public function openEdit(int $id): void
    {
        $item = KodeFungsi::findOrFail($id);
        $this->editId    = $id;
        $this->kode      = $item->kode;
        $this->nama      = $item->nama;
        $this->deskripsi = $item->deskripsi ?? '';
        $this->is_aktif  = $item->is_aktif;
        $this->showForm  = true;
        $this->resetValidation();
    }

    public function save(): void
    {
        $rules = $this->rules;
        if ($this->editId) {
            $rules['kode'] .= '|unique:kode_fungsi,kode,'.$this->editId;
        } else {
            $rules['kode'] .= '|unique:kode_fungsi,kode';
        }
        $validated = $this->validate($rules);
        $validated['kode'] = strtoupper($validated['kode']);

        if ($this->editId) {
            $item = KodeFungsi::findOrFail($this->editId);
            $old  = $item->toArray();
            $item->update($validated);
            AuditLog::catat('update','KodeFungsi',$this->editId, $old, $item->fresh()->toArray());
            session()->flash('success','Kode fungsi berhasil diperbarui.');
        } else {
            $validated['created_by'] = auth()->id();
            $item = KodeFungsi::create($validated);
            AuditLog::catat('create','KodeFungsi',$item->id, [], $item->toArray());
            session()->flash('success','Kode fungsi berhasil ditambahkan.');
        }

        $this->showForm = false;
        $this->reset(['editId','kode','nama','deskripsi']);
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete(): void
    {
        $item = KodeFungsi::findOrFail($this->deleteId);
        if ($item->subFungsi()->count() > 0) {
            session()->flash('error','Tidak dapat menghapus: kode fungsi ini masih memiliki sub-fungsi.');
            $this->showDeleteConfirm = false;
            return;
        }
        AuditLog::catat('delete','KodeFungsi',$this->deleteId, $item->toArray(), []);
        $item->delete();
        session()->flash('success','Kode fungsi berhasil dihapus.');
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function toggleAktif(int $id): void
    {
        $item = KodeFungsi::findOrFail($id);
        $item->update(['is_aktif' => !$item->is_aktif]);
        AuditLog::catat('toggle_aktif','KodeFungsi',$id, ['is_aktif'=>!$item->is_aktif], ['is_aktif'=>$item->is_aktif]);
    }
}
