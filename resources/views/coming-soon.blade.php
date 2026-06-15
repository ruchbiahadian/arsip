{{-- resources/views/coming-soon.blade.php --}}
@extends('layouts.app')
@section('title', $modul)
@section('page-title', $modul)
@section('page-subtitle', 'Modul ini akan tersedia di Fase '.$fase.' pengembangan')
@section('content')
<div class="flex items-center justify-center min-h-64">
  <div class="text-center max-w-md">
    <div class="w-20 h-20 rounded-full bg-blue-50 flex items-center justify-center mx-auto mb-4">
      <svg class="w-10 h-10 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:#1A3A5C"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
    </div>
    <h2 class="text-xl font-bold text-gray-900 mb-2">{{ $modul }}</h2>
    <p class="text-gray-500 mb-4">Modul ini sedang dalam pengembangan dan akan tersedia di <strong>Fase {{ $fase }}</strong>.</p>
    <div class="flex flex-wrap gap-2 justify-center">
      @foreach(['Fase 1: Fondasi & Parameter','Fase 2: Klasifikasi & Penerimaan','Fase 3: Penyimpanan & Retensi','Fase 4: Peminjaman & Digitalisasi','Fase 5: Pemusnahan & Laporan'] as $f => $label)
      @php $fn=$f+1; @endphp
      <span class="badge text-xs {{ (int)$fase === $fn ? 'bg-teal-100 text-teal-700 ring-1 ring-teal-400' : ($fn<(int)$fase?'bg-green-100 text-green-700':'bg-gray-100 text-gray-400') }}">
        {{ $fn<(int)$fase ? '✅ ' : ($fn===(int)$fase?'🔄 ':'⏳ ') }}{{ $label }}
      </span>
      @endforeach
    </div>
    <a href="{{ route('dashboard') }}" class="mt-6 inline-flex items-center gap-2 btn-primary">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
      Kembali ke Dashboard
    </a>
  </div>
</div>
@endsection
