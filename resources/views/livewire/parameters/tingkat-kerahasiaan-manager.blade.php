@section('title','Tingkat Kerahasiaan')
@section('page-title','Tingkat Kerahasiaan Arsip')
@section('page-subtitle','Klasifikasi kerahasiaan dokumen sesuai kebijakan informasi BPRS')

<div class="space-y-4">
  @include('components.flash')
  <div class="flex justify-between items-center">
    <p class="text-sm text-gray-600">{{ $items->count() }} tingkat kerahasiaan terdaftar</p>
    @can('parameter.create')
    <button wire:click="openCreate" class="btn-primary flex items-center gap-2">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah
    </button>
    @endcan
  </div>
  <div class="card overflow-hidden">
    <table class="w-full text-sm">
      <thead><tr class="bg-gray-50 border-b">
        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-16">Urutan</th>
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-20">Kode</th>
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama</th>
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Deskripsi</th>
        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Status</th>
        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Aksi</th>
      </tr></thead>
      <tbody class="divide-y">
        @forelse($items as $item)
        @php
        $cls = match($item->kode) { 'B'=>'bg-gray-100 text-gray-600','T'=>'bg-blue-100 text-blue-700','R'=>'bg-orange-100 text-orange-700','SR'=>'bg-red-100 text-red-700',default=>'bg-gray-100 text-gray-600' };
        @endphp
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-3 text-center font-bold text-gray-400">{{ $item->urutan }}</td>
          <td class="px-4 py-3"><span class="badge {{ $cls }} font-bold">{{ $item->kode }}</span></td>
          <td class="px-4 py-3 font-medium text-gray-900">{{ $item->nama }}</td>
          <td class="px-4 py-3 text-gray-500 text-xs hidden md:table-cell">{{ $item->deskripsi ?? '—' }}</td>
          <td class="px-4 py-3 text-center"><span class="badge {{ $item->is_aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">{{ $item->is_aktif ? 'Aktif' : 'Non-aktif' }}</span></td>
          <td class="px-4 py-3 text-right space-x-1">
            @can('parameter.edit')<button wire:click="openEdit({{ $item->id }})" class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">Edit</button>@endcan
            @can('parameter.delete')<button wire:click="confirmDelete({{ $item->id }})" class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">Hapus</button>@endcan
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Tidak ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{-- Form Modal --}}
  <div x-data="{ open: @entangle('showForm') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between"><h3 class="font-semibold text-gray-900">{{ $editId ? 'Edit' : 'Tambah' }} Tingkat Kerahasiaan</h3><button wire:click="$set('showForm',false)" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button></div>
      <form wire:submit.prevent="save" class="px-6 py-4 space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div><label class="form-label">Kode <span class="text-red-500">*</span></label><input wire:model="kode" type="text" maxlength="5" class="form-input uppercase">@error('kode')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
          <div><label class="form-label">Urutan <span class="text-red-500">*</span></label><input wire:model="urutan" type="number" min="1" class="form-input">@error('urutan')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
        </div>
        <div><label class="form-label">Nama <span class="text-red-500">*</span></label><input wire:model="nama" type="text" class="form-input">@error('nama')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
        <div><label class="form-label">Deskripsi</label><textarea wire:model="deskripsi" rows="2" class="form-input resize-none"></textarea></div>
        <div class="flex items-center gap-2"><input wire:model="is_aktif" type="checkbox" id="tk_aktif" class="rounded border-gray-300 text-teal-600"><label for="tk_aktif" class="text-sm text-gray-700">Aktif</label></div>
        <div class="flex justify-end gap-2 pt-2"><button type="button" wire:click="$set('showForm',false)" class="btn-secondary">Batal</button><button type="submit" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Simpan</span><span wire:loading>Menyimpan...</span></button></div>
      </form>
    </div>
  </div>
  @include('components.delete-confirm')
</div>
