<?php

namespace App\Livewire\Pemusnahan;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\UsulanPemusnahan;
use App\Models\UsulanPemusnahanDetail;
use App\Models\Arsip;
use App\Models\BeritaAcaraPemusnahan;
use App\Models\AuditLog;

// ─────────────────────────────────────────────────────────────────
// INDEX
// ─────────────────────────────────────────────────────────────────
class UsulanIndex extends Component
{
    use WithPagination;

    public string $search        = '';
    public string $filterStatus  = '';

    public function updatingSearch() { $this->resetPage(); }

    public function render()
    {
        $query = UsulanPemusnahan::withCount('detail');
        if ($this->search)       $query->where('no_usulan','like',"%{$this->search}%");
        if ($this->filterStatus) $query->where('status',$this->filterStatus);

        $stats = [
            'menunggu_musnah' => Arsip::where('status','menunggu_musnah')->count(),
            'draft'           => UsulanPemusnahan::where('status','draft')->count(),
            'diajukan'        => UsulanPemusnahan::whereIn('status',['diajukan','disetujui'])->count(),
            'terlaksana'      => UsulanPemusnahan::where('status','terlaksana')->count(),
        ];

        return view('livewire.pemusnahan.usulan-index',[
            'items' => $query->latest()->paginate(15),
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
