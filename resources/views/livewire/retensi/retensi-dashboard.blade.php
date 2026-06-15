@section('title','Dashboard Retensi')
@section('page-title','Dashboard Retensi Arsip')
@section('page-subtitle','M4 — Pemantauan arsip mendekati dan melewati batas masa simpan')

<div class="space-y-4">
  @include('components.flash')

  {{-- Stats --}}
  <div class="grid grid-cols-3 gap-4">
    <div class="card p-4 border-l-4 border-red-500">
      <p class="text-3xl font-bold text-red-600">{{ $stats['melewati'] }}</p>
      <p class="text-sm text-gray-600 mt-0.5">Melewati Batas Retensi</p>
      <p class="text-xs text-gray-400 mt-1">Memerlukan tindak lanjut segera</p>
    </div>
    <div class="card p-4 border-l-4 border-orange-400">
      <p class="text-3xl font-bold text-orange-500">{{ $stats['mendekati'] }}</p>
      <p class="text-sm text-gray-600 mt-0.5">Mendekati Batas (≤ 6 bulan)</p>
      <p class="text-xs text-gray-400 mt-1">Perlu direncanakan penilaian</p>
    </div>
    <div class="card p-4 border-l-4" style="border-color:#1A3A5C">
      <p class="text-3xl font-bold" style="color:#1A3A5C">{{ $stats['penilaian_aktif'] }}</p>
      <p class="text-sm text-gray-600 mt-0.5">Penilaian Sedang Berjalan</p>
      <a href="{{ route('arsip.retensi.penilaian') }}" class="text-xs text-teal-600 hover:underline mt-1 block">Lihat semua penilaian →</a>
    </div>
  </div>

  {{-- Tab + Filter --}}
  <div class="card p-3">
    <div class="flex flex-wrap gap-3 items-center">
      {{-- Tabs --}}
      <div class="flex rounded-lg border border-gray-300 overflow-hidden text-sm">
        @foreach(['melewati'=>'⚠ Melewati Batas','mendekati'=>'⏰ Mendekati Batas','semua'=>'Semua'] as $v=>$l)
        <button wire:click="$set('tab','{{ $v }}')"
          class="px-4 py-2 transition-colors {{ $tab===$v ? 'bg-navy-900 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}"
          style="{{ $tab===$v ? 'background:#1A3A5C' : '' }}">{{ $l }}</button>
        @endforeach
      </div>
      <div class="relative flex-1 min-w-48">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input wire:model.live.debounce.300ms="search" placeholder="Cari arsip..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
      </div>
      <select wire:model.live="filterFungsi" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
        <option value="">Semua Fungsi</option>
        @foreach($fungsiList as $f)<option value="{{ $f->id }}">{{ $f->kode }} — {{ $f->nama }}</option>@endforeach
      </select>
      <select wire:model.live="filterCabang" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
        <option value="">Semua Cabang</option>
        @foreach($cabangList as $c)<option value="{{ $c->id }}">{{ $c->kode }} — {{ $c->nama }}</option>@endforeach
      </select>

      {{-- Buat Penilaian --}}
      @if(count($arsipDipilih) > 0)
      <button wire:click="$set('showBuatPenilaian',true)" class="btn-primary flex items-center gap-2 ml-auto">
        📋 Buat Penilaian ({{ count($arsipDipilih) }} dipilih)
      </button>
      @else
      <a href="{{ route('arsip.retensi.penilaian') }}" class="btn-secondary text-sm ml-auto flex items-center gap-2">
        📋 Daftar Penilaian
      </a>
      @endif
    </div>
  </div>

  {{-- Hint select --}}
  @if(count($arsipDipilih) === 0)
  <p class="text-xs text-gray-500 flex items-center gap-1.5">
    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    Centang baris arsip untuk memilih, kemudian klik "Buat Penilaian" untuk memulai proses penilaian retensi.
  </p>
  @endif

  {{-- Table --}}
  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="bg-gray-50 border-b">
          <th class="w-10 px-4 py-3"><input type="checkbox" class="rounded border-gray-300" disabled></th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kode Arsip</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Judul</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">Sub-Fungsi</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Status</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Akhir Retensi</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Kondisi</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Nasib JRA</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($arsipList as $arsip)
          @php
          $dipilih    = in_array($arsip->id,$arsipDipilih);
          $flag       = $arsip->flag_retensi;
          $rowCls     = $dipilih ? 'bg-teal-50' : ($flag==='melewati_batas'?'hover:bg-red-50/50':'hover:bg-orange-50/30');
          $flagBadge  = match($flag) { 'melewati_batas'=>'badge bg-red-100 text-red-700','mendekati_batas'=>'badge bg-orange-100 text-orange-700',default=>'badge bg-green-50 text-green-600' };
          $flagLabel  = match($flag) { 'melewati_batas'=>'⚠ '.abs($arsip->sisa_hari_retensi).' hari lalu','mendekati_batas'=>'⏰ '.$arsip->sisa_hari_retensi.' hari lagi',default=>'✅ Normal' };
          $nasibBadge = match($arsip->jraMaster?->nasib_akhir) { 'P'=>'badge bg-blue-100 text-blue-700','M'=>'badge bg-red-100 text-red-600',default=>'badge bg-orange-100 text-orange-700' };
          @endphp
          <tr class="transition-colors cursor-pointer {{ $rowCls }}" wire:click="togglePilih({{ $arsip->id }})">
            <td class="px-4 py-3 text-center">
              <input type="checkbox" class="rounded border-gray-300 text-teal-600 pointer-events-none" {{ $dipilih ? 'checked' : '' }}>
            </td>
            <td class="px-4 py-3 font-mono text-xs font-bold text-navy-900" style="color:#1A3A5C">{{ $arsip->kode_arsip }}</td>
            <td class="px-4 py-3 max-w-xs"><p class="truncate font-medium text-gray-900 text-sm">{{ $arsip->judul }}</p>@if($arsip->nama_nasabah)<p class="text-xs text-gray-400">{{ $arsip->nama_nasabah }}</p>@endif</td>
            <td class="px-4 py-3 text-xs text-gray-500 hidden lg:table-cell">{{ $arsip->kodeSubFungsi?->kode ?? '—' }}</td>
            <td class="px-4 py-3 text-center">
              @php $sc = match($arsip->status){ 'aktif'=>'bg-green-100 text-green-700','inaktif'=>'bg-gray-100 text-gray-600',default=>'bg-gray-100 text-gray-500' }; @endphp
              <span class="badge {{ $sc }} text-xs">{{ $arsip->status_label }}</span>
            </td>
            <td class="px-4 py-3 text-center">
              <p class="text-xs font-semibold {{ $flag==='melewati_batas'?'text-red-700':'text-gray-700' }}">{{ $arsip->akhir_retensi_inaktif?->format('d/m/Y') }}</p>
            </td>
            <td class="px-4 py-3 text-center"><span class="{{ $flagBadge }} text-xs">{{ $flagLabel }}</span></td>
            <td class="px-4 py-3 text-center"><span class="{{ $nasibBadge }} text-xs">{{ $arsip->jraMaster?->nasib_akhir_label ?? '—' }}</span></td>
          </tr>
          @empty
          <tr><td colspan="8" class="px-4 py-16 text-center text-gray-400">
            <p class="text-xl mb-2">✅</p>
            <p class="font-medium">Tidak ada arsip {{ $tab==='melewati'?'yang melewati batas retensi':($tab==='mendekati'?'yang mendekati batas retensi':'terdaftar') }}</p>
          </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($arsipList->hasPages())<div class="px-4 py-3 border-t bg-gray-50 flex items-center justify-between"><p class="text-xs text-gray-500">{{ $arsipList->total() }} arsip</p>{{ $arsipList->links() }}</div>@endif
  </div>

  {{-- Modal: Buat Penilaian --}}
  <div x-data="{ open: @entangle('showBuatPenilaian') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
      <div class="px-6 py-4 border-b"><h3 class="font-semibold text-gray-900">Buat Penilaian Retensi Baru</h3><p class="text-xs text-gray-500 mt-0.5">{{ count($arsipDipilih) }} arsip akan dimasukkan ke penilaian ini</p></div>
      <form wire:submit.prevent="buatPenilaian" class="px-6 py-4 space-y-4">
        <div class="p-3 bg-teal-50 border border-teal-200 rounded-lg">
          <p class="text-xs text-teal-800 font-semibold">Nomor penilaian akan dibuat otomatis:</p>
          <p class="font-mono text-sm font-bold text-teal-900 mt-0.5">PR-{{ date('Y') }}-{{ str_pad(\App\Models\PenilaianRetensi::whereYear('created_at',date('Y'))->count()+1,4,'0',STR_PAD_LEFT) }}</p>
        </div>
        <div>
          <label class="form-label">Deskripsi Penilaian (opsional)</label>
          <textarea wire:model="deskripsiPenilaian" rows="2" class="form-input resize-none" placeholder="Misal: Penilaian retensi semester 1 tahun 2026"></textarea>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" wire:click="$set('showBuatPenilaian',false)" class="btn-secondary">Batal</button>
          <button type="submit" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Buat Penilaian</span><span wire:loading>Membuat...</span></button>
        </div>
      </form>
    </div>
  </div>
</div>
