<?php

namespace App\Livewire\Arsip;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Arsip;
use App\Models\KodeFungsi;
use App\Models\KodeCabang;
use App\Models\AuditLog;

class ArsipIndex extends Component
{
    use WithPagination;

    // Filters
    public string $search        = '';
    public string $filterFungsi  = '';
    public string $filterCabang  = '';
    public string $filterStatus  = '';
    public string $filterTahun   = '';
    public string $filterFlag    = '';

    // Sort
    public string $sortBy  = 'created_at';
    public string $sortDir = 'desc';

    // Selection & bulk actions
    public array $selected       = [];
    public bool  $selectAll      = false;
    public bool  $showBulkAction = false;

    // Modal
    public bool  $showDeleteConfirm = false;
    public ?int  $deleteId          = null;
    public bool  $showDetail        = false;
    public ?int  $detailId          = null;

    protected $queryString = [
        'search'       => ['except' => ''],
        'filterFungsi' => ['except' => ''],
        'filterStatus' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function updatingFilterFungsi()
    {
        $this->resetPage();
    }
    public function updatingFilterCabang()
    {
        $this->resetPage();
    }
    public function updatingFilterStatus()
    {
        $this->resetPage();
    }
    public function updatingFilterFlag()
    {
        $this->resetPage();
    }
    public function updatingFilterTahun()
    {
        $this->resetPage();
    }

    public function sortColumn(string $col): void
    {
        if ($this->sortBy === $col) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy  = $col;
            $this->sortDir = 'asc';
        }
    }

    public function render()
    {
        $query = Arsip::with([
            'kodeSubFungsi.kodeFungsi',
            'kodeCabang',
            'unitKerja',
            'tingkatKerahasiaan',
            'lokasiAktif.lokasi',
        ]);

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('kode_arsip',   'like', "%{$this->search}%")
                    ->orWhere('judul',      'like', "%{$this->search}%")
                    ->orWhere('no_register', 'like', "%{$this->search}%")
                    ->orWhere('nama_nasabah', 'like', "%{$this->search}%")
                    ->orWhere('no_kontrak', 'like', "%{$this->search}%");
            });
        }

        // Filters
        if ($this->filterFungsi) {
            $query->whereHas(
                'kodeSubFungsi.kodeFungsi',
                fn($q) =>
                $q->where('id', $this->filterFungsi)
            );
        }
        if ($this->filterCabang) {
            $query->where('kode_cabang_id', $this->filterCabang);
        }
        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }
        if ($this->filterTahun) {
            $query->where('tahun_arsip', $this->filterTahun);
        }
        if ($this->filterFlag) {
            if ($this->filterFlag === 'melewati_batas') {
                $query->whereNotNull('akhir_retensi_inaktif')
                    ->whereDate('akhir_retensi_inaktif', '<', now())
                    ->whereNotIn('status', ['musnah', 'permanen']);
            } elseif ($this->filterFlag === 'mendekati_batas') {
                $query->whereNotNull('akhir_retensi_inaktif')
                    ->whereDate('akhir_retensi_inaktif', '<=', now()->addMonths(6))
                    ->whereDate('akhir_retensi_inaktif', '>=', now())
                    ->whereNotIn('status', ['musnah', 'permanen']);
            }
        }

        // Sort
        $query->orderBy($this->sortBy, $this->sortDir);

        // Tahun options
        $tahunList = Arsip::select('tahun_arsip')
            ->distinct()
            ->orderByDesc('tahun_arsip')
            ->pluck('tahun_arsip');

        return view('livewire.arsip.arsip-index', [
            'arsipList'   => $query->paginate(20),
            'fungsiList'  => KodeFungsi::where('is_aktif', true)->orderBy('kode')->get(),
            'cabangList'  => KodeCabang::where('is_aktif', true)->orderBy('kode')->get(),
            'tahunList'   => $tahunList,
            'totalFiltered' => $query->count(),
        ])->layout('layouts.app');
    }

    public function quickStatusUpdate(int $id, string $status): void
    {
        $arsip = Arsip::findOrFail($id);
        $old   = $arsip->status;
        $arsip->update(['status' => $status]);
        AuditLog::catat('update_status', 'Arsip', $id, ['status' => $old], ['status' => $status]);
        session()->flash('success', "Status arsip diubah menjadi: {$status}.");
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId          = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete(): void
    {
        $arsip = Arsip::findOrFail($this->deleteId);

        // Cek dependensi
        if ($arsip->logPeminjaman()->where('status', 'dipinjam')->exists()) {
            session()->flash('error', 'Tidak dapat dihapus: arsip sedang dipinjam.');
            $this->showDeleteConfirm = false;
            return;
        }

        AuditLog::catat('delete', 'Arsip', $this->deleteId, $arsip->only(['kode_arsip', 'judul']), []);
        $arsip->delete();
        session()->flash('success', 'Arsip berhasil dihapus dari register.');
        $this->showDeleteConfirm = false;
        $this->deleteId          = null;
    }

    public function openDetail(int $id): void
    {
        $this->detailId    = $id;
        $this->showDetail  = true;
    }

    public function resetFilters(): void
    {
        $this->reset([
            'search',
            'filterFungsi',
            'filterCabang',
            'filterStatus',
            'filterTahun',
            'filterFlag',
        ]);
        $this->resetPage();
    }
}
