<?php

namespace App\Livewire\Penerimaan;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\LogPenerimaan;
use App\Models\AuditLog;

class PenerimaanIndex extends Component
{
    public bool $showDelete = false;
    use WithPagination;

    public string $search        = '';
    public string $filterStatus  = '';
    public string $filterKondisi = '';
    public string $dateFrom      = '';
    public string $dateTo        = '';

    public bool  $showDeleteConfirm = false;
    public ?int  $deleteId          = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = LogPenerimaan::with(['arsip', 'petugas']);

        if ($this->search) {
            $query->where(
                fn($q) =>
                $q->where('no_tta',         'like', "%{$this->search}%")
                    ->orWhere('asal_pengirim', 'like', "%{$this->search}%")
                    ->orWhere('judul_dokumen', 'like', "%{$this->search}%")
                    ->orWhere('nama_nasabah',  'like', "%{$this->search}%")
            );
        }
        if ($this->filterStatus)  $query->where('status_distribusi', $this->filterStatus);
        if ($this->filterKondisi) $query->where('kondisi', $this->filterKondisi);
        if ($this->dateFrom)      $query->whereDate('tanggal_terima', '>=', $this->dateFrom);
        if ($this->dateTo)        $query->whereDate('tanggal_terima', '<=', $this->dateTo);

        return view('livewire.penerimaan.penerimaan-index', [
            'items'          => $query->latest('tanggal_terima')->paginate(20),
            'totalMenunggu'  => LogPenerimaan::where('status_distribusi', 'menunggu')->count(),
            'totalDitahan'   => LogPenerimaan::where('status_distribusi', 'ditahan')->count(),
        ])->layout('layouts.app');
    }

    public function updateStatus(int $id, string $status): void
    {
        $rec = LogPenerimaan::findOrFail($id);
        $old = $rec->status_distribusi;
        $rec->update([
            'status_distribusi' => $status,
            'tanggal_distribusi' => $status === 'sudah_distribusi' ? now()->toDateString() : $rec->tanggal_distribusi,
        ]);
        AuditLog::catat('update_status_distribusi', 'LogPenerimaan', $id, ['status' => $old], ['status' => $status]);
        session()->flash('success', 'Status penerimaan diperbarui.');
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete(): void
    {
        $rec = LogPenerimaan::findOrFail($this->deleteId);
        AuditLog::catat('delete', 'LogPenerimaan', $this->deleteId, $rec->only(['no_tta', 'judul_dokumen']), []);
        $rec->delete();
        session()->flash('success', 'Log penerimaan dihapus.');
        $this->showDeleteConfirm = false;
    }
}
