<?php
// ── FUKA Manager ──────────────────────────────────────────────────
namespace App\Livewire\Arsip;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Fuka;
use App\Models\KodeFungsi;
use App\Models\AuditLog;

class FukaManager extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $filterStatus = '';

    // Form
    public ?int   $editId       = null;
    public string $nama_pengusul  = '';
    public string $fungsi_terkait = '';
    public string $kode_usulan    = '';
    public string $deskripsi_arsip= '';
    public string $alasan         = '';
    public bool   $showForm      = false;

    // Kajian (untuk Kabag/Sispro)
    public ?int   $kajianId      = null;
    public string $hasil_kajian  = '';
    public string $kode_baru_ditetapkan = '';
    public string $status_kajian = 'disetujui';
    public bool   $showKajian    = false;

    protected $rules = [
        'nama_pengusul'   => 'required|string|max:100',
        'fungsi_terkait'  => 'nullable|string|max:10',
        'kode_usulan'     => 'nullable|string|max:15',
        'deskripsi_arsip' => 'required|string',
        'alasan'          => 'required|string',
    ];

    public function updatingSearch() { $this->resetPage(); }

    public function render()
    {
        $query = Fuka::query();
        if ($this->search)      $query->where(fn($q) => $q->where('no_fuka','like',"%{$this->search}%")->orWhere('pengusul','like',"%{$this->search}%"));
        if ($this->filterStatus) $query->where('status',$this->filterStatus);

        return view('livewire.arsip.fuka-manager', [
            'items'      => $query->latest()->paginate(15),
            'fungsiList' => KodeFungsi::where('is_aktif',true)->orderBy('kode')->get(),
        ])->layout('layouts.app');
    }

    public function openCreate(): void
    {
        $this->reset(['editId','nama_pengusul','fungsi_terkait','kode_usulan','deskripsi_arsip','alasan']);
        $this->nama_pengusul = auth()->user()->name;
        $this->showForm      = true;
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate();
        $noFuka = 'FUKA-' . date('Ym') . '-' . str_pad(Fuka::whereYear('created_at',date('Y'))->whereMonth('created_at',date('m'))->count()+1, 3,'0',STR_PAD_LEFT);
        $fuka = Fuka::create([
            'no_fuka'         => $noFuka,
            'tanggal_pengajuan'=> now()->toDateString(),
            'pengusul'        => $this->nama_pengusul,
            'fungsi_terkait'  => $this->fungsi_terkait ?: null,
            'kode_usulan'     => $this->kode_usulan ?: null,
            'deskripsi_arsip' => $this->deskripsi_arsip,
            'alasan'          => $this->alasan,
            'status'          => 'menunggu',
            'created_by'      => auth()->id(),
        ]);
        AuditLog::catat('create','FUKA',$fuka->id);
        session()->flash('success',"FUKA berhasil diajukan dengan nomor: {$noFuka}");
        $this->showForm = false;
    }

    public function openKajian(int $id): void
    {
        $this->kajianId = $id; $this->reset(['hasil_kajian','kode_baru_ditetapkan']); $this->status_kajian = 'disetujui'; $this->showKajian = true;
    }

    public function simpanKajian(): void
    {
        $this->validate(['hasil_kajian'=>'required|string','status_kajian'=>'required|in:disetujui,ditolak']);
        $fuka = Fuka::findOrFail($this->kajianId);
        $fuka->update([
            'status'                => $this->status_kajian,
            'hasil_kajian'          => $this->hasil_kajian,
            'kode_baru_ditetapkan'  => $this->kode_baru_ditetapkan ?: null,
            'dikaji_oleh'           => auth()->id(),
            'tanggal_keputusan'     => now()->toDateString(),
        ]);
        AuditLog::catat('kajian_fuka','FUKA',$this->kajianId);
        session()->flash('success','Hasil kajian FUKA disimpan.');
        $this->showKajian = false;
    }
}
