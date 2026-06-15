<?php

namespace App\Livewire\Digitalisasi;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\ArsipDigital;
use App\Models\Arsip;
use App\Models\QcDigitalisasi;
use App\Models\AuditLog;
use App\Services\DigitalisasiService;

// ─────────────────────────────────────────────────────────────────
// INDEX
// ─────────────────────────────────────────────────────────────────
class DigitalisasiIndex extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $filterStatus = '';
    public string $tab          = 'semua'; // semua | staging | qc_proses | valid

    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function updatingTab()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = ArsipDigital::with(['arsip', 'qcDigitalisasi']);

        if ($this->search) {
            $query->where(
                fn($q) =>
                $q->where('nama_file', 'like', "%{$this->search}%")
                    ->orWhereHas(
                        'arsip',
                        fn($a) =>
                        $a->where('kode_arsip', 'like', "%{$this->search}%")
                            ->orWhere('judul', 'like', "%{$this->search}%")
                    )
            );
        }
        if ($this->tab !== 'semua') $query->where('status', $this->tab);

        $stats = [
            'staging'   => ArsipDigital::where('status', 'staging')->count(),
            'qc_proses' => ArsipDigital::where('status', 'qc_proses')->count(),
            'qc_lulus'  => ArsipDigital::where('status', 'qc_lulus')->count(),
            'valid'     => ArsipDigital::where('status', 'valid')->count(),
            'qc_gagal'  => ArsipDigital::where('status', 'qc_gagal')->count(),
        ];

        return view('livewire.digitalisasi.digitalisasi-index', [
            'items' => $query->latest()->paginate(20),
            'stats' => $stats,
        ])->layout('layouts.app');
    }

    public function hapus(int $id): void
    {
        $d = ArsipDigital::findOrFail($id);
        if ($d->status === 'valid') {
            session()->flash('error', 'Arsip digital yang sudah valid tidak dapat dihapus melalui antarmuka ini.');
            return;
        }
        AuditLog::catat('delete', 'ArsipDigital', $id);
        $d->delete();
        session()->flash('success', 'File staging dihapus.');
    }
}
