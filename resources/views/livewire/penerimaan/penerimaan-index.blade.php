{{-- ─── PENERIMAAN INDEX ──────────────────────────────────────── --}}
{{-- resources/views/livewire/penerimaan/penerimaan-index.blade.php --}}
@section('title','Log Penerimaan Arsip')
@section('page-title','Log Penerimaan Arsip (Form TTA-01)')
@section('page-subtitle','M2 — Pencatatan seluruh arsip yang diterima sesuai SOP Penerimaan & Pencatatan')

<div class="space-y-4">
  @include('components.flash')

  {{-- Alert bar --}}
  @if($totalMenunggu > 0 || $totalDitahan > 0)
  <div class="flex flex-wrap gap-3">
    @if($totalMenunggu > 0)
    <div class="flex items-center gap-2 px-4 py-2 bg-yellow-50 border border-yellow-300 rounded-lg text-sm text-yellow-800">
      <svg class="w-4 h-4 text-yellow-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
      <span><strong>{{ $totalMenunggu }}</strong> arsip menunggu distribusi</span>
    </div>
    @endif
    @if($totalDitahan > 0)
    <div class="flex items-center gap-2 px-4 py-2 bg-red-50 border border-red-300 rounded-lg text-sm text-red-800">
      <span>⛔ <strong>{{ $totalDitahan }}</strong> arsip ditahan (tidak lengkap)</span>
    </div>
    @endif
  </div>
  @endif

  {{-- Filter bar --}}
  <div class="flex flex-wrap gap-2 items-end">
    <div class="relative flex-1 min-w-48">
      <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input wire:model.live.debounce.400ms="search" placeholder="Cari no. TTA, pengirim, atau judul..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
    </div>
    <select wire:model.live="filterStatus"  class="text-sm border border-gray-300 rounded-lg px-3 py-2">
      <option value="">Semua Status</option>
      <option value="menunggu">Menunggu Distribusi</option>
      <option value="sudah_distribusi">Sudah Didistribusi</option>
      <option value="ditahan">Ditahan</option>
    </select>
    <select wire:model.live="filterKondisi" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
      <option value="">Semua Kondisi</option>
      <option value="baik">Baik</option>
      <option value="kurang_baik">Kurang Baik</option>
      <option value="tidak_lengkap">Tidak Lengkap</option>
      <option value="rusak">Rusak</option>
    </select>
    <input wire:model.live="dateFrom" type="date" class="text-sm border border-gray-300 rounded-lg px-3 py-2" title="Dari tanggal">
    <input wire:model.live="dateTo"   type="date" class="text-sm border border-gray-300 rounded-lg px-3 py-2" title="Sampai tanggal">
    <div class="ml-auto">
      @can('penerimaan.create')
      <a href="{{ route('arsip.penerimaan.create') }}" class="btn-primary flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Catat Penerimaan Baru
      </a>
      @endcan
    </div>
  </div>

  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="bg-gray-50 border-b">
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No. TTA-01</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tgl Terima</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Pengirim</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Judul Dokumen</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Kondisi</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-36">Status Distribusi</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">Kode Arsip</th>
          <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Aksi</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($items as $item)
          @php
          $kCls = match($item->kondisi) { 'baik'=>'bg-green-100 text-green-700','kurang_baik'=>'bg-yellow-100 text-yellow-700','tidak_lengkap'=>'bg-orange-100 text-orange-700','rusak'=>'bg-red-100 text-red-700',default=>'bg-gray-100' };
          $sCls = match($item->status_distribusi) { 'sudah_distribusi'=>'bg-green-100 text-green-700','ditahan'=>'bg-red-100 text-red-700',default=>'bg-yellow-100 text-yellow-700' };
          $sLabel = match($item->status_distribusi) { 'sudah_distribusi'=>'Sudah Distribusi','ditahan'=>'Ditahan',default=>'Menunggu' };
          @endphp
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-mono text-xs font-bold text-teal-700">{{ $item->no_tta }}</td>
            <td class="px-4 py-3 text-gray-600 text-xs">{{ $item->tanggal_terima?->format('d/m/Y') }}</td>
            <td class="px-4 py-3"><p class="font-medium text-gray-900 text-sm">{{ $item->asal_pengirim }}</p><p class="text-xs text-gray-400">{{ $item->jabatan_pengirim }}</p></td>
            <td class="px-4 py-3 max-w-xs"><p class="truncate text-sm text-gray-800">{{ $item->judul_dokumen }}</p>@if($item->nama_nasabah)<p class="text-xs text-gray-400 truncate">{{ $item->nama_nasabah }}</p>@endif</td>
            <td class="px-4 py-3 text-center"><span class="badge {{ $kCls }} text-xs">{{ ucfirst(str_replace('_',' ',$item->kondisi)) }}</span></td>
            <td class="px-4 py-3 text-center">
              @can('penerimaan.edit')
              <select wire:change="updateStatus({{ $item->id }},$event.target.value)"
                      class="text-xs rounded px-2 py-1 border focus:ring-1 focus:ring-teal-500 {{ $item->status_distribusi==='sudah_distribusi'?'border-green-300 bg-green-50':($item->status_distribusi==='ditahan'?'border-red-300 bg-red-50':'border-yellow-300 bg-yellow-50') }}">
                <option value="menunggu"         {{ $item->status_distribusi==='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="sudah_distribusi"  {{ $item->status_distribusi==='sudah_distribusi'?'selected':'' }}>Sudah Distribusi</option>
                <option value="ditahan"           {{ $item->status_distribusi==='ditahan'?'selected':'' }}>Ditahan</option>
              </select>
              @else
              <span class="badge {{ $sCls }} text-xs">{{ $sLabel }}</span>
              @endcan
            </td>
            <td class="px-4 py-3 hidden lg:table-cell">
              @if($item->arsip)
              <span class="font-mono text-xs text-teal-700">{{ $item->arsip->kode_arsip }}</span>
              @else
              <span class="text-xs text-gray-400">Belum terhubung</span>
              @endif
            </td>
            <td class="px-4 py-3 text-right space-x-1">
              @can('penerimaan.edit')
              @if(!$item->arsip_id)
              <a href="{{ route('arsip.create') }}" class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50" title="Daftarkan arsip baru dari penerimaan ini">Daftar Arsip</a>
              @endif
              @endcan
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="px-4 py-10 text-center text-gray-400"><p class="font-medium">Belum ada log penerimaan</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($items->hasPages())<div class="px-4 py-3 border-t bg-gray-50 flex items-center justify-between"><p class="text-xs text-gray-500">{{ $items->total() }} catatan penerimaan</p>{{ $items->links() }}</div>@endif
  </div>
  @include('components.delete-confirm')
</div>
