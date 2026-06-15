<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: Arial, sans-serif; font-size: 11px; color: #1a1a1a; }
  .page { padding: 20mm 20mm 20mm 25mm; }

  .kop { border-bottom: 3px solid #1A3A5C; padding-bottom: 10px; margin-bottom: 16px; display: flex; align-items: center; gap: 16px; }
  .kop-text h1 { font-size: 14px; font-weight: 700; color: #1A3A5C; text-transform: uppercase; }
  .kop-text p { font-size: 10px; color: #555; margin-top: 2px; }

  h2 { text-align: center; font-size: 14px; text-transform: uppercase; letter-spacing: 0.05em; margin: 16px 0 4px; color: #1A3A5C; }
  .nomor-ba { text-align: center; font-size: 11px; color: #555; margin-bottom: 16px; }

  .intro { text-align: justify; line-height: 1.6; margin-bottom: 14px; }

  .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 14px; }
  .info-row { display: flex; gap: 4px; }
  .info-label { width: 140px; flex-shrink: 0; font-weight: 600; }
  .info-sep { width: 10px; }
  .info-value { flex: 1; }

  table { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 10px; }
  th { background: #1A3A5C; color: #fff; padding: 6px 8px; text-align: left; font-weight: 600; }
  td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; }
  tr:nth-child(even) td { background: #f8fafc; }

  .pernyataan { background: #f0f4f8; border-left: 4px solid #1A3A5C; padding: 10px 14px; margin-bottom: 16px; font-style: italic; line-height: 1.6; }

  .ttd-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px; }
  .ttd-box { text-align: center; }
  .ttd-title { font-size: 10px; font-weight: 600; margin-bottom: 4px; }
  .ttd-nama { border-bottom: 1px solid #333; height: 40px; }
  .ttd-info { margin-top: 4px; font-size: 9px; color: #555; }

  .footer { border-top: 1px solid #ddd; margin-top: 16px; padding-top: 8px; font-size: 9px; color: #888; text-align: center; }
  .badge { display: inline-block; padding: 1px 6px; border-radius: 4px; font-size: 9px; font-weight: 600; }
  .badge-merah { background: #fee2e2; color: #dc2626; }
  .badge-biru { background: #dbeafe; color: #2563eb; }
</style>
</head>
<body>
<div class="page">

  {{-- KOP SURAT --}}
  <div class="kop">
    <div style="width:60px;height:60px;background:#1A3A5C;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:18px;flex-shrink:0">HK</div>
    <div class="kop-text">
      <h1>PT BPR Syariah HIK Parahyangan</h1>
      <p>Jl. Percobaan No. 38B Cileunyi, Bandung · Telp: (022) xxxx-xxxx</p>
      <p>Kode Bank: 620054 · www.bprshik.co.id</p>
    </div>
  </div>

  {{-- Judul --}}
  <h2>Berita Acara Pemusnahan Arsip</h2>
  <div class="nomor-ba">Nomor: {{ $ba->no_ba }}</div>

  {{-- Intro --}}
  <p class="intro">
    Pada hari ini, <strong>{{ \Carbon\Carbon::parse($ba->tanggal_pelaksanaan)->isoFormat('dddd, D MMMM Y') }}</strong>,
    bertempat di <strong>{{ $ba->lokasi_pelaksanaan }}</strong>, kami yang bertanda tangan di bawah ini telah melaksanakan
    pemusnahan arsip PT BPR Syariah HIK Parahyangan sesuai dengan ketentuan yang berlaku, dengan rincian sebagai berikut:
  </p>

  {{-- Info Pelaksanaan --}}
  <div class="info-grid">
    <div>
      <div class="info-row"><span class="info-label">Nomor Berita Acara</span><span class="info-sep">:</span><span class="info-value"><strong>{{ $ba->no_ba }}</strong></span></div>
      <div class="info-row"><span class="info-label">Nomor Usulan</span><span class="info-sep">:</span><span class="info-value">{{ $ba->usulanPemusnahan->no_usulan }}</span></div>
      <div class="info-row"><span class="info-label">Tgl Pelaksanaan</span><span class="info-sep">:</span><span class="info-value">{{ \Carbon\Carbon::parse($ba->tanggal_pelaksanaan)->isoFormat('D MMMM Y') }}</span></div>
    </div>
    <div>
      <div class="info-row"><span class="info-label">Metode Pemusnahan</span><span class="info-sep">:</span><span class="info-value"><strong>{{ ucfirst(str_replace('_',' ',$ba->metode_pemusnahan)) }}</strong></span></div>
      <div class="info-row"><span class="info-label">Tipe</span><span class="info-sep">:</span><span class="info-value"><span class="badge {{ $ba->tipe==='digital'?'badge-biru':'badge-merah' }}">{{ ucfirst($ba->tipe) }}</span></span></div>
      <div class="info-row"><span class="info-label">Jumlah Arsip</span><span class="info-sep">:</span><span class="info-value"><strong>{{ $ba->jumlah_arsip }} berkas</strong></span></div>
    </div>
  </div>

  {{-- Daftar Arsip --}}
  <p style="font-weight:700;margin-bottom:6px;font-size:11px;">Daftar Arsip yang Dimusnahkan:</p>
  <table>
    <thead>
      <tr>
        <th style="width:30px">No</th>
        <th>Kode Arsip</th>
        <th>Judul / Nama Arsip</th>
        <th>Sub-Fungsi</th>
        <th>Kantor</th>
        <th>Tahun</th>
        <th>Metode</th>
      </tr>
    </thead>
    <tbody>
      @foreach($ba->usulanPemusnahan->detail as $i => $det)
      <tr>
        <td style="text-align:center">{{ $i+1 }}</td>
        <td style="font-family:monospace;font-weight:600;color:#0D7A8A">{{ $det->arsip?->kode_arsip }}</td>
        <td>{{ $det->arsip?->judul }}</td>
        <td style="font-size:9px">{{ $det->arsip?->kodeSubFungsi?->kode }}</td>
        <td style="text-align:center">{{ $det->arsip?->kodeCabang?->kode }}</td>
        <td style="text-align:center">{{ $det->arsip?->tahun_arsip }}</td>
        <td style="font-size:9px">{{ ucfirst(str_replace('_',' ',$det->metode_usul??'—')) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  {{-- Pernyataan --}}
  <div class="pernyataan">
    Pemusnahan arsip tersebut di atas telah dilaksanakan sesuai dengan Jadwal Retensi Arsip (JRA)
    dan prosedur yang berlaku di PT BPR Syariah HIK Parahyangan, serta telah mendapatkan persetujuan
    dari pihak yang berwenang. Arsip yang telah dimusnahkan dinyatakan tidak dapat dipulihkan kembali.
  </div>

  @if($ba->keterangan)
  <p style="margin-bottom:14px;font-size:10px;color:#555"><strong>Keterangan:</strong> {{ $ba->keterangan }}</p>
  @endif

  {{-- TTD --}}
  <div class="ttd-grid">
    <div class="ttd-box">
      <div class="ttd-title">Petugas Pelaksana</div>
      <div class="ttd-nama"></div>
      <div class="ttd-info">Petugas Arsip</div>
    </div>
    <div class="ttd-box">
      <div class="ttd-title">Mengetahui</div>
      <div class="ttd-nama"></div>
      <div class="ttd-info">Kepala Bagian Sistem dan Prosedur</div>
    </div>
    <div class="ttd-box">
      <div class="ttd-title">Menyetujui</div>
      <div class="ttd-nama"></div>
      <div class="ttd-info">Direktur Utama</div>
    </div>
  </div>

  <div class="footer">
    Dokumen ini diterbitkan secara otomatis oleh Sistem Arsip PT BPR Syariah HIK Parahyangan pada {{ now()->isoFormat('D MMMM Y HH:mm') }}
  </div>

</div>
</body>
</html>
