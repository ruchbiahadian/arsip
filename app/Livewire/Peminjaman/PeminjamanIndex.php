<?php

namespace App\Livewire\Peminjaman;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\LogPeminjaman;
use App\Models\Arsip;
use App\Models\AuditLog;

class PeminjamanIndex extends Component
{
    use WithPagination;

    public string $search        = '';
    public string $filterStatus  = '';
    public string $filterJenis   = '';
    public string $dateFrom      = '';
    public string $dateTo        = '';
    public string $tab           = 'aktif'; // aktif | semua | terlambat

    protected $queryString = ['tab' => ['except' => 'aktif']];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingTab()    { $this->resetPage(); }

    public function render()
    {
        $query = LogPeminjaman::with(['arsip', 'peminjam']);

        // Tab filter
        if ($this->tab === 'aktif') {
            $query->whereIn('status', ['dipinjam', 'terlambat']);
        } elseif ($this->tab === 'terlambat') {
            // auto-mark terlambat
            $query->where('status', 'dipinjam')
                  ->where('tanggal_wajib_kembali', '<', now()->toDateString());
        }

        if ($this->search) {
            $query->where(fn($q) =>
                $q->where('no_pa',         'like', "%{$this->search}%")
                  ->orWhere('nama_peminjam','like', "%{$this->search}%")
                  ->orWhereHas('arsip', fn($a) =>
                      $a->where('kode_arsip','like', "%{$this->search}%")
                        ->orWhere('judul',   'like', "%{$this->search}%")
                  )
            );
        }

        if ($this->filterStatus) $query->where('status', $this->filterStatus);
        if ($this->filterJenis)  $query->where('jenis_akses', $this->filterJenis);
        if ($this->dateFrom)     $query->whereDate('tanggal_pinjam', '>=', $this->dateFrom);
        if ($this->dateTo)       $query->whereDate('tanggal_pinjam', '<=', $this->dateTo);

        $stats = [
            'aktif'      => LogPeminjaman::whereIn('status', ['dipinjam'])->count(),
            'terlambat'  => LogPeminjaman::where('status','dipinjam')
                                         ->where('tanggal_wajib_kembali','<', now()->toDateString())
                                         ->count(),
            'hari_ini'   => LogPeminjaman::whereDate('tanggal_wajib_kembali', now()->toDateString())
                                         ->where('status','dipinjam')
                                         ->count(),
        ];

        return view('livewire.peminjaman.peminjaman-index', [
            'items' => $query->latest('tanggal_pinjam')->paginate(20),
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
