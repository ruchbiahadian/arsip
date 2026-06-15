@section('title','Digitalisasi Arsip')
@section('page-title','Digitalisasi Arsip')
@section('page-subtitle','M6 — Upload, QC, dan autentikasi arsip digital sesuai SOP Digitalisasi')

<div class="space-y-4">
  @include('components.flash')

  {{-- Stats pipeline --}}
  <div class="grid grid-cols-5 gap-3">
    @foreach([
      ['staging',   '📥 Staging',    $stats['staging'],   'bg-gray-50 border-gray-200',    'text-gray-600'],
      ['qc_proses', '🔍 QC Proses',  $stats['qc_proses'], 'bg-blue-50 border-blue-200',    'text-blue-700'],
      ['qc_lulus',  '✅ QC Lulus',   $stats['qc_lulus'],  'bg-teal-50 border-teal-200',    'text-teal-700'],
      ['qc_gagal',  '❌ QC Gagal',   $stats['qc_gagal'],  'bg-red-50 border-red-200',      'text-red-600'],
      ['valid',     '🔒 Valid',       $stats['valid'],     'bg-green-50 border-green-200',  'text-green-700'],
    ] as [$key,$lbl,$val,$bg,$tc])
    <button wire:click="$set('tab','{{ $key==='valid'?'valid':$key }}')"
      class="card p-3 text-center border-2 transition-all {{ $tab===$key ? 'ring-2 ring-teal-400 '.$bg : 'hover:'.$bg }}">
      <p class="text-xl font-bold {{ $tc }}">{{ $val }}</p>
      <p class="text-xs font-medium {{ $tc }} mt-0.5">{{ $lbl }}</p>
    </button>
    @endforeach
  </div>

  {{-- Filter --}}
  <div class="flex flex-wrap gap-2 items-center">
    <div class="relative flex-1 min-w-48">
      <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input wire:model.live.debounce.300ms="search" placeholder="Cari nama file atau kode arsip..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
    </div>
    <div class="flex rounded-lg border border-gray-300 overflow-hidden text-sm">
      @foreach(['semua'=>'Semua','staging'=>'Staging','qc_proses'=>'QC Proses','valid'=>'Valid'] as $v=>$l)
      <button wire:click="$set('tab','{{ $v }}')" class="px-3 py-2 transition-colors {{ $tab===$v ? 'text-white font-semibold' : 'bg-white text-gray-600 hover:bg-gray-50' }}" style="{{ $tab===$v ? 'background:#1A3A5C' : '' }}">{{ $l }}</button>
      @endforeach
    </div>
    <div class="ml-auto">
      @can('digitalisasi.create')
      <a href="{{ route('arsip.digitalisasi.create') }}" class="btn-primary flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
        Upload Arsip Digital
      </a>
      @endcan
    </div>
  </div>

  {{-- Table --}}
  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="bg-gray-50 border-b">
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama File</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Arsip Induk</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-20">Ukuran</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-20">DPI</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Hash SHA-256</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Status</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-20">Tgl Upload</th>
          <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Aksi</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($items as $item)
          @php
          $sc = match($item->status) {
            'staging'   => 'bg-gray-100 text-gray-600',
            'qc_proses' => 'bg-blue-100 text-blue-700',
            'qc_lulus'  => 'bg-teal-100 text-teal-700',
            'qc_gagal'  => 'bg-red-100 text-red-600',
            'valid'     => 'bg-green-100 text-green-700',
            'arsip'     => 'bg-purple-100 text-purple-700',
            default     => 'bg-gray-100 text-gray-500',
          };
          $statusIcon = match($item->status) { 'staging'=>'📥','qc_proses'=>'🔍','qc_lulus'=>'✅','qc_gagal'=>'❌','valid'=>'🔒',default=>'📄' };
          @endphp
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3">
              <p class="font-mono text-xs font-medium text-gray-800 truncate max-w-48">{{ $item->nama_file }}</p>
              <p class="text-xs text-gray-400 mt-0.5">{{ $item->mode_warna }} · {{ $item->jumlah_halaman ? $item->jumlah_halaman.' hal.' : '—' }}</p>
            </td>
            <td class="px-4 py-3">
              <p class="font-mono text-xs font-bold text-teal-700">{{ $item->arsip?->kode_arsip }}</p>
              <p class="text-xs text-gray-500 truncate max-w-36">{{ $item->arsip?->judul }}</p>
            </td>
            <td class="px-4 py-3 text-center text-xs text-gray-600">{{ $item->ukuran_file_mb }}</td>
            <td class="px-4 py-3 text-center text-xs text-gray-600">{{ $item->resolusi_dpi }}dpi</td>
            <td class="px-4 py-3 text-center">
              @if($item->hash_sha256)
              <span class="font-mono text-xs text-gray-400 cursor-help" title="{{ $item->hash_sha256 }}">{{ substr($item->hash_sha256,0,8) }}…</span>
              @else <span class="text-xs text-gray-300">—</span> @endif
            </td>
            <td class="px-4 py-3 text-center"><span class="badge {{ $sc }} text-xs">{{ $statusIcon }} {{ ucfirst(str_replace('_',' ',$item->status)) }}</span></td>
            <td class="px-4 py-3 text-center text-xs text-gray-500">{{ $item->tanggal_digitalisasi?->format('d/m/Y') }}</td>
            <td class="px-4 py-3 text-right space-x-1">
              @if($item->status === 'staging')
              @can('digitalisasi.qc')
              <a href="{{ route('arsip.digitalisasi.qc', $item->id) }}" class="btn-primary text-xs px-3 py-1.5">QC</a>
              @endcan
              @elseif($item->status === 'qc_gagal')
              <a href="{{ route('arsip.digitalisasi.qc', $item->id) }}" class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">Ulangi QC</a>
              @elseif($item->status === 'qc_lulus')
              <a href="{{ route('arsip.digitalisasi.qc', $item->id) }}" class="text-green-600 hover:text-green-800 text-xs font-medium px-2 py-1 rounded hover:bg-green-50">Autentikasi</a>
              @else
              <span class="text-xs text-gray-400">—</span>
              @endif
              @if(in_array($item->status,['staging','qc_gagal']))
              @can('digitalisasi.edit')
              <button wire:click="hapus({{ $item->id }})" wire:confirm="Hapus file staging ini?" class="text-red-400 hover:text-red-600 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">Hapus</button>
              @endcan
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="px-4 py-12 text-center text-gray-400">
            <p class="text-2xl mb-2">💾</p>
            <p class="font-medium">Belum ada arsip digital</p>
            <p class="text-xs mt-1">Mulai dengan mengupload file PDF arsip</p>
            @can('digitalisasi.create')
            <a href="{{ route('arsip.digitalisasi.create') }}" class="mt-3 inline-flex btn-primary text-sm items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
              Upload Pertama
            </a>
            @endcan
          </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($items->hasPages())<div class="px-4 py-3 border-t bg-gray-50 flex items-center justify-between"><p class="text-xs text-gray-500">{{ $items->total() }} file digital</p>{{ $items->links() }}</div>@endif
  </div>

  {{-- Pipeline info --}}
  <div class="card p-4 flex items-start gap-3 border-l-4 border-teal-500">
    <svg class="w-5 h-5 text-teal-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <div class="text-sm text-gray-600">
      <p class="font-semibold text-gray-800 mb-1">Alur Digitalisasi (5 Tahap)</p>
      <div class="flex flex-wrap gap-1 text-xs">
        <span class="badge bg-gray-100 text-gray-600">📥 1. Upload & Staging</span>
        <span class="text-gray-300">→</span>
        <span class="badge bg-blue-100 text-blue-700">🔍 2. QC 9 Kriteria</span>
        <span class="text-gray-300">→</span>
        <span class="badge bg-teal-100 text-teal-700">✅ 3. QC Lulus</span>
        <span class="text-gray-300">→</span>
        <span class="badge bg-green-100 text-green-700">🔒 4. Autentikasi (Hash)</span>
        <span class="text-gray-300">→</span>
        <span class="badge bg-purple-100 text-purple-700">📁 5. Valid & Diarsipkan</span>
      </div>
    </div>
  </div>
</div>
