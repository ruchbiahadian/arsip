@section('title','Penyimpanan Arsip')
@section('page-title','Penyimpanan Arsip')
@section('page-subtitle','M3 — Penetapan dan pemantauan lokasi fisik penyimpanan arsip')

<div class="space-y-4">
  @include('components.flash')

  {{-- Stats --}}
  <div class="grid grid-cols-3 gap-4">
    <div class="card p-4 text-center">
      <p class="text-2xl font-bold text-gray-400">{{ $statsBelum }}</p>
      <p class="text-xs text-gray-500 mt-0.5">Belum Ditetapkan Lokasi</p>
      @if($statsBelum > 0)<p class="text-xs text-orange-500 mt-1">⚠ Perlu tindak lanjut</p>@endif
    </div>
    <div class="card p-4 text-center">
      <p class="text-2xl font-bold text-green-600">{{ $statsSudah }}</p>
      <p class="text-xs text-gray-500 mt-0.5">Sudah Ada Lokasi</p>
    </div>
    <div class="card p-4 text-center flex items-center justify-center">
      <a href="{{ route('arsip.penyimpanan.lokasi') }}" class="btn-secondary text-sm flex items-center gap-2">
        🗄️ Kelola Lokasi
      </a>
    </div>
  </div>

  {{-- Filter --}}
  <div class="flex flex-wrap gap-2 items-center">
    <div class="relative flex-1 min-w-48">
      <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input wire:model.live.debounce.400ms="search" placeholder="Cari kode arsip atau judul..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
    </div>
    <select wire:model.live="filterCabang" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
      <option value="">Semua Cabang</option>
      @foreach($cabangList as $c)<option value="{{ $c->id }}">{{ $c->kode }} — {{ $c->nama }}</option>@endforeach
    </select>
    <select wire:model.live="filterLokasi" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
      <option value="">Semua Lokasi</option>
      @foreach($lokasiList as $l)<option value="{{ $l->id }}">{{ $l->kode_lokasi }} — {{ $l->nama }}</option>@endforeach
    </select>
    <div class="flex rounded-lg border border-gray-300 overflow-hidden text-sm">
      @foreach(['semua'=>'Semua','belum_ditetapkan'=>'⚠ Belum','sudah_ditetapkan'=>'✅ Sudah'] as $v=>$l)
      <button wire:click="$set('filterStatus','{{ $v }}')" class="px-3 py-2 {{ $filterStatus===$v ? 'bg-teal-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">{{ $l }}</button>
      @endforeach
    </div>
  </div>

  {{-- Table --}}
  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="bg-gray-50 border-b">
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kode Arsip</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Judul</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Cabang</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Status Arsip</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Lokasi Saat Ini</th>
          <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-36">Aksi</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($arsipList as $arsip)
          @php
          $lokAktif = $arsip->lokasiAktif;
          $sCls = match($arsip->status) { 'aktif'=>'bg-green-100 text-green-700','inaktif'=>'bg-gray-100 text-gray-600','dipinjam'=>'bg-orange-100 text-orange-700',default=>'bg-gray-100 text-gray-500' };
          @endphp
          <tr class="hover:bg-gray-50 {{ !$lokAktif ? 'bg-orange-50/30' : '' }}">
            <td class="px-4 py-3 font-mono text-xs font-bold text-navy-900" style="color:#1A3A5C">{{ $arsip->kode_arsip }}</td>
            <td class="px-4 py-3 max-w-xs"><p class="truncate font-medium text-gray-900 text-sm">{{ $arsip->judul }}</p></td>
            <td class="px-4 py-3 text-xs text-gray-500 hidden md:table-cell">{{ $arsip->kodeCabang?->kode }}</td>
            <td class="px-4 py-3 text-center"><span class="badge {{ $sCls }} text-xs">{{ $arsip->status_label }}</span></td>
            <td class="px-4 py-3">
              @if($lokAktif)
              <div class="flex items-center gap-2">
                <div>
                  <p class="font-mono text-xs font-bold text-teal-700">{{ $lokAktif->lokasi?->kode_lokasi }}</p>
                  <p class="text-xs text-gray-400">{{ $lokAktif->lokasi?->nama }}@if($lokAktif->no_box) · Box: {{ $lokAktif->no_box }}@endif@if($lokAktif->no_rak) · Rak: {{ $lokAktif->no_rak }}@endif</p>
                </div>
              </div>
              @else
              <span class="badge bg-orange-100 text-orange-700 text-xs">⚠ Belum ditetapkan</span>
              @endif
            </td>
            <td class="px-4 py-3 text-right space-x-1">
              @can('penyimpanan.edit')
              @if(!$lokAktif)
              <button wire:click="openAssign({{ $arsip->id }})" class="btn-primary text-xs px-3 py-1.5">Tetapkan Lokasi</button>
              @else
              <button wire:click="openPindah({{ $lokAktif->id }})" class="text-blue-500 hover:text-blue-700 text-xs font-medium px-2 py-1 rounded hover:bg-blue-50">Pindahkan</button>
              <button wire:click="openAssign({{ $arsip->id }})" class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">Ubah</button>
              @endif
              @endcan
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400"><p class="font-medium">Tidak ada arsip ditemukan</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($arsipList->hasPages())<div class="px-4 py-3 border-t bg-gray-50 flex items-center justify-between"><p class="text-xs text-gray-500">{{ $arsipList->total() }} arsip</p>{{ $arsipList->links() }}</div>@endif
  </div>

  {{-- Modal: Assign Lokasi --}}
  <div x-data="{ open: @entangle('showAssign') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between">
        <div><h3 class="font-semibold text-gray-900">Tetapkan Lokasi Penyimpanan</h3><p class="text-xs text-teal-700 mt-0.5 font-mono">{{ $arsipKode }}</p></div>
        <button wire:click="$set('showAssign',false)" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button>
      </div>
      <form wire:submit.prevent="simpanLokasi" class="px-6 py-4 space-y-4">
        <div>
          <label class="form-label">Lokasi Penyimpanan <span class="text-red-500">*</span></label>
          <select wire:model="lokasi_id" class="form-input">
            <option value="0">-- Pilih Lokasi --</option>
            @foreach($lokasiList->where('is_aktif',true) as $l)
            <option value="{{ $l->id }}">{{ $l->kode_lokasi }} — {{ $l->nama }} ({{ ucfirst($l->tipe) }})</option>
            @endforeach
          </select>
          @error('lokasi_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="form-label">No. Box</label><input wire:model="no_box" type="text" class="form-input uppercase" placeholder="Contoh: BOX-001"></div>
          <div><label class="form-label">No. Rak</label><input wire:model="no_rak" type="text" class="form-input uppercase" placeholder="Contoh: A1"></div>
        </div>
        <div>
          <label class="form-label">Tanggal Masuk <span class="text-red-500">*</span></label>
          <input wire:model="tanggal_masuk" type="date" class="form-input">
          @error('tanggal_masuk')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" wire:click="$set('showAssign',false)" class="btn-secondary">Batal</button>
          <button type="submit" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Simpan Lokasi</span><span wire:loading>Menyimpan...</span></button>
        </div>
      </form>
    </div>
  </div>

  {{-- Modal: Pindah Lokasi --}}
  <div x-data="{ open: @entangle('showPindah') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between">
        <div><h3 class="font-semibold text-gray-900">Pindahkan ke Lokasi Baru</h3><p class="text-xs text-gray-500 mt-0.5">Lokasi lama akan otomatis ditutup</p></div>
        <button wire:click="$set('showPindah',false)" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button>
      </div>
      <form wire:submit.prevent="pindahLokasi" class="px-6 py-4 space-y-4">
        <div>
          <label class="form-label">Lokasi Baru <span class="text-red-500">*</span></label>
          <select wire:model="lokasi_baru_id" class="form-input">
            <option value="0">-- Pilih Lokasi Baru --</option>
            @foreach($lokasiList->where('is_aktif',true) as $l)
            <option value="{{ $l->id }}">{{ $l->kode_lokasi }} — {{ $l->nama }}</option>
            @endforeach
          </select>
          @error('lokasi_baru_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div><label class="form-label">No. Box (baru)</label><input wire:model="no_box_baru" type="text" class="form-input uppercase"></div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" wire:click="$set('showPindah',false)" class="btn-secondary">Batal</button>
          <button type="submit" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Pindahkan</span><span wire:loading>Memproses...</span></button>
        </div>
      </form>
    </div>
  </div>
</div>
