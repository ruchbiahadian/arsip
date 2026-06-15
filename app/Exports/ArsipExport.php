<?php

namespace App\Exports;

use App\Models\Arsip;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ArsipExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    public function __construct(private array $filters = []) {}

    public function title(): string { return 'Daftar Arsip'; }

    public function query()
    {
        $q = Arsip::with(['kodeSubFungsi.kodeFungsi','kodeCabang','unitKerja','tingkatKerahasiaan','jraMaster']);
        if (!empty($this->filters['status']))      $q->where('status',$this->filters['status']);
        if (!empty($this->filters['kode_cabang'])) $q->where('kode_cabang_id',$this->filters['kode_cabang']);
        if (!empty($this->filters['tahun']))       $q->where('tahun_arsip',$this->filters['tahun']);
        if (!empty($this->filters['kode_fungsi'])) $q->whereHas('kodeSubFungsi.kodeFungsi',fn($x)=>$x->where('id',$this->filters['kode_fungsi']));
        return $q->orderBy('kode_arsip');
    }

    public function headings(): array
    {
        return [
            'No','Kode Arsip','Judul','Kode Fungsi','Sub-Fungsi','Kode Cabang',
            'Unit Kerja','Tahun','Status','Kerahasiaan',
            'Mulai Retensi','Akhir Retensi Aktif','Akhir Retensi Inaktif',
            'Retensi Aktif (thn)','Retensi Inaktif (thn)','Nasib Akhir JRA',
            'No. Register','Nama Nasabah','Tanggal Dibuat','Catatan'
        ];
    }

    public function map($arsip): array
    {
        static $no = 0; $no++;
        return [
            $no,
            $arsip->kode_arsip,
            $arsip->judul,
            $arsip->kodeSubFungsi?->kodeFungsi?->kode ?? '—',
            $arsip->kodeSubFungsi?->nama ?? '—',
            $arsip->kodeCabang?->kode ?? '—',
            $arsip->unitKerja?->nama ?? '—',
            $arsip->tahun_arsip,
            $arsip->status_label,
            $arsip->tingkatKerahasiaan?->kode ?? '—',
            $arsip->tanggal_mulai_retensi?->format('d/m/Y') ?? '—',
            $arsip->akhir_retensi_aktif?->format('d/m/Y') ?? '—',
            $arsip->akhir_retensi_inaktif?->format('d/m/Y') ?? '—',
            $arsip->jraMaster?->retensi_aktif ?? '—',
            $arsip->jraMaster?->retensi_inaktif ?? '—',
            $arsip->jraMaster?->nasib_akhir_label ?? '—',
            $arsip->no_register ?? '—',
            $arsip->nama_nasabah ?? '—',
            $arsip->tanggal_dibuat?->format('d/m/Y') ?? '—',
            $arsip->catatan ?? '',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold'=>true,'color'=>['rgb'=>'FFFFFF'],'size'=>10],
                'fill' => ['fillType'=>Fill::FILL_SOLID,'color'=>['rgb'=>'1A3A5C']],
            ],
        ];
    }
}
