<?php
namespace App\Livewire\Users;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\AuditLog;

class RoleIndex extends Component
{
    public ?int  $editId     = null;
    public string $name      = '';
    public array $selectedPerms = [];
    public bool  $showForm   = false;
    public bool  $showDelete = false;
    public ?int  $deleteId   = null;

    protected $rules = ['name'=>'required|string|max:50','selectedPerms'=>'array'];

    public function render()
    {
        $roles = Role::withCount('users')->with('permissions')->orderBy('name')->get();
        $allPerms = Permission::orderBy('name')->get()->groupBy(fn($p) => explode('.',$p->name)[0]);
        return view('livewire.users.role-index', compact('roles','allPerms'))->layout('layouts.app');
    }

    public function openCreate(): void
    { $this->reset(['editId','name','selectedPerms']); $this->showForm=true; $this->resetValidation(); }

    public function openEdit(int $id): void
    {
        $role = Role::with('permissions')->findOrFail($id);
        $this->editId   = $id;
        $this->name     = $role->name;
        $this->selectedPerms = $role->permissions->pluck('name')->toArray();
        $this->showForm = true; $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate();
        if ($this->editId) {
            $role = Role::findOrFail($this->editId);
            $role->update(['name'=>$this->name]);
            $role->syncPermissions($this->selectedPerms);
            AuditLog::catat('update','Role',$this->editId);
            session()->flash('success','Role diperbarui.');
        } else {
            $role = Role::create(['name'=>$this->name,'guard_name'=>'web']);
            $role->syncPermissions($this->selectedPerms);
            AuditLog::catat('create','Role',$role->id);
            session()->flash('success','Role ditambahkan.');
        }
        $this->showForm=false;
    }

    public function confirmDelete(int $id): void { $this->deleteId=$id; $this->showDelete=true; }
    public function delete(): void
    {
        $role=Role::findOrFail($this->deleteId);
        if ($role->users()->count()>0) { session()->flash('error','Role masih digunakan oleh user — tidak dapat dihapus.'); $this->showDelete=false; return; }
        AuditLog::catat('delete','Role',$this->deleteId,['name'=>$role->name],[]);
        $role->delete();
        session()->flash('success','Role dihapus.'); $this->showDelete=false;
    }
}
