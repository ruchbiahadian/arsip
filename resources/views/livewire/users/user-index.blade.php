@section('title','User Management')
@section('page-title','User Management')
@section('page-subtitle','Kelola akun pengguna dan hak akses sistem')

<div class="space-y-4">
  @include('components.flash')

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
    <div class="flex gap-2 flex-wrap flex-1">
      <div class="relative max-w-xs flex-1">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama atau email..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500 focus:border-transparent">
      </div>
      <select wire:model.live="filterRole" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
        <option value="">Semua Role</option>
        @foreach($roles as $r)<option value="{{ $r->name }}">{{ $r->name }}</option>@endforeach
      </select>
      <select wire:model.live="filterAktif" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
        <option value="">Semua Status</option><option value="1">Aktif</option><option value="0">Non-aktif</option>
      </select>
    </div>
    @can('user.create')
    <button wire:click="openCreate" class="btn-primary flex items-center gap-2 shrink-0">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah User
    </button>
    @endcan
  </div>

  {{-- Table --}}
  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="bg-gray-50 border-b">
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Email</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Unit Kerja</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Role</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Status</th>
          <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-40">Aksi</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($users as $user)
          <tr class="hover:bg-gray-50 {{ $user->id === auth()->id() ? 'bg-blue-50/30' : '' }}">
            <td class="px-4 py-3">
              <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-navy-900 flex items-center justify-center shrink-0 text-white text-xs font-bold" style="background:#1A3A5C">
                  {{ strtoupper(substr($user->name,0,2)) }}
                </div>
                <div>
                  <p class="font-medium text-gray-900">{{ $user->name }}</p>
                  @if($user->id === auth()->id()) <p class="text-xs text-blue-500">(akun Anda)</p> @endif
                </div>
              </div>
            </td>
            <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
            <td class="px-4 py-3 text-gray-500 text-xs hidden md:table-cell">{{ $user->unitKerja?->nama ?? '—' }}</td>
            <td class="px-4 py-3 text-center">
              @foreach($user->roles as $role)
              @php
              $cls = match($role->name) {
                'direksi'      => 'bg-purple-100 text-purple-700',
                'kabag_sispro' => 'bg-navy-100 text-navy-700',
                'petugas_arsip'=> 'bg-teal-100 text-teal-700',
                'it_admin'     => 'bg-blue-100 text-blue-700',
                default        => 'bg-gray-100 text-gray-600'
              };
              @endphp
              <span class="badge {{ $cls }}">{{ $role->name }}</span>
              @endforeach
            </td>
            <td class="px-4 py-3 text-center">
              @can('user.edit')
              <button wire:click="toggleAktif({{ $user->id }})" class="badge cursor-pointer {{ ($user->is_aktif ?? true) ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                {{ ($user->is_aktif ?? true) ? '✅ Aktif' : '⛔ Non-aktif' }}
              </button>
              @else
              <span class="badge {{ ($user->is_aktif ?? true) ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                {{ ($user->is_aktif ?? true) ? 'Aktif' : 'Non-aktif' }}
              </span>
              @endcan
            </td>
            <td class="px-4 py-3 text-right space-x-1">
              @can('user.edit')
              <button wire:click="openEdit({{ $user->id }})" class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">Edit</button>
              @endcan
              @can('user.reset-password')
              <button wire:click="openResetPassword({{ $user->id }})" class="text-orange-600 hover:text-orange-800 text-xs font-medium px-2 py-1 rounded hover:bg-orange-50">Reset PW</button>
              @endcan
              @can('user.delete')
              @if($user->id !== auth()->id())
              <button wire:click="confirmDelete({{ $user->id }})" class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">Hapus</button>
              @endif
              @endcan
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400"><p class="font-medium">Tidak ada user ditemukan</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($users->hasPages())<div class="px-4 py-3 border-t bg-gray-50">{{ $users->links() }}</div>@endif
  </div>

  {{-- Modal: Tambah/Edit User --}}
  <div x-data="{ open: @entangle('showForm') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-lg max-h-screen overflow-y-auto" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between sticky top-0 bg-white">
        <h3 class="font-semibold text-gray-900">{{ $editId ? 'Edit User' : 'Tambah User Baru' }}</h3>
        <button wire:click="$set('showForm',false)" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button>
      </div>
      <form wire:submit.prevent="save" class="px-6 py-4 space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2">
            <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
            <input wire:model="name" type="text" class="form-input" placeholder="Nama lengkap">
            @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div class="col-span-2">
            <label class="form-label">Email <span class="text-red-500">*</span></label>
            <input wire:model="email" type="email" class="form-input" placeholder="email@hikp.co.id">
            @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="form-label">Password {{ $editId ? '(kosongkan jika tidak diubah)' : '' }} <span class="text-red-500">{{ $editId ? '' : '*' }}</span></label>
            <input wire:model="password" type="password" class="form-input" placeholder="Min. 8 karakter">
            @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="form-label">Konfirmasi Password</label>
            <input wire:model="password_confirmation" type="password" class="form-input" placeholder="Ulangi password">
          </div>
          <div class="col-span-2">
            <label class="form-label">Role <span class="text-red-500">*</span></label>
            <select wire:model="selectedRole" class="form-input">
              <option value="">-- Pilih Role --</option>
              @foreach($roles as $r)<option value="{{ $r->name }}">{{ $r->name }}</option>@endforeach
            </select>
            @error('selectedRole')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div class="col-span-2">
            <label class="form-label">Unit Kerja</label>
            <select wire:model="unit_kerja_id" class="form-input">
              <option value="0">-- Tidak ada (opsional) --</option>
              @foreach($unitKerjas as $uk)<option value="{{ $uk->id }}">{{ $uk->kodeCabang->kode ?? '?' }} — {{ $uk->nama }}</option>@endforeach
            </select>
          </div>
          <div class="col-span-2 flex items-center gap-2">
            <input wire:model="is_aktif" type="checkbox" id="u_aktif" class="rounded border-gray-300 text-teal-600">
            <label for="u_aktif" class="text-sm text-gray-700">Akun aktif</label>
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" wire:click="$set('showForm',false)" class="btn-secondary">Batal</button>
          <button type="submit" class="btn-primary" wire:loading.attr="disabled">
            <span wire:loading.remove>{{ $editId ? 'Simpan Perubahan' : 'Tambah User' }}</span>
            <span wire:loading>Menyimpan...</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- Modal: Reset Password --}}
  <div x-data="{ open: @entangle('showReset') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-sm" x-transition>
      <div class="px-6 py-4 border-b">
        <h3 class="font-semibold text-gray-900">Reset Password</h3>
        <p class="text-sm text-gray-500 mt-0.5">Masukkan password baru untuk user ini.</p>
      </div>
      <form wire:submit.prevent="resetPassword" class="px-6 py-4 space-y-4">
        <div>
          <label class="form-label">Password Baru <span class="text-red-500">*</span></label>
          <input wire:model="newPassword" type="password" class="form-input" placeholder="Min. 8 karakter">
          @error('newPassword')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" wire:click="$set('showReset',false)" class="btn-secondary">Batal</button>
          <button type="submit" class="btn-primary" wire:loading.attr="disabled">Reset Password</button>
        </div>
      </form>
    </div>
  </div>

  @include('components.delete-confirm')
</div>
