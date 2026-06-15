<?php

namespace App\Exports;

use App\Models\LogPeminjaman;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PeminjamanExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    public function __construct(private array $filters = []) {}

    public function title(): string { return 'Log Peminjaman'; }

    public function query()
    {
        $q = LogPeminjaman::with(['arsip','peminjam']);
        if (!empty($this->filters['dari']))   $q->whereDate('tanggal_pinjam','>=',$this->filters['dari']);
        if (!empty($this->filters['sampai'])) $q->whereDate('tanggal_pinjam','<=',$this->filters['sampai']);
        if (!empty($this->filters['status'])) $q->where('status',$this->filters['status']);
        return $q->orderBy('tanggal_pinjam');
    }

    public function headings(): array
    {
        return [
            'No','No. PA-01','Kode Arsip','Judul Arsip',
            'Nama Peminjam','Jabatan','Unit Kerja',
            'Keperluan','Jenis Akses',
            'Tgl Pinjam','Wajib Kembali','Tgl Kembali Aktual',
            'Status','Kondisi Kembali','Terlambat (hari)'
        ];
    }

    public function map($p): array
    {
        static $no = 0; $no++;
        $terlambat = '';
        if ($p->status==='dikembalikan' && $p->tanggal_kembali_aktual && $p->tanggal_kembali_aktual->isAfter($p->tanggal_wajib_kembali)) {
            $terlambat = $p->tanggal_wajib_kembali->diffInDays($p->tanggal_kembali_aktual).' hari';
        } elseif ($p->status==='terlambat') {
            $terlambat = abs($p->sisa_hari).' hari (aktif)';
        }
        return [
            $no, $p->no_pa,
            $p->arsip?->kode_arsip ?? '—',
            $p->arsip?->judul ?? '—',
            $p->nama_peminjam,
            $p->jabatan_peminjam ?? '—',
            $p->unit_kerja_peminjam ?? '—',
            $p->keperluan ?? '—',
            ucfirst($p->jenis_akses),
            $p->tanggal_pinjam?->format('d/m/Y'),
            $p->tanggal_wajib_kembali?->format('d/m/Y'),
            $p->tanggal_kembali_aktual?->format('d/m/Y') ?? '—',
            ucfirst($p->status),
            $p->kondisi_kembali ? ucfirst(str_replace('_',' ',$p->kondisi_kembali)) : '—',
            $terlambat,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold'=>true,'color'=>['rgb'=>'FFFFFF'],'size'=>10],
                'fill' => ['fillType'=>Fill::FILL_SOLID,'color'=>['rgb'=>'0D7A8A']],
            ],
        ];
    }
}
