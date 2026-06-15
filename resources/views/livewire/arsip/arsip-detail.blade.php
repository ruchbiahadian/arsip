@section('title','Detail Arsip')
@section('page-title','Detail Arsip')
@section('page-subtitle','Informasi lengkap arsip terdaftar')

<div class="max-w-5xl space-y-5">
  @include('components.flash')

  @php
  $arsip = \App\Models\Arsip::with([
    'kodeSubFungsi.kodeFungsi','kodeCabang','unitKerja','jraMaster.kodeSubFungsi',
    'tingkatKerahasiaan','lokasiAktif.lokasi','arsipDigital','logPeminjaman' => fn($q) => $q->latest()->limit(5),
    'creator',
  ])->findOrFail(request()->route('id'));
  @endphp

  {{-- Header card --}}
  <div class="card p-5 flex flex-col sm:flex-row gap-4 items-start">
    <div class="w-14 h-14 rounded-xl flex items-center justify-center shrink-0 text-white text-xl font-bold"
         style="background:{{ $arsip->is_pembiayaan ? '#5D3A8E' : '#1A3A5C' }}">
      {{ $arsip->is_pembiayaan ? '🏦' : '📂' }}
    </div>
    <div class="flex-1 min-w-0">
      <div class="flex flex-wrap items-center gap-2 mb-1">
        <span class="font-mono font-bold text-lg text-navy-900" style="color:#1A3A5C">{{ $arsip->kode_arsip }}</span>
        @php $sc = match($arsip->status) { 'aktif'=>'bg-green-100 text-green-700','inaktif'=>'bg-gray-100 text-gray-600','dipinjam'=>'bg-orange-100 text-orange-700','didigitalisasi'=>'bg-blue-100 text-blue-700','menunggu_musnah'=>'bg-red-100 text-red-700','permanen'=>'bg-purple-100 text-purple-700',default=>'bg-gray-100' }; @endphp
        <span class="badge {{ $sc }}">{{ $arsip->status_label }}</span>
        @if($arsip->flag_retensi === 'melewati_batas')<span class="badge bg-red-100 text-red-700">⚠ Retensi Melewati Batas</span>@endif
        @if($arsip->flag_retensi === 'mendekati_batas')<span class="badge bg-orange-100 text-orange-700">⏰ Retensi Mendekati Batas</span>@endif
        <span class="badge {{ $arsip->is_pembiayaan ? 'bg-purple-100 text-purple-700' : 'bg-teal-100 text-teal-700' }}">
          {{ $arsip->is_pembiayaan ? 'Pembiayaan Nasabah' : 'Non-Pembiayaan' }}
        </span>
      </div>
      <h1 class="text-base font-semibold text-gray-900">{{ $arsip->judul }}</h1>
      @if($arsip->nama_nasabah)<p class="text-sm text-gray-500 mt-0.5">Nasabah: {{ $arsip->nama_nasabah }}</p>@endif
    </div>
    <div class="flex gap-2 shrink-0">
      @can('arsip.edit')
      <a href="{{ route('arsip.edit', $arsip->id) }}" class="btn-secondary text-sm">✏️ Edit</a>
      @endcan
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Kolom kiri: informasi utama --}}
    <div class="lg:col-span-2 space-y-5">

      {{-- Klasifikasi --}}
      <div class="card p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 border-b pb-2">Klasifikasi & Kode Arsip</h3>
        <dl class="grid grid-cols-2 gap-3 text-sm">
          @if(!$arsip->is_pembiayaan)
          <div><dt class="text-xs text-gray-500 mb-0.5">Kode Fungsi (KF)</dt><dd class="font-mono font-bold text-teal-700">{{ $arsip->kodeSubFungsi?->kodeFungsi?->kode ?? '—' }} <span class="font-normal text-gray-600 text-xs">{{ $arsip->kodeSubFungsi?->kodeFungsi?->nama }}</span></dd></div>
          <div><dt class="text-xs text-gray-500 mb-0.5">Sub-Fungsi (KS)</dt><dd class="font-mono font-bold text-teal-700">{{ $arsip->kodeSubFungsi?->kode ?? '—' }} <span class="font-normal text-gray-600 text-xs">{{ $arsip->kodeSubFungsi?->nama }}</span></dd></div>
          @else
          <div><dt class="text-xs text-gray-500 mb-0.5">No. Register</dt><dd class="font-mono font-bold">{{ $arsip->no_register }}</dd></div>
          <div><dt class="text-xs text-gray-500 mb-0.5">No. CIF</dt><dd class="font-mono">{{ $arsip->no_cif ?? '—' }}</dd></div>
          <div><dt class="text-xs text-gray-500 mb-0.5">No. Kontrak</dt><dd class="font-mono">{{ $arsip->no_kontrak ?? '—' }}</dd></div>
          <div><dt class="text-xs text-gray-500 mb-0.5">Nama Nasabah</dt><dd class="font-semibold">{{ $arsip->nama_nasabah ?? '—' }}</dd></div>
          @endif
          <div><dt class="text-xs text-gray-500 mb-0.5">Kode Cabang (KC)</dt><dd class="font-mono font-bold">{{ $arsip->kodeCabang?->kode ?? '—' }} <span class="font-normal text-gray-600 text-xs">{{ $arsip->kodeCabang?->nama }}</span></dd></div>
          <div><dt class="text-xs text-gray-500 mb-0.5">Tahun Arsip</dt><dd class="font-semibold">{{ $arsip->tahun_arsip }}</dd></div>
          @if(!$arsip->is_pembiayaan)
          <div><dt class="text-xs text-gray-500 mb-0.5">Nomor Urut</dt><dd class="font-mono">{{ str_pad($arsip->nomor_urut, 3, '0', STR_PAD_LEFT) }}</dd></div>
          @endif
          <div><dt class="text-xs text-gray-500 mb-0.5">Tingkat Kerahasiaan</dt>
            <dd><span class="badge {{ match($arsip->tingkatKerahasiaan?->kode) { 'SR'=>'bg-red-100 text-red-700','R'=>'bg-orange-100 text-orange-700','T'=>'bg-blue-100 text-blue-700',default=>'bg-gray-100 text-gray-600' } }}">{{ $arsip->tingkatKerahasiaan?->kode }} — {{ $arsip->tingkatKerahasiaan?->nama }}</span>
          </dd></div>
        </dl>
      </div>

      {{-- Metadata --}}
      <div class="card p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 border-b pb-2">Metadata</h3>
        <dl class="grid grid-cols-2 gap-3 text-sm">
          <div class="col-span-2"><dt class="text-xs text-gray-500 mb-0.5">Judul / Nama Dokumen</dt><dd class="font-semibold text-gray-900">{{ $arsip->judul }}</dd></div>
          @if($arsip->deskripsi)<div class="col-span-2"><dt class="text-xs text-gray-500 mb-0.5">Deskripsi</dt><dd class="text-gray-700">{{ $arsip->deskripsi }}</dd></div>@endif
          <div><dt class="text-xs text-gray-500 mb-0.5">Tanggal Dibuat</dt><dd>{{ $arsip->tanggal_dibuat?->isoFormat('D MMMM Y') }}</dd></div>
          <div><dt class="text-xs text-gray-500 mb-0.5">Unit Kerja</dt><dd>{{ $arsip->unitKerja?->nama ?? '—' }}</dd></div>
          @if($arsip->catatan)<div class="col-span-2"><dt class="text-xs text-gray-500 mb-0.5">Catatan</dt><dd class="text-gray-600 text-xs italic">{{ $arsip->catatan }}</dd></div>@endif
          <div><dt class="text-xs text-gray-500 mb-0.5">Didaftarkan oleh</dt><dd class="text-xs">{{ $arsip->creator?->name ?? '—' }}</dd></div>
          <div><dt class="text-xs text-gray-500 mb-0.5">Tanggal Daftar</dt><dd class="text-xs">{{ $arsip->created_at?->isoFormat('D MMM Y HH:mm') }}</dd></div>
        </dl>
      </div>

      {{-- Riwayat Peminjaman --}}
      @if($arsip->logPeminjaman->count() > 0)
      <div class="card overflow-hidden">
        <div class="px-5 py-3 border-b bg-gray-50">
          <h3 class="text-sm font-semibold text-gray-700">Riwayat Peminjaman (5 terakhir)</h3>
        </div>
        <table class="w-full text-xs">
          <thead><tr class="bg-gray-50 border-b"><th class="text-left px-4 py-2 text-gray-500">No. PA-01</th><th class="text-left px-4 py-2 text-gray-500">Peminjam</th><th class="text-left px-4 py-2 text-gray-500">Tgl Pinjam</th><th class="text-left px-4 py-2 text-gray-500">Wajib Kembali</th><th class="text-center px-4 py-2 text-gray-500">Status</th></tr></thead>
          <tbody class="divide-y">
            @foreach($arsip->logPeminjaman as $pjm)
            @php $psc = match($pjm->status) { 'dikembalikan'=>'bg-green-100 text-green-700','terlambat'=>'bg-red-100 text-red-600',default=>'bg-orange-100 text-orange-700' }; @endphp
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-2 font-mono">{{ $pjm->no_pa }}</td>
              <td class="px-4 py-2">{{ $pjm->nama_peminjam }}</td>
              <td class="px-4 py-2">{{ $pjm->tanggal_pinjam?->format('d/m/Y') }}</td>
              <td class="px-4 py-2">{{ $pjm->tanggal_wajib_kembali?->format('d/m/Y') }}</td>
              <td class="px-4 py-2 text-center"><span class="badge {{ $psc }}">{{ ucfirst($pjm->status) }}</span></td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endif
    </div>

    {{-- Kolom kanan: retensi & lokasi --}}
    <div class="space-y-5">

      {{-- Retensi --}}
      <div class="card p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 border-b pb-2">Jadwal Retensi</h3>
        @if($arsip->jraMaster)
        <dl class="space-y-3 text-sm">
          <div><dt class="text-xs text-gray-500 mb-0.5">Acuan JRA</dt><dd class="text-xs font-mono text-teal-700">{{ $arsip->jraMaster->kodeSubFungsi?->kode }}</dd></div>
          <div class="grid grid-cols-2 gap-2">
            <div class="p-2 bg-blue-50 rounded-lg text-center"><p class="text-xs text-gray-500">Retensi Aktif</p><p class="font-bold text-blue-700">{{ $arsip->jraMaster->retensi_aktif }} thn</p></div>
            <div class="p-2 bg-orange-50 rounded-lg text-center"><p class="text-xs text-gray-500">Retensi Inaktif</p><p class="font-bold text-orange-700">{{ $arsip->jraMaster->retensi_inaktif }} thn</p></div>
          </div>
          <div><dt class="text-xs text-gray-500 mb-0.5">Mulai Retensi</dt><dd>{{ $arsip->tanggal_mulai_retensi?->isoFormat('D MMM Y') ?? '—' }}</dd></div>
          <div><dt class="text-xs text-gray-500 mb-0.5">Akhir Retensi Aktif</dt><dd>{{ $arsip->akhir_retensi_aktif?->isoFormat('D MMM Y') ?? '—' }}</dd></div>
          <div><dt class="text-xs text-gray-500 mb-0.5">Akhir Retensi Inaktif</dt><dd class="font-semibold">{{ $arsip->akhir_retensi_inaktif?->isoFormat('D MMM Y') ?? '—' }}</dd></div>
          <div>
            <dt class="text-xs text-gray-500 mb-0.5">Nasib Akhir</dt>
            <dd><span class="badge {{ match($arsip->jraMaster->nasib_akhir) { 'P'=>'bg-blue-100 text-blue-700','M'=>'bg-red-100 text-red-700',default=>'bg-orange-100 text-orange-700' } }}">{{ $arsip->jraMaster->nasib_akhir_label }}</span></dd>
          </div>
          @if($arsip->sisa_hari_retensi !== null)
          <div class="pt-2 border-t">
            @if($arsip->flag_retensi === 'melewati_batas')
            <div class="p-2 bg-red-50 border border-red-200 rounded-lg text-center"><p class="text-xs text-red-700 font-semibold">⚠ Melewati batas {{ abs($arsip->sisa_hari_retensi) }} hari lalu</p></div>
            @elseif($arsip->flag_retensi === 'mendekati_batas')
            <div class="p-2 bg-orange-50 border border-orange-200 rounded-lg text-center"><p class="text-xs text-orange-700 font-semibold">⏰ Sisa {{ $arsip->sisa_hari_retensi }} hari</p></div>
            @else
            <div class="p-2 bg-green-50 border border-green-200 rounded-lg text-center"><p class="text-xs text-green-700">✅ Sisa {{ $arsip->sisa_hari_retensi }} hari</p></div>
            @endif
          </div>
          @endif
        </dl>
        @else
        <p class="text-xs text-gray-400 italic">Belum ada acuan JRA yang ditetapkan.</p>
        @endif
      </div>

      {{-- Lokasi Penyimpanan --}}
      <div class="card p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 border-b pb-2">Lokasi Penyimpanan</h3>
        @if($arsip->lokasiAktif)
        <dl class="space-y-2 text-sm">
          <div><dt class="text-xs text-gray-500">Lokasi</dt><dd class="font-semibold">{{ $arsip->lokasiAktif->lokasi?->nama }}</dd></div>
          @if($arsip->lokasiAktif->no_box)<div><dt class="text-xs text-gray-500">No. Box</dt><dd class="font-mono">{{ $arsip->lokasiAktif->no_box }}</dd></div>@endif
          @if($arsip->lokasiAktif->no_rak)<div><dt class="text-xs text-gray-500">No. Rak</dt><dd class="font-mono">{{ $arsip->lokasiAktif->no_rak }}</dd></div>@endif
          <div><dt class="text-xs text-gray-500">Masuk</dt><dd>{{ $arsip->lokasiAktif->tanggal_masuk?->format('d/m/Y') }}</dd></div>
        </dl>
        @else
        <p class="text-xs text-gray-400 italic">Lokasi penyimpanan belum ditetapkan.</p>
        <p class="text-xs text-gray-400 mt-1">Akan diisi melalui modul Penyimpanan (Fase 3).</p>
        @endif
      </div>

      {{-- Arsip Digital --}}
      <div class="card p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 border-b pb-2">Arsip Digital</h3>
        @if($arsip->arsipDigital->count() > 0)
        @foreach($arsip->arsipDigital as $digital)
        <div class="flex items-center gap-2 text-sm p-2 bg-blue-50 rounded-lg mb-2">
          <svg class="w-4 h-4 text-blue-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/></svg>
          <div class="min-w-0">
            <p class="font-medium text-xs truncate">{{ $digital->nama_file }}</p>
            <p class="text-xs text-gray-500">{{ $digital->ukuran_file_mb }} | {{ ucfirst($digital->status) }}</p>
          </div>
        </div>
        @endforeach
        @else
        <p class="text-xs text-gray-400 italic">Belum didigitalisasi.</p>
        @endif
      </div>

    </div>
  </div>

  {{-- Back button --}}
  <div class="flex gap-2">
    <a href="{{ route('arsip.index') }}" class="btn-secondary">← Kembali ke Daftar Arsip</a>
  </div>
</div>
