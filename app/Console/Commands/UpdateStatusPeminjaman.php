<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LogPeminjaman;
use App\Models\Notifikasi;
use App\Models\User;

class UpdateStatusPeminjaman extends Command
{
    protected $signature   = 'arsip:update-peminjaman';
    protected $description = 'Auto-update status terlambat dan kirim reminder H-1 jatuh tempo';

    public function handle(): void
    {
        // 1. Update status terlambat
        $terlambat = LogPeminjaman::where('status','dipinjam')
                                  ->where('tanggal_wajib_kembali','<',now()->toDateString())
                                  ->get();

        foreach ($terlambat as $p) {
            $p->update(['status' => 'terlambat']);
            $this->line("  ⚠ Terlambat: {$p->no_pa} — {$p->nama_peminjam}");
        }
        $this->info("Marked {$terlambat->count()} peminjaman as terlambat.");

        // 2. Kirim notifikasi H-1
        $besok = now()->addDay()->toDateString();
        $jatuhTempo = LogPeminjaman::where('status','dipinjam')
                                    ->whereDate('tanggal_wajib_kembali', $besok)
                                    ->with('arsip')
                                    ->get();

        foreach ($jatuhTempo as $p) {
            // Notifikasi ke peminjam
            Notifikasi::firstOrCreate(
                [
                    'user_id'  => $p->peminjam_id,
                    'tipe'     => 'peminjaman',
                    'judul'    => "⏰ Pengingat: Arsip harus dikembalikan besok",
                ],
                [
                    'pesan'    => "Arsip {$p->arsip?->kode_arsip} — {$p->arsip?->judul} wajib dikembalikan pada {$p->tanggal_wajib_kembali}.",
                    'url_aksi' => route('arsip.peminjaman.detail', $p->id),
                    'arsip_id' => $p->arsip_id,
                ]
            );
            $this->line("  📬 Reminder H-1 ke: {$p->nama_peminjam} — {$p->no_pa}");
        }
        $this->info("Sent {$jatuhTempo->count()} H-1 reminders.");

        // 3. Eskalasi: sudah terlambat >3 HK, kirim ke Kabag
        $eskalasi = LogPeminjaman::where('status','terlambat')
                                  ->where('tanggal_wajib_kembali','<',now()->subWeekdays(3)->toDateString())
                                  ->get();

        if ($eskalasi->count() > 0) {
            // Notifikasi ke semua Kabag
            $kabagList = User::role('kabag_sispro')->get();
            foreach ($kabagList as $kabag) {
                Notifikasi::create([
                    'user_id' => $kabag->id,
                    'tipe'    => 'peminjaman',
                    'judul'   => "⚠ Eskalasi: {$eskalasi->count()} arsip terlambat >3 hari kerja",
                    'pesan'   => "Terdapat {$eskalasi->count()} arsip yang belum dikembalikan lebih dari 3 hari kerja. Perlu tindak lanjut segera.",
                ]);
            }
            $this->warn("Escalated {$eskalasi->count()} items to Kabag.");
        }

        $this->info('✅ Update peminjaman selesai.');
    }
}
