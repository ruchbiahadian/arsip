<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 9.5px;
            color: #1a1a1a;
        }

        .page {
            padding: 12mm 10mm;
        }

        .kop {
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 2px solid #1A3A5C;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .kop-badge {
            width: 44px;
            height: 44px;
            background: #1A3A5C;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            flex-shrink: 0;
        }

        .kop-text h1 {
            font-size: 12px;
            font-weight: 700;
            color: #1A3A5C;
            text-transform: uppercase;
        }

        .kop-text p {
            font-size: 9px;
            color: #666;
            margin-top: 1px;
        }

        h2 {
            text-align: center;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin: 8px 0 3px;
            color: #1A3A5C;
        }

        .sub {
            text-align: center;
            font-size: 9px;
            color: #888;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th {
            background: #1A3A5C;
            color: #fff;
            padding: 5px 6px;
            text-align: left;
            font-weight: 600;
            font-size: 9px;
        }

        td {
            padding: 4px 6px;
            border-bottom: 1px solid #eeeff2;
            font-size: 9px;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 1px 5px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 600;
        }

        .footer {
            border-top: 1px solid #ddd;
            padding-top: 6px;
            font-size: 8.5px;
            color: #888;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="page">
        <div class="kop">
            {{-- <div class="kop-badge">HIK</div> --}}
            <div class="kop-text">
                <h1>PT BPR Syariah HIK Parahyangan</h1>
                <p>Jl. Percobaan No. 38B Cileunyi, Bandung · Kode Bank: 620054</p>
            </div>
        </div>

        <h2>Laporan Daftar Arsip</h2>
        <div class="sub">Dicetak: {{ $tanggalCetak }} · Filter: {{ $filterLabel }}</div>

        <table>
            <thead>
                <tr>
                    <th style="width:28px">No</th>
                    <th>Kode Arsip</th>
                    <th>Judul</th>
                    <th>Fungsi</th>
                    <th>Cabang</th>
                    <th>Unit Kerja</th>
                    <th style="width:38px">Thn</th>
                    <th>Status</th>
                    <th>Kerahasiaan</th>
                    <th>Akhir Retensi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($arsipList as $i => $arsip)
                    @php
                        $sc = match ($arsip->status) {
                            'aktif' => '#d1fae5:#065f46',
                            'inaktif' => '#f3f4f6:#6b7280',
                            'dipinjam' => '#fef3c7:#92400e',
                            'menunggu_musnah' => '#fee2e2:#dc2626',
                            'musnah' => '#f3e8ff:#7c3aed',
                            'permanen' => '#dbeafe:#1d4ed8',
                            default => '#f3f4f6:#6b7280',
                        };
                        [$bg, $tc] = explode(':', $sc);
                    @endphp
                    <tr>
                        <td style="text-align:center">{{ $i + 1 }}</td>
                        <td style="font-family:monospace;font-weight:700;color:#0D7A8A;font-size:8.5px">
                            {{ $arsip->kode_arsip }}</td>
                        <td style="max-width:150px">{{ \Str::limit($arsip->judul, 50) }}</td>
                        <td style="font-size:8.5px">{{ $arsip->kodeSubFungsi?->kodeFungsi?->kode }}
                            {{ $arsip->kodeSubFungsi?->kode }}</td>
                        <td style="text-align:center;font-weight:600">{{ $arsip->kodeCabang?->kode }}</td>
                        <td style="font-size:8.5px">{{ \Str::limit($arsip->unitKerja?->nama ?? '—', 20) }}</td>
                        <td style="text-align:center">{{ $arsip->tahun_arsip }}</td>
                        <td><span class="badge"
                                style="background:{{ $bg }};color:{{ $tc }}">{{ $arsip->status_label }}</span>
                        </td>
                        <td style="text-align:center">{{ $arsip->tingkatKerahasiaan?->kode }}</td>
                        <td
                            style="font-size:8.5px;{{ $arsip->flag_retensi === 'melewati_batas' ? 'color:#dc2626;font-weight:600' : '' }}">
                            {{ $arsip->akhir_retensi_inaktif?->format('m/Y') ?? '—' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p style="font-size:9px;text-align:right;color:#555">Total: <strong>{{ $arsipList->count() }}</strong> arsip
        </p>

        <div class="footer">
            Laporan ini diterbitkan secara otomatis oleh Sistem Arsip PT BPR Syariah HIK Parahyangan pada
            {{ now()->isoFormat('D MMMM Y HH:mm') }}
        </div>
    </div>
</body>

</html>
