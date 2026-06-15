<?php
namespace App\Livewire\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\UnitKerja;
use App\Models\AuditLog;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserIndex extends Component
{
    use WithPagination;

    public string $search      = '';
    public string $filterRole  = '';
    public string $filterAktif = '';

    public ?int  $editId    = null;
    public string $name     = '';
    public string $email    = '';
    public string $password = '';
    public string $password_confirmation = '';
    public int   $unit_kerja_id = 0;
    public string $selectedRole = '';
    public bool  $is_aktif  = true;

    public bool  $showForm   = false;
    public bool  $showDelete = false;
    public ?int  $deleteId   = null;
    public bool  $showReset  = false;
    public ?int  $resetId    = null;
    public string $newPassword = '';

    protected function rules(): array {
        return [
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email'.($this->editId?','.$this->editId:''),
            'password'      => $this->editId ? 'nullable|min:8|confirmed' : 'required|min:8|confirmed',
            'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
            'selectedRole'  => 'required|exists:roles,name',
            'is_aktif'      => 'boolean',
        ];
    }

    public function updatingSearch() { $this->resetPage(); }

    public function render()
    {
        $q = User::with(['roles','unitKerja']);
        if ($this->search)    $q->where(fn($q)=>$q->where('name','like',"%{$this->search}%")->orWhere('email','like',"%{$this->search}%"));
        if ($this->filterRole) $q->role($this->filterRole);
        if ($this->filterAktif !== '') $q->where('is_aktif',(bool)$this->filterAktif);

        return view('livewire.users.user-index', [
            'users'       => $q->orderBy('name')->paginate(15),
            'roles'       => Role::orderBy('name')->get(),
            'unitKerjas'  => UnitKerja::with('kodeCabang')->where('is_aktif',true)->orderBy('nama')->get(),
        ])->layout('layouts.app');
    }

    public function openCreate(): void
    {
        $this->reset(['editId','name','email','password','password_confirmation','selectedRole']);
        $this->unit_kerja_id = 0; $this->is_aktif = true;
        $this->showForm = true; $this->resetValidation();
    }

    public function openEdit(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editId       = $id;
        $this->name         = $user->name;
        $this->email        = $user->email;
        $this->unit_kerja_id = $user->unit_kerja_id ?? 0;
        $this->selectedRole = $user->roles->first()?->name ?? '';
        $this->is_aktif     = $user->is_aktif ?? true;
        $this->password     = ''; $this->password_confirmation = '';
        $this->showForm     = true; $this->resetValidation();
    }

    public function save(): void
    {
        $v = $this->validate();
        $data = [
            'name'         => $v['name'],
            'email'        => $v['email'],
            'unit_kerja_id'=> $v['unit_kerja_id'] ?: null,
            'is_aktif'     => $v['is_aktif'],
        ];
        if (!empty($v['password'])) $data['password'] = Hash::make($v['password']);

        if ($this->editId) {
            $user = User::findOrFail($this->editId);
            $user->update($data);
            $user->syncRoles([$v['selectedRole']]);
            AuditLog::catat('update','User',$this->editId);
            session()->flash('success','User berhasil diperbarui.');
        } else {
            $user = User::create($data);
            $user->assignRole($v['selectedRole']);
            AuditLog::catat('create','User',$user->id);
            session()->flash('success','User berhasil ditambahkan.');
        }
        $this->showForm = false;
        $this->reset(['editId','name','email','password','password_confirmation','selectedRole']);
    }

    public function openResetPassword(int $id): void
    { $this->resetId=$id; $this->newPassword=''; $this->showReset=true; }

    public function resetPassword(): void
    {
        $this->validate(['newPassword'=>'required|min:8']);
        $user = User::findOrFail($this->resetId);
        $user->update(['password'=>Hash::make($this->newPassword)]);
        AuditLog::catat('reset_password','User',$this->resetId);
        session()->flash('success','Password berhasil direset.');
        $this->showReset=false; $this->newPassword='';
    }

    public function toggleAktif(int $id): void
    {
        if ($id === auth()->id()) { session()->flash('error','Tidak dapat menonaktifkan akun sendiri.'); return; }
        $user = User::findOrFail($id);
        $user->update(['is_aktif'=>!$user->is_aktif]);
        AuditLog::catat('toggle_aktif','User',$id);
    }

    public function confirmDelete(int $id): void
    { if ($id===auth()->id()) { session()->flash('error','Tidak dapat menghapus akun sendiri.'); return; } $this->deleteId=$id; $this->showDelete=true; }

    public function delete(): void
    {
        $user = User::findOrFail($this->deleteId);
        AuditLog::catat('delete','User',$this->deleteId,['email'=>$user->email],[]);
        $user->delete();
        session()->flash('success','User berhasil dihapus.');
        $this->showDelete=false; $this->deleteId=null;
    }
}
