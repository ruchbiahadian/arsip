<?php

namespace App\Livewire\Retensi;

use Livewire\Component;
use App\Models\PenilaianRetensi;
use App\Models\PenilaianRetensiDetail;
use App\Models\Arsip;
use App\Models\AuditLog;
use Carbon\Carbon;

class PenilaianDetail extends Component
{
    public int  $penilaianId;
    public PenilaianRetensi $penilaian;

    // Editing rekomendasi per arsip
    public array  $rekomendasi   = [];  // [detail_id => 'musnah'|'permanen'|'perpanjang']
    public array  $alasan        = [];  // [detail_id => string]
    public array  $perpanjangThn = [];  // [detail_id => int] tahun tambahan jika perpanjang

    // Approval
    public bool   $showApprove   = false;
    public string $catatanApprove= '';
    public string $keputusan     = 'setujui'; // setujui | tolak

    public function mount(int $id): void
    {
        $this->penilaianId = $id;
        $this->penilaian   = PenilaianRetensi::with(['detail.arsip.jraMaster','detail.arsip.kodeSubFungsi'])->findOrFail($id);

        // Prefill rekomendasi yang sudah ada
        foreach ($this->penilaian->detail as $d) {
            $this->rekomendasi[$d->id]   = $d->rekomendasi ?? '';
            $this->alasan[$d->id]        = $d->alasan ?? '';
            $this->perpanjangThn[$d->id] = 5;
        }
    }

    public function render()
    {
        $this->penilaian = PenilaianRetensi::with(['detail.arsip.jraMaster','detail.arsip.kodeSubFungsi'])->findOrFail($this->penilaianId);
        return view('livewire.retensi.penilaian-detail')->layout('layouts.app');
    }

    // ── Petugas Arsip: simpan rekomendasi ──────────────────────────
    public function simpanRekomendasi(): void
    {
        if ($this->penilaian->status !== 'draft') {
            session()->flash('error','Penilaian ini sudah tidak dalam status draft.'); return;
        }

        foreach ($this->penilaian->detail as $detail) {
            $rek = $this->rekomendasi[$detail->id] ?? null;
            if ($rek) {
                $detail->update([
                    'rekomendasi'    => $rek,
                    'alasan'         => $this->alasan[$detail->id] ?? null,
                    'dinilai_oleh'   => auth()->id(),
                ]);
            }
        }

        // Cek apakah semua sudah diisi
        $belumDiisi = $this->penilaian->detail()->whereNull('rekomendasi')->count();
        if ($belumDiisi === 0) {
            $this->penilaian->update(['status' => 'proses']);
            AuditLog::catat('submit_rekomendasi','PenilaianRetensi',$this->penilaianId);
            session()->flash('success','Semua rekomendasi tersimpan. Penilaian dikirim ke Kepala Bagian untuk review.');
        } else {
            session()->flash('success',"Rekomendasi disimpan. Masih ada {$belumDiisi} arsip yang belum diisi.");
        }
        $this->mount($this->penilaianId);
    }

    // ── Kabag/Direksi: buka modal approval ─────────────────────────
    public function openApproval(): void
    {
        $this->catatanApprove = '';
        $this->keputusan      = 'setujui';
        $this->showApprove    = true;
    }

    // ── Kabag: review penilaian ────────────────────────────────────
    public function reviewKabag(): void
    {
        if (!in_array($this->penilaian->status,['proses'])) {
            session()->flash('error','Status penilaian tidak sesuai untuk aksi ini.'); return;
        }
        if (!auth()->user()->hasRole(['kabag_sispro'])) {
            session()->flash('error','Hanya Kepala Bagian Sispro yang dapat melakukan review ini.'); return;
        }

        if ($this->keputusan === 'setujui') {
            // Kirim ke Direksi — status tetap 'proses' tapi catat approval Kabag
            $this->penilaian->update(['status' => 'proses']);
            AuditLog::catat('review_kabag','PenilaianRetensi',$this->penilaianId,[],['keputusan'=>'disetujui_kabag','catatan'=>$this->catatanApprove]);
            session()->flash('success','Penilaian disetujui Kabag. Menunggu persetujuan Direksi.');
        } else {
            $this->penilaian->update(['status' => 'draft']);
            AuditLog::catat('review_kabag','PenilaianRetensi',$this->penilaianId,[],['keputusan'=>'dikembalikan','catatan'=>$this->catatanApprove]);
            session()->flash('success','Penilaian dikembalikan ke Petugas Arsip untuk diperbaiki.');
        }
        $this->showApprove = false;
        $this->mount($this->penilaianId);
    }

    // ── Direksi: final approval — terapkan ke status arsip ─────────
    public function finalApproval(): void
    {
        if (!in_array($this->penilaian->status,['proses'])) {
            session()->flash('error','Status penilaian tidak sesuai.'); return;
        }
        if (!auth()->user()->hasRole(['direksi','kabag_sispro'])) {
            session()->flash('error','Tidak memiliki wewenang untuk aksi ini.'); return;
        }

        if ($this->keputusan === 'setujui') {
            // Terapkan rekomendasi ke status arsip
            foreach ($this->penilaian->detail as $detail) {
                if (!$detail->rekomendasi) continue;

                $arsip = Arsip::find($detail->arsip_id);
                if (!$arsip) continue;

                match($detail->rekomendasi) {
                    'musnah'     => $arsip->update(['status' => 'menunggu_musnah']),
                    'permanen'   => $arsip->update(['status' => 'permanen']),
                    'perpanjang' => $arsip->update([
                        'akhir_retensi_inaktif' => Carbon::parse($arsip->akhir_retensi_inaktif)
                                                         ->addYears($this->perpanjangThn[$detail->id] ?? 5),
                    ]),
                    default => null,
                };
            }

            $this->penilaian->update(['status' => 'selesai']);
            AuditLog::catat('final_approval','PenilaianRetensi',$this->penilaianId,[],['status'=>'selesai','catatan'=>$this->catatanApprove]);
            session()->flash('success','Penilaian retensi FINAL disetujui. Status arsip telah diperbarui sesuai rekomendasi.');
        } else {
            $this->penilaian->update(['status' => 'draft']);
            AuditLog::catat('final_approval','PenilaianRetensi',$this->penilaianId,[],['keputusan'=>'ditolak','catatan'=>$this->catatanApprove]);
            session()->flash('success','Penilaian ditolak dan dikembalikan ke status draft.');
        }

        $this->showApprove = false;
        $this->mount($this->penilaianId);
    }

    // Helper: progress penilaian
    public function getProgressAttribute(): array
    {
        $total = $this->penilaian->detail->count();
        $diisi = $this->penilaian->detail->whereNotNull('rekomendasi')->count();
        return ['total'=>$total,'diisi'=>$diisi,'persen'=>$total>0?round($diisi/$total*100):0];
    }
}
