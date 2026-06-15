<?php

namespace App\Livewire\Peminjaman;

use Livewire\Component;
use App\Models\LogPeminjaman;
use App\Models\Arsip;
use App\Models\AuditLog;
use App\Models\Notifikasi;

class PeminjamanCreate extends Component
{
    public string $no_pa             = '';

    // Arsip selection
    public string $arsipSearch       = '';
    public array  $arsipResults      = [];
    public ?int   $arsip_id          = null;
    public string $arsipKode         = '';
    public string $arsipJudul        = '';
    public string $arsipStatus       = '';
    public string $arsipKerahasiaan  = '';

    // Peminjam
    public string $nama_peminjam     = '';
    public string $jabatan_peminjam  = '';
    public string $nik_peminjam      = '';
    public string $unit_kerja_peminjam = '';

    // Peminjaman
    public string $keperluan         = '';
    public string $jenis_akses       = 'fisik';
    public string $tanggal_pinjam    = '';
    public string $tanggal_wajib_kembali = '';
    public string $jangkaWaktuLabel  = '';

    // Warning flags
    public bool   $arsipSedangDipinjam = false;
    public bool   $arsipRahasia        = false;
    public string $warningMsg          = '';

    protected $rules = [
        'arsip_id'              => 'required|exists:arsip,id',
        'nama_peminjam'         => 'required|string|max:100',
        'jabatan_peminjam'      => 'nullable|string|max:100',
        'nik_peminjam'          => 'nullable|string|max:20',
        'unit_kerja_peminjam'   => 'nullable|string|max:100',
        'keperluan'             => 'required|string',
        'jenis_akses'           => 'required|in:fisik,digital,keduanya',
        'tanggal_pinjam'        => 'required|date',
        'tanggal_wajib_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
    ];

    protected $messages = [
        'arsip_id.required'             => 'Arsip wajib dipilih.',
        'tanggal_wajib_kembali.after_or_equal' => 'Tanggal wajib kembali tidak boleh sebelum tanggal pinjam.',
        'nama_peminjam.required'        => 'Nama peminjam wajib diisi.',
        'keperluan.required'            => 'Uraian keperluan wajib diisi.',
    ];

    public function mount(): void
    {
        $this->no_pa           = LogPeminjaman::generateNoPa();
        $this->tanggal_pinjam  = date('Y-m-d');

        // Pre-fill dari user login
        $user = auth()->user();
        $this->nama_peminjam         = $user->name;
        $this->nik_peminjam          = $user->nik ?? '';
        $this->unit_kerja_peminjam   = $user->unitKerja?->nama ?? '';

        $this->hitungJatuhTempo();
    }

    public function updatedArsipSearch(): void
    {
        if (strlen($this->arsipSearch) >= 2) {
            $this->arsipResults = Arsip::with('tingkatKerahasiaan')
                ->where(fn($q) =>
                    $q->where('kode_arsip',  'like', "%{$this->arsipSearch}%")
                      ->orWhere('judul',     'like', "%{$this->arsipSearch}%")
                      ->orWhere('no_register','like',"%{$this->arsipSearch}%")
                )
                ->limit(8)
                ->get(['id','kode_arsip','judul','status','tingkat_kerahasiaan_id'])
                ->toArray();
        } else {
            $this->arsipResults = [];
        }
    }

    public function selectArsip(int $id): void
    {
        $arsip = Arsip::with(['tingkatKerahasiaan','logPeminjaman' => fn($q) => $q->where('status','dipinjam')])->findOrFail($id);

        $this->arsip_id          = $id;
        $this->arsipKode         = $arsip->kode_arsip;
        $this->arsipJudul        = $arsip->judul;
        $this->arsipStatus       = $arsip->status;
        $this->arsipKerahasiaan  = $arsip->tingkatKerahasiaan?->kode ?? 'B';
        $this->arsipSearch       = '';
        $this->arsipResults      = [];

        // Check: sedang dipinjam?
        $this->arsipSedangDipinjam = $arsip->logPeminjaman->count() > 0;

        // Check: rahasia?
        $this->arsipRahasia = in_array($arsip->tingkatKerahasiaan?->kode, ['R', 'SR']);

        // Build warning
        $warnings = [];
        if ($this->arsipSedangDipinjam) $warnings[] = '⚠️ Arsip ini sedang dipinjam oleh pihak lain.';
        if ($this->arsipRahasia)         $warnings[] = '🔒 Arsip Rahasia — memerlukan persetujuan Kepala Bagian.';
        if ($arsip->status === 'menunggu_musnah') $warnings[] = '🗑 Arsip ini sedang menunggu pemusnahan.';
        $this->warningMsg = implode(' ', $warnings);

        $this->hitungJatuhTempo();
    }

    public function clearArsip(): void
    {
        $this->arsip_id           = null;
        $this->arsipKode          = '';
        $this->arsipJudul         = '';
        $this->arsipStatus        = '';
        $this->arsipKerahasiaan   = '';
        $this->arsipSedangDipinjam= false;
        $this->arsipRahasia       = false;
        $this->warningMsg         = '';
    }

    public function updatedJenisAkses(): void    { $this->hitungJatuhTempo(); }
    public function updatedTanggalPinjam(): void { $this->hitungJatuhTempo(); }

    private function hitungJatuhTempo(): void
    {
        $tgl = $this->tanggal_pinjam ?: date('Y-m-d');
        $base = \Carbon\Carbon::parse($tgl);

        // Sesuai SOP: Aktif=5HK, Inaktif=3HK, Rahasia=1HK, Digital=hari itu
        if ($this->jenis_akses === 'digital') {
            $this->tanggal_wajib_kembali = $tgl;
            $this->jangkaWaktuLabel      = 'Akses digital: hari yang sama';
        } elseif ($this->arsipRahasia) {
            $this->tanggal_wajib_kembali = $this->addHariKerja($base, 1)->format('Y-m-d');
            $this->jangkaWaktuLabel      = 'Arsip Rahasia: maks. 1 hari kerja';
        } elseif ($this->arsipStatus === 'inaktif') {
            $this->tanggal_wajib_kembali = $this->addHariKerja($base, 3)->format('Y-m-d');
            $this->jangkaWaktuLabel      = 'Arsip Inaktif: maks. 3 hari kerja';
        } else {
            $this->tanggal_wajib_kembali = $this->addHariKerja($base, 5)->format('Y-m-d');
            $this->jangkaWaktuLabel      = 'Arsip Aktif: maks. 5 hari kerja';
        }
    }

    private function addHariKerja(\Carbon\Carbon $date, int $days): \Carbon\Carbon
    {
        $d = $date->copy(); $added = 0;
        while ($added < $days) {
            $d->addDay();
            if (!$d->isWeekend()) $added++;
        }
        return $d;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->arsipSedangDipinjam) {
            $this->addError('arsip_id', 'Arsip sedang dipinjam oleh pihak lain — tidak dapat dipinjam ganda.');
            return;
        }

        $pinjam = LogPeminjaman::create([
            'no_pa'                  => $this->no_pa,
            'arsip_id'               => $this->arsip_id,
            'peminjam_id'            => auth()->id(),
            'nama_peminjam'          => $this->nama_peminjam,
            'jabatan_peminjam'       => $this->jabatan_peminjam ?: null,
            'nik_peminjam'           => $this->nik_peminjam ?: null,
            'unit_kerja_peminjam'    => $this->unit_kerja_peminjam ?: null,
            'keperluan'              => $this->keperluan,
            'jenis_akses'            => $this->jenis_akses,
            'tanggal_pinjam'         => $this->tanggal_pinjam,
            'tanggal_wajib_kembali'  => $this->tanggal_wajib_kembali,
            'status'                 => 'dipinjam',
            'created_by'             => auth()->id(),
        ]);

        // Update status arsip
        Arsip::find($this->arsip_id)?->update(['status' => 'dipinjam']);

        // Notifikasi ke Petugas Arsip
        Notifikasi::create([
            'user_id'  => auth()->id(),
            'tipe'     => 'peminjaman',
            'judul'    => "Peminjaman Arsip — {$this->no_pa}",
            'pesan'    => "{$this->nama_peminjam} meminjam arsip {$this->arsipKode}. Wajib kembali: {$this->tanggal_wajib_kembali}",
            'arsip_id' => $this->arsip_id,
        ]);

        AuditLog::catat('create','LogPeminjaman',$pinjam->id,[],['no_pa'=>$this->no_pa,'arsip'=>$this->arsipKode]);
        session()->flash('success', "Peminjaman {$this->no_pa} berhasil dicatat.");
        $this->redirect(route('arsip.peminjaman'));
    }
}
