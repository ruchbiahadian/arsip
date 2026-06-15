@section('title','Laporan & Export')
@section('page-title','Laporan & Export')
@section('page-subtitle','Rekap statistik, preview data, dan ekspor laporan PDF/Excel')

<div class="space-y-5">
  @include('components.flash')

  {{-- Ringkasan statistik --}}
  <div class="card p-5">
    <h3 class="text-sm font-semibold text-gray-700 mb-4">📊 Ringkasan Statistik Arsip</h3>
    <div class="grid grid-cols-4 sm:grid-cols-8 gap-3">
      @foreach([
        ['Total','total_arsip','#1A3A5C'],['Aktif','aktif','#1A7A4A'],['Inaktif','inaktif','#0D7A8A'],
        ['Dipinjam','dipinjam','#E67E22'],['Digitalisasi','didigitalisasi','#5D3A8E'],
        ['Menunggu Musnah','menunggu_musnah','#C0392B'],['Musnah','musnah','#7f8c8d'],
        ['Permanen','permanen','#2980b9'],
      ] as [$lbl,$key,$color])
      <div class="text-center p-3 rounded-xl bg-gray-50">
        <p class="text-xl font-bold" style="color:{{ $color }}">{{ $ringkasan[$key] }}</p>
        <p class="text-xs text-gray-500 mt-0.5 leading-tight">{{ $lbl }}</p>
      </div>
      @endforeach
    </div>
    <div class="grid grid-cols-4 gap-3 mt-3">
      <div class="p-3 bg-orange-50 rounded-xl text-center">
        <p class="text-lg font-bold text-orange-600">{{ $ringkasan['pinjam_bulan_ini'] }}</p>
        <p class="text-xs text-gray-500">Pinjam Bulan Ini</p>
      </div>
      <div class="p-3 bg-red-50 rounded-xl text-center">
        <p class="text-lg font-bold text-red-600">{{ $ringkasan['pinjam_terlambat'] }}</p>
        <p class="text-xs text-gray-500">Terlambat Kembali</p>
      </div>
      <div class="p-3 bg-green-50 rounded-xl text-center">
        <p class="text-lg font-bold text-green-600">{{ $ringkasan['digital_valid'] }}</p>
        <p class="text-xs text-gray-500">Digital Valid</p>
      </div>
      <div class="p-3 bg-blue-50 rounded-xl text-center">
        <p class="text-lg font-bold text-blue-600">{{ $ringkasan['terima_bulan_ini'] }}</p>
        <p class="text-xs text-gray-500">Diterima Bulan Ini</p>
      </div>
    </div>
  </div>

  {{-- Grid laporan --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

    {{-- Laporan Daftar Arsip --}}
    <div class="card overflow-hidden">
      <div class="px-5 py-3 border-b flex items-center justify-between" style="background:#f0f4f8">
        <h3 class="text-sm font-semibold text-gray-700">📂 Laporan Daftar Arsip</h3>
        <div class="flex gap-2">
          @can('laporan.export')
          <button wire:click="downloadArsipPDF" class="text-xs bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg flex items-center gap-1" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="downloadArsipPDF">📄 PDF</span>
            <span wire:loading wire:target="downloadArsipPDF">...</span>
          </button>
          <button wire:click="downloadArsipExcel" class="text-xs bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg flex items-center gap-1" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="downloadArsipExcel">📊 Excel</span>
            <span wire:loading wire:target="downloadArsipExcel">...</span>
          </button>
          @endcan
        </div>
      </div>
      {{-- Filter --}}
      <div class="px-4 py-3 flex flex-wrap gap-2 border-b bg-gray-50">
        <select wire:model.live="laporanStatus" class="text-xs border border-gray-300 rounded px-2 py-1.5">
          <option value="">Semua Status</option>
          @foreach(['aktif'=>'Aktif','inaktif'=>'Inaktif','dipinjam'=>'Dipinjam','didigitalisasi'=>'Digital','menunggu_musnah'=>'Menunggu Musnah','permanen'=>'Permanen','musnah'=>'Musnah'] as $v=>$l)
          <option value="{{ $v }}">{{ $l }}</option>
          @endforeach
        </select>
        <select wire:model.live="laporanFungsi" class="text-xs border border-gray-300 rounded px-2 py-1.5">
          <option value="">Semua Fungsi</option>
          @foreach($fungsiList as $f)<option value="{{ $f->id }}">{{ $f->kode }} — {{ $f->nama }}</option>@endforeach
        </select>
        <select wire:model.live="laporanCabang" class="text-xs border border-gray-300 rounded px-2 py-1.5">
          <option value="">Semua Cabang</option>
          @foreach($cabangList as $c)<option value="{{ $c->id }}">{{ $c->kode }} — {{ $c->nama }}</option>@endforeach
        </select>
        <select wire:model.live="laporanTahun" class="text-xs border border-gray-300 rounded px-2 py-1.5">
          <option value="">Semua Tahun</option>
          @foreach($tahunList as $t)<option value="{{ $t }}">{{ $t }}</option>@endforeach
        </select>
      </div>
      {{-- Preview table --}}
      <div class="overflow-x-auto">
        <table class="w-full text-xs">
          <thead><tr class="bg-gray-50 border-b"><th class="text-left px-3 py-2 font-semibold text-gray-500">Kode Arsip</th><th class="text-left px-3 py-2 font-semibold text-gray-500">Judul</th><th class="text-center px-3 py-2 font-semibold text-gray-500">Status</th></tr></thead>
          <tbody class="divide-y">
            @forelse($previewArsip as $a)
            <tr class="hover:bg-gray-50"><td class="px-3 py-2 font-mono font-bold text-teal-700">{{ $a->kode_arsip }}</td><td class="px-3 py-2 text-gray-700 truncate max-w-40">{{ $a->judul }}</td><td class="px-3 py-2 text-center"><span class="badge bg-gray-100 text-gray-600 text-xs">{{ $a->status_label }}</span></td></tr>
            @empty
            <tr><td colspan="3" class="px-3 py-4 text-center text-gray-400">Tidak ada data</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="px-4 py-2 bg-gray-50 border-t">
        <p class="text-xs text-gray-500">{{ $previewArsip->total() }} arsip (preview 10 teratas)</p>
        {{ $previewArsip->links() }}
      </div>
    </div>

    {{-- Laporan Peminjaman --}}
    <div class="card overflow-hidden">
      <div class="px-5 py-3 border-b flex items-center justify-between" style="background:#f0f4f8">
        <h3 class="text-sm font-semibold text-gray-700">📤 Laporan Peminjaman</h3>
        @can('laporan.export')
        <button wire:click="downloadPinjamExcel" class="text-xs bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg" wire:loading.attr="disabled">
          <span wire:loading.remove wire:target="downloadPinjamExcel">📊 Excel</span>
          <span wire:loading wire:target="downloadPinjamExcel">...</span>
        </button>
        @endcan
      </div>
      <div class="px-4 py-3 flex flex-wrap gap-2 border-b bg-gray-50">
        <input wire:model.live="pinjamDariTgl" type="date" class="text-xs border border-gray-300 rounded px-2 py-1.5">
        <input wire:model.live="pinjamSampaiTgl" type="date" class="text-xs border border-gray-300 rounded px-2 py-1.5">
        <select wire:model.live="pinjamStatus" class="text-xs border border-gray-300 rounded px-2 py-1.5">
          <option value="">Semua Status</option>
          <option value="dipinjam">Dipinjam</option>
          <option value="dikembalikan">Dikembalikan</option>
          <option value="terlambat">Terlambat</option>
        </select>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-xs">
          <thead><tr class="bg-gray-50 border-b"><th class="text-left px-3 py-2 font-semibold text-gray-500">No. PA-01</th><th class="text-left px-3 py-2 font-semibold text-gray-500">Kode Arsip</th><th class="text-left px-3 py-2 font-semibold text-gray-500">Peminjam</th><th class="text-center px-3 py-2 font-semibold text-gray-500">Status</th></tr></thead>
          <tbody class="divide-y">
            @forelse($previewPinjam as $p)
            @php $pc=match($p->status){'dikembalikan'=>'bg-green-100 text-green-700','terlambat'=>'bg-red-100 text-red-600',default=>'bg-orange-100 text-orange-700'}; @endphp
            <tr class="hover:bg-gray-50"><td class="px-3 py-2 font-mono font-bold text-teal-700">{{ $p->no_pa }}</td><td class="px-3 py-2 font-mono text-xs">{{ $p->arsip?->kode_arsip }}</td><td class="px-3 py-2 truncate max-w-32">{{ $p->nama_peminjam }}</td><td class="px-3 py-2 text-center"><span class="badge {{ $pc }} text-xs">{{ ucfirst($p->status) }}</span></td></tr>
            @empty
            <tr><td colspan="4" class="px-3 py-4 text-center text-gray-400">Tidak ada data</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- Laporan Retensi --}}
    <div class="card overflow-hidden lg:col-span-2">
      <div class="px-5 py-3 border-b flex items-center justify-between" style="background:#f0f4f8">
        <h3 class="text-sm font-semibold text-gray-700">⏰ Laporan Arsip Retensi</h3>
        <div class="flex gap-2">
          <button wire:click="$set('retensiFlag','melewati')" class="text-xs px-3 py-1.5 rounded-lg border {{ $retensiFlag==='melewati'?'bg-red-600 text-white border-red-600':'bg-white border-gray-300 text-gray-600' }}">⚠ Melewati</button>
          <button wire:click="$set('retensiFlag','mendekati')" class="text-xs px-3 py-1.5 rounded-lg border {{ $retensiFlag==='mendekati'?'bg-orange-500 text-white border-orange-500':'bg-white border-gray-300 text-gray-600' }}">⏰ Mendekati</button>
        </div>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-xs">
          <thead><tr class="bg-gray-50 border-b"><th class="text-left px-3 py-2 font-semibold text-gray-500">Kode Arsip</th><th class="text-left px-3 py-2 font-semibold text-gray-500">Judul</th><th class="text-center px-3 py-2 font-semibold text-gray-500">Sub-Fungsi</th><th class="text-center px-3 py-2 font-semibold text-gray-500">Akhir Retensi</th><th class="text-center px-3 py-2 font-semibold text-gray-500">Nasib JRA</th><th class="text-center px-3 py-2 font-semibold text-gray-500">Kondisi</th></tr></thead>
          <tbody class="divide-y">
            @forelse($previewRetensi as $a)
            @php $fc=match($a->flag_retensi){'melewati_batas'=>'bg-red-100 text-red-700','mendekati_batas'=>'bg-orange-100 text-orange-700',default=>'bg-green-50 text-green-600'}; $fl=match($a->flag_retensi){'melewati_batas'=>'⚠ Melewati '.abs($a->sisa_hari_retensi).' hari','mendekati_batas'=>'⏰ Sisa '.$a->sisa_hari_retensi.' hari',default=>'Normal'}; @endphp
            <tr class="hover:bg-gray-50"><td class="px-3 py-2 font-mono font-bold text-teal-700">{{ $a->kode_arsip }}</td><td class="px-3 py-2 truncate max-w-48">{{ $a->judul }}</td><td class="px-3 py-2 text-center font-mono text-xs">{{ $a->kodeSubFungsi?->kode ?? '—' }}</td><td class="px-3 py-2 text-center font-semibold text-red-600">{{ $a->akhir_retensi_inaktif?->format('d/m/Y') }}</td><td class="px-3 py-2 text-center"><span class="badge {{ match($a->jraMaster?->nasib_akhir){'P'=>'bg-blue-100 text-blue-700','M'=>'bg-red-100 text-red-600',default=>'bg-orange-100 text-orange-700'} }}">{{ $a->jraMaster?->nasib_akhir_label ?? '—' }}</span></td><td class="px-3 py-2 text-center"><span class="badge {{ $fc }}">{{ $fl }}</span></td></tr>
            @empty
            <tr><td colspan="6" class="px-3 py-4 text-center text-gray-400">Tidak ada arsip dengan kondisi ini</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>
