<?php

namespace App\Livewire\Retensi;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PenilaianRetensi;
use App\Models\PenilaianRetensiDetail;
use App\Models\Arsip;
use App\Models\AuditLog;
use Carbon\Carbon;

// ─── PENILAIAN INDEX ──────────────────────────────────────────────
class PenilaianIndex extends Component
{
    use WithPagination;
    public string $search = ''; public string $filterStatus = '';
    public function updatingSearch() { $this->resetPage(); }

    public function render() {
        $q = PenilaianRetensi::withCount('detail');
        if ($this->search)       $q->where('no_penilaian','like',"%{$this->search}%");
        if ($this->filterStatus) $q->where('status',$this->filterStatus);
        return view('livewire.retensi.penilaian-index',['items'=>$q->latest()->paginate(15)])->layout('layouts.app');
    }
}
