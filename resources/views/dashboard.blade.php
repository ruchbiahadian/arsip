@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('page-subtitle','Ringkasan Sistem Arsip BPRS HIK Parahyangan')

@section('content')
<div class="space-y-5">

  {{-- KPI Row 1 --}}
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
    @foreach($kpi as $item)
    <div class="card p-4">
      <p class="text-xs text-gray-500 font-medium">{{ $item['label'] }}</p>
      <p class="text-2xl font-bold mt-1" style="color: {{ $item['color'] }}">{{ $item['value'] }}</p>
      @if(isset($item['sub']))
      <p class="text-xs text-gray-400 mt-0.5">{{ $item['sub'] }}</p>
      @endif
    </div>
    @endforeach
  </div>

  {{-- Alert row --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

    {{-- Arsip terlambat --}}
    <div class="card overflow-hidden">
      <div class="px-4 py-3 bg-red-600 flex items-center gap-2">
        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        <span class="text-sm font-semibold text-white">Arsip Terlambat Dikembalikan ({{ count($terlambat) }})</span>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-xs">
          <thead class="bg-red-50"><tr>
            <th class="text-left px-4 py-2 text-red-700">No. PA-01</th>
            <th class="text-left px-4 py-2 text-red-700">Arsip</th>
            <th class="text-left px-4 py-2 text-red-700">Peminjam</th>
            <th class="text-left px-4 py-2 text-red-700">Jatuh Tempo</th>
            <th class="text-right px-4 py-2 text-red-700">Lewat</th>
          </tr></thead>
          <tbody class="divide-y">
            @forelse($terlambat as $p)
            <tr class="hover:bg-red-50">
              <td class="px-4 py-2 font-medium text-gray-700">{{ $p->no_pa }}</td>
              <td class="px-4 py-2 text-gray-600 truncate max-w-32">{{ $p->arsip->judul }}</td>
              <td class="px-4 py-2 text-gray-600">{{ $p->nama_peminjam }}</td>
              <td class="px-4 py-2 text-gray-500">{{ $p->tanggal_wajib_kembali->format('d/m/Y') }}</td>
              <td class="px-4 py-2 text-right"><span class="badge bg-red-100 text-red-700">{{ abs($p->sisa_hari) }} hari</span></td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">✅ Tidak ada arsip terlambat</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- Retensi mendekati batas --}}
    <div class="card overflow-hidden">
      <div class="px-4 py-3 flex items-center gap-2" style="background:#E67E22">
        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
        <span class="text-sm font-semibold text-white">Retensi Perlu Tindak Lanjut ({{ count($retensiAlert) }})</span>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-xs">
          <thead class="bg-orange-50"><tr>
            <th class="text-left px-4 py-2 text-orange-700">Kode Arsip</th>
            <th class="text-left px-4 py-2 text-orange-700">Judul</th>
            <th class="text-left px-4 py-2 text-orange-700">Unit</th>
            <th class="text-right px-4 py-2 text-orange-700">Status</th>
          </tr></thead>
          <tbody class="divide-y">
            @forelse($retensiAlert as $a)
            <tr class="hover:bg-orange-50">
              <td class="px-4 py-2 font-mono text-xs text-navy-900 font-medium">{{ $a->kode_arsip }}</td>
              <td class="px-4 py-2 text-gray-600 truncate max-w-40">{{ $a->judul }}</td>
              <td class="px-4 py-2 text-gray-500 text-xs">{{ $a->unitKerja->nama ?? '-' }}</td>
              <td class="px-4 py-2 text-right">
                @if($a->flag_retensi === 'melewati_batas')
                <span class="badge bg-red-100 text-red-700">⚠ Melewati Batas</span>
                @else
                <span class="badge bg-orange-100 text-orange-700">⏰ ≤ 6 Bulan</span>
                @endif
              </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-400">✅ Semua retensi normal</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Quick stats per modul --}}
  <div class="card p-4">
    <h3 class="text-sm font-semibold text-gray-700 mb-3">Status Modul Arsip (Fase 2+)</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
      @foreach([
        ['M1','Klasifikasi','0','bg-blue-50 text-blue-700'],
        ['M2','Penerimaan','0','bg-green-50 text-green-700'],
        ['M3','Penyimpanan','0','bg-teal-50 text-teal-700'],
        ['M4','Retensi','0','bg-orange-50 text-orange-700'],
        ['M5','Peminjaman','0','bg-purple-50 text-purple-700'],
        ['M6','Digitalisasi','0','bg-indigo-50 text-indigo-700'],
        ['M7','Pemusnahan','0','bg-red-50 text-red-700'],
      ] as [$badge,$label,$count,$cls])
      <div class="text-center p-3 rounded-lg {{ $cls }} border border-current/10">
        <p class="text-lg font-bold">{{ $count }}</p>
        <p class="text-xs font-medium mt-0.5">{{ $label }}</p>
        <p class="text-xs opacity-60">{{ $badge }}</p>
      </div>
      @endforeach
    </div>
    <p class="text-xs text-gray-400 mt-3 text-center">Modul akan aktif setelah Fase 2 selesai dikembangkan</p>
  </div>

  {{-- Info panel --}}
  <div class="card p-4 bg-gradient-to-r from-navy-900 to-teal-900">
    <div class="flex items-start gap-3">
      <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <div>
        <p class="text-white text-sm font-semibold">Sistem Arsip BPRS HIK Parahyangan — Fase 1</p>
        <p class="text-blue-100 text-xs mt-1">Parameter Setup dan User Management sudah aktif. Modul arsip (M1–M7) akan tersedia di Fase 2 pengembangan.</p>
        <div class="flex gap-2 mt-2">
          <span class="badge bg-green-400/20 text-green-200 text-xs">✅ Parameter</span>
          <span class="badge bg-green-400/20 text-green-200 text-xs">✅ User Management</span>
          <span class="badge bg-blue-400/20 text-blue-200 text-xs">🔄 Modul Arsip (Soon)</span>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
