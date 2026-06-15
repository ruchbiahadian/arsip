<?php

namespace App\Livewire\Pemusnahan;

use Livewire\Component;
use App\Models\UsulanPemusnahan;
use App\Models\BeritaAcaraPemusnahan;
use App\Models\Arsip;
use App\Models\AuditLog;
use App\Services\PemusnahanService;

class UsulanDetail extends Component
{
    public int             $usulanId;
    public UsulanPemusnahan $usulan;

    // Modal: Approval
    public bool   $showApproval    = false;
    public string $keputusan       = 'disetujui';
    public string $catatanApproval = '';

    // Modal: Pelaksanaan Pemusnahan
    public bool   $showPelaksanaan     = false;
    public string $tanggal_pelaksanaan = '';
    public string $lokasi_pelaksanaan  = '';
    public string $metode_pemusnahan   = 'shredding';
    public string $keterangan_ba       = '';

    // Modal: Preview BA
    public bool   $showPreviewBA = false;
    public ?int   $baId          = null;

    public function mount(int $id): void
    {
        $this->usulanId = $id;
        $this->load();
        $this->tanggal_pelaksanaan = now()->toDateString();
    }

    private function load(): void
    {
        $this->usulan = UsulanPemusnahan::with([
            'detail.arsip.kodeSubFungsi',
            'detail.arsip.kodeCabang',
            'detail.arsip.jraMaster',
            'beritaAcara',
        ])->findOrFail($this->usulanId);
    }

    public function render()
    {
        $this->load();
        return view('livewire.pemusnahan.usulan-detail')->layout('layouts.app');
    }

    // ── Step 1: Ajukan ke Kabag ──────────────────────────────────
    public function ajukan(): void
    {
        if ($this->usulan->status !== 'draft') return;
        $this->usulan->update(['status'=>'diajukan']);
        AuditLog::catat('ajukan_pemusnahan','UsulanPemusnahan',$this->usulanId);
        session()->flash('success','Usulan pemusnahan diajukan ke Kepala Bagian Sispro.');
        $this->load();
    }

    // ── Step 2: Review Kabag / Approval Direksi ──────────────────
    public function openApproval(): void
    {
        $this->keputusan       = 'disetujui';
        $this->catatanApproval = '';
        $this->showApproval    = true;
    }

    public function simpanApproval(): void
    {
        $this->validate(['keputusan'=>'required|in:disetujui,ditolak']);

        if ($this->keputusan === 'disetujui') {
            $statusBaru = auth()->user()->hasRole('direksi') ? 'disetujui' : 'diajukan';
            // Untuk Kabag, tetap 'diajukan' tapi tandai sudah di-review
            // Untuk Direksi, langsung 'disetujui'
            if (auth()->user()->hasRole('direksi')) {
                $this->usulan->update([
                    'status'              => 'disetujui',
                    'tanggal_persetujuan' => now()->toDateString(),
                    'disetujui_oleh'      => auth()->id(),
                    'catatan_persetujuan' => $this->catatanApproval ?: null,
                ]);
                session()->flash('success','Usulan pemusnahan DISETUJUI oleh Direksi. Siap untuk pelaksanaan.');
            } else {
                // Kabag meneruskan ke Direksi
                $this->usulan->update(['status'=>'diajukan']);
                session()->flash('success','Review Kabag selesai. Meneruskan ke Direksi untuk persetujuan final.');
            }
        } else {
            $this->usulan->update(['status'=>'draft','catatan_persetujuan'=>$this->catatanApproval]);
            session()->flash('success','Usulan dikembalikan ke draft.');
        }

        $this->showApproval = false;
        AuditLog::catat('approval_pemusnahan','UsulanPemusnahan',$this->usulanId,[],['keputusan'=>$this->keputusan]);
        $this->load();
    }

    // ── Step 3: Catat Pelaksanaan + Generate BA ──────────────────
    public function openPelaksanaan(): void
    {
        $this->tanggal_pelaksanaan = now()->toDateString();
        $this->showPelaksanaan     = true;
    }

    public function simpanPelaksanaan(): void
    {
        $this->validate([
            'tanggal_pelaksanaan' => 'required|date',
            'lokasi_pelaksanaan'  => 'required|string|max:150',
            'metode_pemusnahan'   => 'required|in:shredding,pulping,pembakaran,secure_delete,degaussing,hancur_fisik',
        ]);

        if ($this->usulan->status !== 'disetujui') {
            session()->flash('error','Usulan harus disetujui Direksi sebelum pelaksanaan.'); return;
        }

        // Generate nomor BA
        $noBA = 'BA-MUSNAH-'.date('Y').'-'.str_pad(BeritaAcaraPemusnahan::whereYear('created_at',date('Y'))->count()+1,3,'0',STR_PAD_LEFT);

        $ba = BeritaAcaraPemusnahan::create([
            'no_ba'                  => $noBA,
            'usulan_pemusnahan_id'   => $this->usulanId,
            'tipe'                   => PemusnahanService::getTipeBA($this->metode_pemusnahan),
            'tanggal_pelaksanaan'    => $this->tanggal_pelaksanaan,
            'lokasi_pelaksanaan'     => $this->lokasi_pelaksanaan,
            'metode_pemusnahan'      => $this->metode_pemusnahan,
            'jumlah_arsip'           => $this->usulan->detail->count(),
            'keterangan'             => $this->keterangan_ba ?: null,
            'created_by'             => auth()->id(),
        ]);

        // Update status arsip → musnah
        $arsipIds = $this->usulan->detail->pluck('arsip_id');
        Arsip::whereIn('id',$arsipIds)->update(['status'=>'musnah']);

        // Update status usulan → terlaksana
        $this->usulan->update(['status'=>'terlaksana']);

        AuditLog::catat('pelaksanaan_pemusnahan','BeritaAcaraPemusnahan',$ba->id,[],['no_ba'=>$noBA,'jumlah'=>$arsipIds->count()]);

        $this->showPelaksanaan = false;
        $this->baId            = $ba->id;
        $this->load();

        session()->flash('success',"Pelaksanaan pemusnahan selesai. Berita Acara {$noBA} berhasil dibuat.");
    }

    public function downloadBA(int $id): mixed
    {
        return PemusnahanService::generateBAResponse($id);
    }
}
