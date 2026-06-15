@section('title','Role & Permission')
@section('page-title','Role dan Permission')
@section('page-subtitle','Kelola hak akses per role sesuai struktur BPRS HIK Parahyangan')

<div class="space-y-4">
  @include('components.flash')

  <div class="flex justify-between items-center">
    <p class="text-sm text-gray-600">{{ $roles->count() }} role terdaftar</p>
    @can('user.create')
    <button wire:click="openCreate" class="btn-primary flex items-center gap-2">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah Role
    </button>
    @endcan
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    @foreach($roles as $role)
    <div class="card p-4">
      <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2">
          <span class="font-bold text-base text-gray-900">{{ $role->name }}</span>
          <span class="badge bg-blue-100 text-blue-700">{{ $role->users_count }} user</span>
        </div>
        <div class="flex gap-1">
          @can('user.edit')<button wire:click="openEdit({{ $role->id }})" class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">Edit Permission</button>@endcan
          @can('user.delete')
          @if($role->users_count === 0)
          <button wire:click="confirmDelete({{ $role->id }})" class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">Hapus</button>
          @endif
          @endcan
        </div>
      </div>
      <div class="flex flex-wrap gap-1">
        @foreach($role->permissions->sortBy('name') as $perm)
        @php $mod=explode('.',$perm->name)[0]; $act=explode('.',$perm->name)[1]??'';
        $cls=match($act){ 'view'=>'bg-gray-100 text-gray-600','create'=>'bg-green-100 text-green-700','edit'=>'bg-blue-100 text-blue-700','delete'=>'bg-red-100 text-red-600','approve'=>'bg-purple-100 text-purple-700',default=>'bg-orange-100 text-orange-700' }; @endphp
        <span class="badge {{ $cls }} text-xs">{{ $perm->name }}</span>
        @endforeach
      </div>
    </div>
    @endforeach
  </div>

  {{-- Form Modal --}}
  <div x-data="{ open: @entangle('showForm') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-screen overflow-y-auto" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between sticky top-0 bg-white">
        <h3 class="font-semibold text-gray-900">{{ $editId ? 'Edit Role & Permission' : 'Tambah Role Baru' }}</h3>
        <button wire:click="$set('showForm',false)" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button>
      </div>
      <form wire:submit.prevent="save" class="px-6 py-4 space-y-4">
        <div>
          <label class="form-label">Nama Role <span class="text-red-500">*</span></label>
          <input wire:model="name" type="text" class="form-input" placeholder="Contoh: kabag_sispro">
          @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">Permission</label>
          <div class="border rounded-lg overflow-hidden">
            @foreach($allPerms as $module => $perms)
            <div class="border-b last:border-b-0">
              <div class="px-4 py-2 bg-gray-50 flex items-center gap-3">
                <span class="font-semibold text-sm text-gray-700 capitalize w-28">{{ $module }}</span>
                <div class="flex flex-wrap gap-2">
                  @foreach($perms as $perm)
                  <label class="flex items-center gap-1.5 cursor-pointer">
                    <input type="checkbox" wire:model="selectedPerms" value="{{ $perm->name }}" class="rounded border-gray-300 text-teal-600 text-xs">
                    <span class="text-xs text-gray-600">{{ explode('.',$perm->name)[1] ?? $perm->name }}</span>
                  </label>
                  @endforeach
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" wire:click="$set('showForm',false)" class="btn-secondary">Batal</button>
          <button type="submit" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Simpan</span><span wire:loading>Menyimpan...</span></button>
        </div>
      </form>
    </div>
  </div>
  @include('components.delete-confirm')
</div>
