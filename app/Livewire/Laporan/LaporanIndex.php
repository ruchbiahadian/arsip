<?php

namespace App\Livewire\Laporan;

use Livewire\Component;
use App\Models\Arsip;
use App\Models\LogPeminjaman;
use App\Models\LogPenerimaan;
use App\Models\ArsipDigital;
use App\Models\UsulanPemusnahan;
use App\Models\KodeFungsi;
use App\Models\KodeCabang;
use App\Services\PemusnahanService;

class LaporanIndex extends Component
{
    // Filter laporan arsip
    public string $laporanStatus   = '';
    public string $laporanFungsi   = '';
    public string $laporanCabang   = '';
    public string $laporanTahun    = '';

    // Filter laporan peminjaman
    public string $pinjamDariTgl   = '';
    public string $pinjamSampaiTgl = '';
    public string $pinjamStatus    = '';

    // Filter retensi
    public string $retensiFlag     = 'melewati';

    public bool   $showExportMenu  = false;

    public function mount(): void
    {
        $this->laporanTahun    = date('Y');
        $now = now();
        $this->pinjamDariTgl   = $now->startOfMonth()->format('Y-m-d');
        $this->pinjamSampaiTgl = now()->endOfMonth()->format('Y-m-d');
    }

    public function render()
    {
        // Statistik ringkasan
        $ringkasan = [
            'total_arsip'     => Arsip::count(),
            'aktif'           => Arsip::where('status', 'aktif')->count(),
            'inaktif'         => Arsip::where('status', 'inaktif')->count(),
            'dipinjam'        => Arsip::where('status', 'dipinjam')->count(),
            'didigitalisasi'  => Arsip::where('status', 'didigitalisasi')->count(),
            'menunggu_musnah' => Arsip::where('status', 'menunggu_musnah')->count(),
            'musnah'          => Arsip::where('status', 'musnah')->count(),
            'permanen'        => Arsip::where('status', 'permanen')->count(),

            // Peminjaman bulan ini
            'pinjam_bulan_ini'  => LogPeminjaman::whereMonth('tanggal_pinjam', now()->month)
                ->whereYear('tanggal_pinjam', now()->year)->count(),
            'pinjam_terlambat'  => LogPeminjaman::where('status', 'dipinjam')
                ->where('tanggal_wajib_kembali', '<', now()->toDateString())->count(),

            // Digitalisasi
            'digital_valid'     => ArsipDigital::where('status', 'valid')->count(),
            'digital_staging'   => ArsipDigital::where('status', 'staging')->count(),

            // Penerimaan bulan ini
            'terima_bulan_ini'  => LogPenerimaan::whereMonth('tanggal_terima', now()->month)
                ->whereYear('tanggal_terima', now()->year)->count(),
        ];

        // Preview data laporan arsip
        $previewArsip = Arsip::with(['kodeSubFungsi', 'kodeCabang'])
            ->when($this->laporanStatus,  fn($q) => $q->where('status', $this->laporanStatus))
            ->when($this->laporanFungsi,  fn($q) => $q->whereHas('kodeSubFungsi.kodeFungsi', fn($x) => $x->where('id', $this->laporanFungsi)))
            ->when($this->laporanCabang,  fn($q) => $q->where('kode_cabang_id', $this->laporanCabang))
            ->when($this->laporanTahun,   fn($q) => $q->where('tahun_arsip', $this->laporanTahun))
            ->orderBy('kode_arsip')
            ->paginate(10);

        // Preview data laporan peminjaman
        $previewPinjam = LogPeminjaman::with(['arsip', 'peminjam'])
            ->when($this->pinjamDariTgl,   fn($q) => $q->whereDate('tanggal_pinjam', '>=', $this->pinjamDariTgl))
            ->when($this->pinjamSampaiTgl, fn($q) => $q->whereDate('tanggal_pinjam', '<=', $this->pinjamSampaiTgl))
            ->when($this->pinjamStatus,    fn($q) => $q->where('status', $this->pinjamStatus))
            ->latest('tanggal_pinjam')
            ->limit(5)->get();

        // Arsip retensi untuk laporan
        $previewRetensi = Arsip::with(['kodeSubFungsi', 'kodeCabang'])
            ->whereNotNull('akhir_retensi_inaktif')
            ->when($this->retensiFlag === 'melewati', fn($q) => $q->whereDate('akhir_retensi_inaktif', '<', now()))
            ->when($this->retensiFlag === 'mendekati', fn($q) => $q->whereDate('akhir_retensi_inaktif', '>=', now())->whereDate('akhir_retensi_inaktif', '<=', now()->addMonths(6)))
            ->whereNotIn('status', ['musnah', 'permanen'])
            ->orderBy('akhir_retensi_inaktif')
            ->limit(5)->get();

        return view('livewire.laporan.laporan-index', [
            'ringkasan'      => $ringkasan,
            'previewArsip'   => $previewArsip,
            'previewPinjam'  => $previewPinjam,
            'previewRetensi' => $previewRetensi,
            'fungsiList'     => KodeFungsi::where('is_aktif', true)->orderBy('kode')->get(),
            'cabangList'     => KodeCabang::where('is_aktif', true)->orderBy('kode')->get(),
            'tahunList'      => Arsip::select('tahun_arsip')->distinct()->orderByDesc('tahun_arsip')->pluck('tahun_arsip'),
        ])->layout('layouts.app');
    }

    // /** Download laporan arsip PDF */
    // public function downloadArsipPDF(): mixed
    // {
    //     return PemusnahanService::generateLaporanArsipPDF([
    //         'status'       => $this->laporanStatus,
    //         'kode_cabang'  => $this->laporanCabang,
    //         'tahun'        => $this->laporanTahun,
    //         'kode_fungsi'  => $this->laporanFungsi,
    //     ]);
    // }

    public function downloadArsipPDF()
    {
        return $this->redirectRoute(
            'laporan.arsip.pdf',
            [
                'status'       => $this->laporanStatus,
                'kode_cabang'  => $this->laporanCabang,
                'tahun'        => $this->laporanTahun,
                'kode_fungsi'  => $this->laporanFungsi,
            ],
            navigate: false
        );
    }

    /** Download laporan arsip Excel */
    public function downloadArsipExcel(): mixed
    {
        $filters = [
            'status'       => $this->laporanStatus,
            'kode_cabang'  => $this->laporanCabang,
            'tahun'        => $this->laporanTahun,
            'kode_fungsi'  => $this->laporanFungsi,
        ];

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ArsipExport($filters),
            'Laporan_Arsip_' . date('Ymd') . '.xlsx'
        );
    }

    /** Download laporan peminjaman Excel */
    public function downloadPinjamExcel(): mixed
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PeminjamanExport([
                'dari'   => $this->pinjamDariTgl,
                'sampai' => $this->pinjamSampaiTgl,
                'status' => $this->pinjamStatus,
            ]),
            'Laporan_Peminjaman_' . date('Ymd') . '.xlsx'
        );
    }
}
