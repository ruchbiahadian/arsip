@section('title','Kode Fungsi (DKA)')
@section('page-title','Kode Fungsi — Daftar Klasifikasi Arsip')
@section('page-subtitle','Master 13 kode fungsi utama sesuai SOP Klasifikasi dan Pengkodean Arsip')

<div class="space-y-4">

  {{-- Flash message via Livewire --}}
  @if(session()->has('success'))
  <div x-data="{ show: true }" x-show="show" x-init="setTimeout(()=>show=false,4000)"
       class="px-4 py-3 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm flex items-center gap-2">
    <svg class="w-4 h-4 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
    {{ session('success') }}
  </div>
  @endif
  @if(session()->has('error'))
  <div class="px-4 py-3 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm">{{ session('error') }}</div>
  @endif

  {{-- Header actions --}}
  <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
    <div class="flex gap-2 flex-1">
      <div class="relative flex-1 max-w-xs">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari kode atau nama..."
               class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500 focus:border-transparent">
      </div>
      <select wire:model.live="filterAktif" class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500">
        <option value="">Semua Status</option>
        <option value="1">Aktif</option>
        <option value="0">Non-Aktif</option>
      </select>
    </div>
    @can('parameter.create')
    <button wire:click="openCreate" class="btn-primary flex items-center gap-2 shrink-0">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah Kode Fungsi
    </button>
    @endcan
  </div>

  {{-- Table --}}
  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-gray-50 border-b">
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider w-20">Kode</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Fungsi</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Deskripsi</th>
            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider w-20">Sub-Fungsi</th>
            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider w-24">Status</th>
            <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider w-32">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($items as $item)
          <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-4 py-3">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-sm font-bold bg-navy-900 text-white" style="background:#1A3A5C">
                {{ $item->kode }}
              </span>
            </td>
            <td class="px-4 py-3 font-medium text-gray-900">{{ $item->nama }}</td>
            <td class="px-4 py-3 text-gray-500 text-xs hidden md:table-cell max-w-xs truncate">{{ $item->deskripsi ?? '—' }}</td>
            <td class="px-4 py-3 text-center">
              <span class="badge bg-blue-100 text-blue-700">{{ $item->sub_fungsi_count }}</span>
            </td>
            <td class="px-4 py-3 text-center">
              @can('parameter.edit')
              <button wire:click="toggleAktif({{ $item->id }})"
                class="badge cursor-pointer transition-colors {{ $item->is_aktif ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                {{ $item->is_aktif ? '✅ Aktif' : '⛔ Non-aktif' }}
              </button>
              @else
              <span class="badge {{ $item->is_aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                {{ $item->is_aktif ? 'Aktif' : 'Non-aktif' }}
              </span>
              @endcan
            </td>
            <td class="px-4 py-3 text-right space-x-1">
              @can('parameter.edit')
              <button wire:click="openEdit({{ $item->id }})" class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">Edit</button>
              @endcan
              @can('parameter.delete')
              <button wire:click="confirmDelete({{ $item->id }})" class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">Hapus</button>
              @endcan
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="px-4 py-10 text-center text-gray-400">
              <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
              <p class="font-medium">Tidak ada data</p>
              <p class="text-xs mt-1">{{ $search ? 'Tidak ada hasil untuk pencarian "'.$search.'"' : 'Belum ada kode fungsi yang ditambahkan.' }}</p>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($items->hasPages())
    <div class="px-4 py-3 border-t bg-gray-50">{{ $items->links() }}</div>
    @endif
  </div>

  {{-- MODAL: Form tambah/edit --}}
  <div x-data="{ open: @entangle('showForm') }" x-show="open" x-cloak
       class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">{{ $editId ? 'Edit Kode Fungsi' : 'Tambah Kode Fungsi Baru' }}</h3>
        <button wire:click="$set('showForm',false)" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg>
        </button>
      </div>
      <form wire:submit.prevent="save" class="px-6 py-4 space-y-4">
        <div>
          <label class="form-label">Kode Fungsi <span class="text-red-500">*</span></label>
          <input wire:model="kode" type="text" maxlength="5" placeholder="Contoh: PB"
                 class="form-input uppercase" style="text-transform:uppercase">
          @error('kode')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          <p class="mt-1 text-xs text-gray-400">Maksimal 5 huruf kapital, contoh: PB, AK, SD</p>
        </div>
        <div>
          <label class="form-label">Nama Fungsi <span class="text-red-500">*</span></label>
          <input wire:model="nama" type="text" maxlength="100" placeholder="Contoh: Pembiayaan" class="form-input">
          @error('nama')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">Deskripsi / Cakupan</label>
          <textarea wire:model="deskripsi" rows="3" placeholder="Jelaskan cakupan arsip dalam fungsi ini..."
                    class="form-input resize-none"></textarea>
        </div>
        <div class="flex items-center gap-2">
          <input wire:model="is_aktif" type="checkbox" id="is_aktif" class="rounded border-gray-300 text-teal-600">
          <label for="is_aktif" class="text-sm text-gray-700">Aktif</label>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" wire:click="$set('showForm',false)" class="btn-secondary">Batal</button>
          <button type="submit" class="btn-primary" wire:loading.attr="disabled">
            <span wire:loading.remove>{{ $editId ? 'Simpan Perubahan' : 'Tambah Kode Fungsi' }}</span>
            <span wire:loading>Menyimpan...</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL: Konfirmasi hapus --}}
  <div x-data="{ open: @entangle('showDeleteConfirm') }" x-show="open" x-cloak
       class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-6" x-transition>
      <div class="flex items-center gap-3 mb-4">
        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </div>
        <div>
          <h3 class="font-semibold text-gray-900">Hapus Kode Fungsi?</h3>
          <p class="text-sm text-gray-500 mt-0.5">Aksi ini tidak dapat dibatalkan.</p>
        </div>
      </div>
      <div class="flex justify-end gap-2">
        <button wire:click="$set('showDeleteConfirm',false)" class="btn-secondary">Batal</button>
        <button wire:click="delete" class="btn-danger">Ya, Hapus</button>
      </div>
    </div>
  </div>

</div>
