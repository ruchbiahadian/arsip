@section('title','Kode Cabang')
@section('page-title','Kode Cabang')
@section('page-subtitle','Daftar 14 kantor kas/cabang aktif dan kantor pusat BPRS HIK Parahyangan')
<div class="space-y-4">
  @include('components.flash')
  <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
    <div class="relative max-w-xs flex-1">
      <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input wire:model.live.debounce.300ms="search" placeholder="Cari kode atau nama..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500 focus:border-transparent">
    </div>
    @can('parameter.create')<button wire:click="openCreate" class="btn-primary flex items-center gap-2 shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Tambah Cabang</button>@endcan
  </div>
  <div class="card overflow-hidden">
    <table class="w-full text-sm">
      <thead><tr class="bg-gray-50 border-b">
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-20">Kode KC</th>
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Kantor</th>
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Alamat</th>
        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Unit Kerja</th>
        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Status</th>
        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Aksi</th>
      </tr></thead>
      <tbody class="divide-y">
        @forelse($items as $item)
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-3"><span class="font-mono font-bold text-lg text-navy-900" style="color:#1A3A5C">{{ $item->kode }}</span></td>
          <td class="px-4 py-3 font-medium text-gray-900">{{ $item->nama }}</td>
          <td class="px-4 py-3 text-gray-500 text-xs hidden md:table-cell">{{ $item->alamat ?? '—' }}</td>
          <td class="px-4 py-3 text-center"><span class="badge bg-blue-100 text-blue-700">{{ $item->unit_kerja_count }}</span></td>
          <td class="px-4 py-3 text-center">
            @can('parameter.edit')<button wire:click="toggleAktif({{ $item->id }})" class="badge cursor-pointer {{ $item->is_aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $item->is_aktif ? '✅ Aktif' : '⛔' }}</button>@endcan
          </td>
          <td class="px-4 py-3 text-right space-x-1">
            @can('parameter.edit')<button wire:click="openEdit({{ $item->id }})" class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">Edit</button>@endcan
            @can('parameter.delete')<button wire:click="confirmDelete({{ $item->id }})" class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">Hapus</button>@endcan
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400"><p>Tidak ada data</p></td></tr>
        @endforelse
      </tbody>
    </table>
    @if($items->hasPages())<div class="px-4 py-3 border-t bg-gray-50">{{ $items->links() }}</div>@endif
  </div>
  {{-- Form --}}
  <div x-data="{ open: @entangle('showForm') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between"><h3 class="font-semibold text-gray-900">{{ $editId ? 'Edit Kode Cabang' : 'Tambah Kode Cabang' }}</h3><button wire:click="$set('showForm',false)" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button></div>
      <form wire:submit.prevent="save" class="px-6 py-4 space-y-4">
        <div><label class="form-label">Kode KC <span class="text-red-500">*</span></label><input wire:model="kode" type="text" maxlength="5" class="form-input" placeholder="00">@error('kode')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
        <div><label class="form-label">Nama Kantor <span class="text-red-500">*</span></label><input wire:model="nama" type="text" class="form-input">@error('nama')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
        <div><label class="form-label">Alamat</label><textarea wire:model="alamat" rows="2" class="form-input resize-none"></textarea></div>
        <div><label class="form-label">Telepon</label><input wire:model="telepon" type="text" class="form-input" placeholder="022-xxxx"></div>
        <div class="flex items-center gap-2"><input wire:model="is_aktif" type="checkbox" id="cb_aktif" class="rounded border-gray-300 text-teal-600"><label for="cb_aktif" class="text-sm text-gray-700">Aktif</label></div>
        <div class="flex justify-end gap-2 pt-2"><button type="button" wire:click="$set('showForm',false)" class="btn-secondary">Batal</button><button type="submit" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Simpan</span><span wire:loading>Menyimpan...</span></button></div>
      </form>
    </div>
  </div>
  @include('components.delete-confirm')
</div>
