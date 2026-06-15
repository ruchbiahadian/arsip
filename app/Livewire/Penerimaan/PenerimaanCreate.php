<?php
namespace App\Livewire\Penerimaan;

use Livewire\Component;
use App\Models\LogPenerimaan;
use App\Models\Arsip;
use App\Models\AuditLog;

class PenerimaanCreate extends Component
{
    // No TTA (auto)
    public string $no_tta = '';

    // Data penerimaan
    public string $tanggal_terima     = '';
    public string $asal_pengirim      = '';
    public string $jabatan_pengirim   = '';
    public string $jenis_arsip        = 'lainnya';
    public string $judul_dokumen      = '';
    public string $nama_nasabah       = '';
    public string $jumlah_lembar      = '';
    public string $kondisi            = 'baik';
    public string $keterangan_kondisi = '';
    public string $unit_tujuan        = '';
    public string $status_distribusi  = 'menunggu';
    public string $catatan            = '';

    // Link ke arsip existing
    public string $arsipSearch        = '';
    public ?int   $linked_arsip_id    = null;
    public string $linked_arsip_label = '';
    public bool   $showArsipSearch    = false;
    public array  $arsipResults       = [];

    // Flag: buat arsip baru setelah penerimaan
    public bool   $buatArsipBaru      = false;

    protected $rules = [
        'tanggal_terima'   => 'required|date',
        'asal_pengirim'    => 'required|string|max:100',
        'jabatan_pengirim' => 'nullable|string|max:100',
        'jenis_arsip'      => 'required|string',
        'judul_dokumen'    => 'required|string|max:255',
        'nama_nasabah'     => 'nullable|string|max:100',
        'jumlah_lembar'    => 'nullable|integer|min:1',
        'kondisi'          => 'required|in:baik,kurang_baik,tidak_lengkap,rusak',
        'keterangan_kondisi' => 'nullable|string',
        'unit_tujuan'      => 'nullable|string|max:100',
        'status_distribusi'=> 'required|in:menunggu,sudah_distribusi,ditahan',
        'catatan'          => 'nullable|string',
    ];

    protected $messages = [
        'tanggal_terima.required' => 'Tanggal terima wajib diisi.',
        'asal_pengirim.required'  => 'Nama pengirim wajib diisi.',
        'judul_dokumen.required'  => 'Judul/nama dokumen wajib diisi.',
    ];

    public function mount(): void
    {
        $this->tanggal_terima = date('Y-m-d');
        $this->no_tta         = LogPenerimaan::generateNoTTA();
    }

    public function updatedArsipSearch(): void
    {
        if (strlen($this->arsipSearch) >= 3) {
            $this->arsipResults = Arsip::where(fn($q) =>
                $q->where('kode_arsip', 'like', "%{$this->arsipSearch}%")
                  ->orWhere('judul',    'like', "%{$this->arsipSearch}%")
                  ->orWhere('no_register','like',"%{$this->arsipSearch}%")
            )->limit(8)->get(['id','kode_arsip','judul'])->toArray();
        } else {
            $this->arsipResults = [];
        }
    }

    public function selectArsip(int $id, string $kode, string $judul): void
    {
        $this->linked_arsip_id    = $id;
        $this->linked_arsip_label = "{$kode} — {$judul}";
        $this->arsipSearch        = '';
        $this->arsipResults       = [];
        $this->showArsipSearch    = false;

        // Auto-fill judul dari arsip yang dipilih
        if (!$this->judul_dokumen) {
            $this->judul_dokumen = $judul;
        }
    }

    public function clearArsipLink(): void
    {
        $this->linked_arsip_id    = null;
        $this->linked_arsip_label = '';
    }

    public function save(): void
    {
        $this->validate();

        $penerimaan = LogPenerimaan::create([
            'no_tta'              => $this->no_tta,
            'arsip_id'            => $this->linked_arsip_id,
            'tanggal_terima'      => $this->tanggal_terima,
            'asal_pengirim'       => $this->asal_pengirim,
            'jabatan_pengirim'    => $this->jabatan_pengirim ?: null,
            'jenis_arsip'         => $this->jenis_arsip,
            'judul_dokumen'       => $this->judul_dokumen,
            'nama_nasabah'        => $this->nama_nasabah ?: null,
            'jumlah_lembar'       => $this->jumlah_lembar ?: null,
            'kondisi'             => $this->kondisi,
            'keterangan_kondisi'  => $this->keterangan_kondisi ?: null,
            'unit_tujuan'         => $this->unit_tujuan ?: null,
            'petugas_penerima'    => auth()->id(),
            'status_distribusi'   => $this->status_distribusi,
            'tanggal_distribusi'  => $this->status_distribusi === 'sudah_distribusi' ? $this->tanggal_terima : null,
            'catatan'             => $this->catatan ?: null,
            'created_by'          => auth()->id(),
        ]);

        AuditLog::catat('create','LogPenerimaan',$penerimaan->id,[],
            ['no_tta'=>$this->no_tta,'judul'=>$this->judul_dokumen]);

        session()->flash('success', "Penerimaan arsip berhasil dicatat — {$this->no_tta}");

        // Redirect ke form buat arsip baru jika perlu
        if ($this->buatArsipBaru) {
            $this->redirect(route('arsip.create'));
        } else {
            $this->redirect(route('arsip.penerimaan'));
        }
    }
}
