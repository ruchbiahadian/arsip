<?php
namespace App\Livewire;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AuditLog;

class AuditLogIndex extends Component
{
    use WithPagination;
    public string $search    = '';
    public string $filterAksi= '';
    public string $dateFrom  = '';
    public string $dateTo    = '';

    public function updatingSearch()   { $this->resetPage(); }
    public function updatingFilterAksi(){ $this->resetPage(); }

    public function render()
    {
        $q = AuditLog::with('user')->orderByDesc('created_at');
        if ($this->search)     $q->where(fn($q)=>$q->where('nama_user','like',"%{$this->search}%")->orWhere('model','like',"%{$this->search}%")->orWhere('aksi','like',"%{$this->search}%"));
        if ($this->filterAksi) $q->where('aksi',$this->filterAksi);
        if ($this->dateFrom)   $q->whereDate('created_at','>=',$this->dateFrom);
        if ($this->dateTo)     $q->whereDate('created_at','<=',$this->dateTo);

        $aksiList = AuditLog::select('aksi')->distinct()->pluck('aksi');

        return view('livewire.audit-log-index',['logs'=>$q->paginate(30),'aksiList'=>$aksiList])->layout('layouts.app');
    }
}
