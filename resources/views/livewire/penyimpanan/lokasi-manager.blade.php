@section('title','Lokasi Penyimpanan')
@section('page-title','Manajemen Lokasi Penyimpanan')
@section('page-subtitle','M3 — Daftar lokasi fisik penyimpanan arsip di seluruh kantor')

<div class="space-y-4">
  @include('components.flash')

  {{-- Tipe legend --}}
  <div class="flex flex-wrap gap-2 text-xs">
    @foreach(['kabinet'=>['🗄️','Kabinet','bg-blue-50 text-blue-700'],'rak'=>['📚','Rak','bg-green-50 text-green-700'],'box'=>['📦','Box','bg-yellow-50 text-yellow-700'],'ruangan'=>['🏠','Ruangan','bg-purple-50 text-purple-700'],'digital'=>['💾','Digital','bg-teal-50 text-teal-700']] as $v=>[$ic,$lb,$cls])
    <span class="badge {{ $cls }}">{{ $ic }} {{ $lb }}</span>
    @endforeach
  </div>

  <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
    <div class="flex gap-2 flex-1 flex-wrap">
      <div class="relative max-w-xs flex-1">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input wire:model.live.debounce.300ms="search" placeholder="Cari kode atau nama lokasi..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
      </div>
      <select wire:model.live="filterCabang" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
        <option value="">Semua Cabang</option>
        @foreach($cabangList as $c)<option value="{{ $c->id }}">{{ $c->kode }} — {{ $c->nama }}</option>@endforeach
      </select>
      <select wire:model.live="filterTipe" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
        <option value="">Semua Tipe</option>
        @foreach(['kabinet'=>'Kabinet','rak'=>'Rak','box'=>'Box','ruangan'=>'Ruangan','digital'=>'Digital'] as $v=>$l)
        <option value="{{ $v }}">{{ $l }}</option>
        @endforeach
      </select>
    </div>
    @can('penyimpanan.create')
    <button wire:click="openCreate" class="btn-primary flex items-center gap-2 shrink-0">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah Lokasi
    </button>
    @endcan
  </div>

  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="bg-gray-50 border-b">
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kode Lokasi</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Tipe</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Kantor</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Kapasitas</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Isi Saat Ini</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Status</th>
          <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Aksi</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($items as $item)
          @php
          $tipeIcon = match($item->tipe) { 'kabinet'=>'🗄️','rak'=>'📚','box'=>'📦','ruangan'=>'🏠','digital'=>'💾',default=>'📁' };
          $tipeCls  = match($item->tipe) { 'kabinet'=>'bg-blue-50 text-blue-700','rak'=>'bg-green-50 text-green-700','box'=>'bg-yellow-50 text-yellow-700','ruangan'=>'bg-purple-50 text-purple-700','digital'=>'bg-teal-50 text-teal-700',default=>'bg-gray-100' };
          $persenIsi = $item->kapasitas ? min(100, round($item->jumlah_arsip/$item->kapasitas*100)) : null;
          @endphp
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-mono font-bold text-teal-800">{{ $item->kode_lokasi }}</td>
            <td class="px-4 py-3 font-medium text-gray-900">{{ $item->nama }}</td>
            <td class="px-4 py-3 text-center"><span class="badge {{ $tipeCls }}">{{ $tipeIcon }} {{ ucfirst($item->tipe) }}</span></td>
            <td class="px-4 py-3 text-xs text-gray-500 hidden md:table-cell">{{ $item->kodeCabang?->kode }} — {{ $item->kodeCabang?->nama }}</td>
            <td class="px-4 py-3 text-center text-gray-600">{{ $item->kapasitas ? $item->kapasitas.' arsip' : '—' }}</td>
            <td class="px-4 py-3 text-center">
              <div class="flex flex-col items-center gap-1">
                <span class="font-bold {{ $persenIsi >= 90 ? 'text-red-600' : ($persenIsi >= 70 ? 'text-orange-500' : 'text-gray-700') }}">{{ $item->jumlah_arsip }}</span>
                @if($persenIsi !== null)
                <div class="w-16 h-1.5 bg-gray-200 rounded-full overflow-hidden"><div class="h-full rounded-full {{ $persenIsi >= 90 ? 'bg-red-500' : ($persenIsi >= 70 ? 'bg-orange-400' : 'bg-teal-500') }}" style="width:{{ $persenIsi }}%"></div></div>
                @endif
              </div>
            </td>
            <td class="px-4 py-3 text-center">
              @can('penyimpanan.edit')
              <button wire:click="toggleAktif({{ $item->id }})" class="badge cursor-pointer {{ $item->is_aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $item->is_aktif ? '✅ Aktif' : '⛔' }}</button>
              @endcan
            </td>
            <td class="px-4 py-3 text-right space-x-1">
              @can('penyimpanan.edit')<button wire:click="openEdit({{ $item->id }})" class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">Edit</button>@endcan
              @can('penyimpanan.edit')<button wire:click="confirmDelete({{ $item->id }})" class="text-red-400 hover:text-red-600 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">Hapus</button>@endcan
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="px-4 py-10 text-center text-gray-400"><p class="font-medium">Belum ada lokasi penyimpanan</p><p class="text-xs mt-1">Tambahkan lokasi fisik (kabinet, rak, box) terlebih dahulu</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($items->hasPages())<div class="px-4 py-3 border-t bg-gray-50">{{ $items->links() }}</div>@endif
  </div>

  {{-- Modal: Tambah/Edit --}}
  <div x-data="{ open: @entangle('showForm') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-lg" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">{{ $editId ? 'Edit Lokasi' : 'Tambah Lokasi Penyimpanan' }}</h3>
        <button wire:click="$set('showForm',false)" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button>
      </div>
      <form wire:submit.prevent="save" class="px-6 py-4 space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label">Kantor/Cabang <span class="text-red-500">*</span></label>
            <select wire:model="kode_cabang_id" class="form-input">
              <option value="0">-- Pilih --</option>
              @foreach($cabangList as $c)<option value="{{ $c->id }}">{{ $c->kode }} — {{ $c->nama }}</option>@endforeach
            </select>
            @error('kode_cabang_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="form-label">Tipe Lokasi <span class="text-red-500">*</span></label>
            <select wire:model="tipe" class="form-input">
              @foreach(['kabinet'=>'🗄️ Kabinet','rak'=>'📚 Rak','box'=>'📦 Box','ruangan'=>'🏠 Ruangan','digital'=>'💾 Digital'] as $v=>$l)
              <option value="{{ $v }}">{{ $l }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label">Kode Lokasi <span class="text-red-500">*</span></label>
            <input wire:model="kode_lokasi" type="text" class="form-input uppercase" placeholder="Contoh: KAB-01, RAK-A1">
            @error('kode_lokasi')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="form-label">Kapasitas (arsip)</label>
            <input wire:model="kapasitas" type="number" min="1" class="form-input" placeholder="Opsional">
          </div>
        </div>
        <div>
          <label class="form-label">Nama Lokasi <span class="text-red-500">*</span></label>
          <input wire:model="nama" type="text" class="form-input" placeholder="Contoh: Kabinet Pembiayaan A">
          @error('nama')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center gap-2"><input wire:model="is_aktif" type="checkbox" id="lok_aktif" class="rounded border-gray-300 text-teal-600"><label for="lok_aktif" class="text-sm text-gray-700">Aktif</label></div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" wire:click="$set('showForm',false)" class="btn-secondary">Batal</button>
          <button type="submit" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Simpan</span><span wire:loading>Menyimpan...</span></button>
        </div>
      </form>
    </div>
  </div>
  @include('components.delete-confirm')
</div>
