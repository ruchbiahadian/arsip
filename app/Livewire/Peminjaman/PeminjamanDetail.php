<?php

namespace App\Livewire\Peminjaman;

use Livewire\Component;
use App\Models\LogPeminjaman;
use App\Models\PerpanjanganPeminjaman;
use App\Models\Arsip;
use App\Models\Notifikasi;
use App\Models\AuditLog;

class PeminjamanDetail extends Component
{
    public int          $peminjamanId;
    public LogPeminjaman $peminjaman;

    // Pengembalian
    public bool   $showKembali          = false;
    public string $kondisi_kembali      = 'sesuai';
    public string $keterangan_kerusakan = '';

    // Perpanjangan (pengajuan)
    public bool   $showPerpanjang       = false;
    public string $tanggal_baru_kembali = '';
    public string $alasan_perpanjang    = '';

    // Perpanjangan (persetujuan — Kabag)
    public bool   $showApprovalPerpanjang = false;
    public ?int   $perpanjanganId         = null;
    public string $keputusanPerpanjangan  = 'disetujui';
    public string $catatanPerpanjangan    = '';

    public function mount(int $id): void
    {
        $this->peminjamanId = $id;
        $this->load();
    }

    private function load(): void
    {
        $this->peminjaman = LogPeminjaman::with([
            'arsip.tingkatKerahasiaan',
            'peminjam',
            'perpanjangan',
        ])->findOrFail($this->peminjamanId);
    }

    public function render()
    {
        $this->load();
        return view('livewire.peminjaman.peminjaman-detail')->layout('layouts.app');
    }

    // ── Pengembalian ────────────────────────────────────────────────
    public function openKembali(): void
    {
        $this->kondisi_kembali      = 'sesuai';
        $this->keterangan_kerusakan = '';
        $this->showKembali          = true;
    }

    public function simpanKembali(): void
    {
        $this->validate([
            'kondisi_kembali' => 'required|in:sesuai,tidak_lengkap,rusak,hilang',
        ]);

        $this->peminjaman->update([
            'tanggal_kembali_aktual' => now()->toDateString(),
            'status'                 => 'dikembalikan',
            'kondisi_kembali'        => $this->kondisi_kembali,
            'keterangan_kerusakan'   => $this->keterangan_kerusakan ?: null,
        ]);

        // Kembalikan status arsip
        $statusBaru = $this->peminjaman->arsip?->arsipDigital()->count() > 0 ? 'didigitalisasi' : 'aktif';
        $this->peminjaman->arsip?->update(['status' => $statusBaru]);

        // Notifikasi jika rusak
        if ($this->kondisi_kembali !== 'sesuai') {
            Notifikasi::create([
                'user_id'  => auth()->id(),
                'tipe'     => 'peminjaman',
                'judul'    => '⚠ Arsip dikembalikan dalam kondisi ' . $this->kondisi_kembali,
                'pesan'    => "Arsip {$this->peminjaman->arsip?->kode_arsip} dikembalikan: {$this->kondisi_kembali}. Perlu tindak lanjut.",
                'arsip_id' => $this->peminjaman->arsip_id,
            ]);
        }

        AuditLog::catat('return','LogPeminjaman',$this->peminjamanId,[],['kondisi'=>$this->kondisi_kembali]);
        session()->flash('success', 'Pengembalian arsip berhasil dicatat.');
        $this->showKembali = false;
        $this->load();
    }

    // ── Perpanjangan — pengajuan ────────────────────────────────────
    public function openPerpanjang(): void
    {
        $tanggalBaru = \Carbon\Carbon::parse($this->peminjaman->tanggal_wajib_kembali)->addWeekdays(5);
        $this->tanggal_baru_kembali = $tanggalBaru->format('Y-m-d');
        $this->alasan_perpanjang    = '';
        $this->showPerpanjang       = true;
    }

    public function ajukanPerpanjangan(): void
    {
        $this->validate([
            'tanggal_baru_kembali' => 'required|date|after:'.$this->peminjaman->tanggal_wajib_kembali,
            'alasan_perpanjang'    => 'required|string|min:10',
        ], [
            'tanggal_baru_kembali.after' => 'Tanggal baru harus setelah jatuh tempo saat ini.',
        ]);

        // Cek: hanya 1 perpanjangan yang boleh
        $sudahAda = PerpanjanganPeminjaman::where('log_peminjaman_id', $this->peminjamanId)
                                          ->whereIn('status', ['menunggu','disetujui'])
                                          ->exists();
        if ($sudahAda) {
            $this->addError('alasan_perpanjang','Perpanjangan sudah pernah diajukan atau sudah disetujui. Hanya 1 kali perpanjangan diizinkan.');
            return;
        }

        $perp = PerpanjanganPeminjaman::create([
            'log_peminjaman_id'   => $this->peminjamanId,
            'tanggal_pengajuan'   => now()->toDateString(),
            'tanggal_baru_kembali'=> $this->tanggal_baru_kembali,
            'alasan'              => $this->alasan_perpanjang,
            'status'              => 'menunggu',
            'created_by'          => auth()->id(),
        ]);

        AuditLog::catat('perpanjangan_ajukan','LogPeminjaman',$this->peminjamanId);
        session()->flash('success','Permohonan perpanjangan berhasil diajukan. Menunggu persetujuan Kepala Bagian.');
        $this->showPerpanjang = false;
        $this->load();
    }

    // ── Perpanjangan — approval Kabag ───────────────────────────────
    public function openApprovalPerp(int $perpId): void
    {
        $this->perpanjanganId       = $perpId;
        $this->keputusanPerpanjangan= 'disetujui';
        $this->catatanPerpanjangan  = '';
        $this->showApprovalPerpanjang = true;
    }

    public function putuskanPerpanjangan(): void
    {
        $this->validate([
            'keputusanPerpanjangan' => 'required|in:disetujui,ditolak',
        ]);

        $perp = PerpanjanganPeminjaman::findOrFail($this->perpanjanganId);
        $perp->update([
            'status'            => $this->keputusanPerpanjangan,
            'diputuskan_oleh'   => auth()->id(),
            'tanggal_keputusan' => now()->toDateString(),
            'catatan_keputusan' => $this->catatanPerpanjangan ?: null,
        ]);

        if ($this->keputusanPerpanjangan === 'disetujui') {
            // Update tanggal wajib kembali
            $this->peminjaman->update(['tanggal_wajib_kembali' => $perp->tanggal_baru_kembali]);
            session()->flash('success','Perpanjangan disetujui. Tanggal wajib kembali diperbarui.');
        } else {
            session()->flash('success','Perpanjangan ditolak.');
        }

        AuditLog::catat('perpanjangan_putus','LogPeminjaman',$this->peminjamanId,[],['keputusan'=>$this->keputusanPerpanjangan]);
        $this->showApprovalPerpanjang = false;
        $this->load();
    }

    // Helper
    public function getSisaHariAttribute(): int
    {
        return $this->peminjaman->sisa_hari;
    }
}
