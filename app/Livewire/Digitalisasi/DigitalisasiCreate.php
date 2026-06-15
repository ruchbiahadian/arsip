<?php

namespace App\Livewire\Digitalisasi;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Arsip;
use App\Models\ArsipDigital;
use App\Models\AuditLog;
use App\Services\DigitalisasiService;

class DigitalisasiCreate extends Component
{
    use WithFileUploads;

    // Arsip search
    public string $arsipSearch    = '';
    public array  $arsipResults   = [];
    public ?int   $arsip_id       = null;
    public string $arsipKode      = '';
    public string $arsipJudul     = '';

    // Upload
    public $filePdf               = null;     // UploadedFile
    public string $namaFileCustom = '';
    public string $namaFileAuto   = '';

    // Metadata scan
    public string $tanggal_digitalisasi = '';
    public string $mode_warna           = 'grayscale';
    public string $resolusi_dpi         = '300';
    public string $jumlah_halaman       = '';
    public bool   $ocr_aktif            = false;

    // Batch
    public string $nama_batch           = '';

    // Processing state
    public bool   $isUploading          = false;
    public string $uploadMsg            = '';

    protected $rules = [
        'arsip_id'             => 'required|exists:arsip,id',
        'filePdf'              => 'required|file|mimes:pdf|max:10240', // max 10MB
        'tanggal_digitalisasi' => 'required|date',
        'mode_warna'           => 'required|in:grayscale,warna,hitam_putih',
        'resolusi_dpi'         => 'required|in:300,600',
        'jumlah_halaman'       => 'nullable|integer|min:1',
    ];

    protected $messages = [
        'filePdf.required'  => 'File PDF wajib diupload.',
        'filePdf.mimes'     => 'File harus berformat PDF.',
        'filePdf.max'       => 'Ukuran file maksimal 10 MB.',
        'arsip_id.required' => 'Arsip wajib dipilih.',
    ];

    public function mount(): void
    {
        $this->tanggal_digitalisasi = date('Y-m-d');
    }

    public function updatedArsipSearch(): void
    {
        if (strlen($this->arsipSearch) >= 2) {
            $this->arsipResults = Arsip::where(fn($q) =>
                $q->where('kode_arsip','like',"%{$this->arsipSearch}%")
                  ->orWhere('judul','like',"%{$this->arsipSearch}%")
            )->limit(8)->get(['id','kode_arsip','judul','is_pembiayaan','no_register','nama_nasabah'])->toArray();
        } else {
            $this->arsipResults = [];
        }
    }

    public function selectArsip(int $id): void
    {
        $arsip              = Arsip::findOrFail($id);
        $this->arsip_id     = $id;
        $this->arsipKode    = $arsip->kode_arsip;
        $this->arsipJudul   = $arsip->judul;
        $this->arsipSearch  = '';
        $this->arsipResults = [];
        $this->namaFileAuto = DigitalisasiService::generateNamaFile($arsip);
        $this->namaFileCustom = '';
    }

    public function clearArsip(): void
    {
        $this->arsip_id     = null;
        $this->arsipKode    = '';
        $this->arsipJudul   = '';
        $this->namaFileAuto = '';
    }

    public function updatedFilePdf(): void
    {
        // Preview nama file saat dipilih
        if ($this->filePdf) {
            $this->uploadMsg = '✅ File dipilih: '.$this->filePdf->getClientOriginalName().' ('.round($this->filePdf->getSize()/1024/1024,2).' MB)';
        }
    }

    public function save(): void
    {
        $this->validate();

        $namaFinal = $this->namaFileCustom ?: $this->namaFileAuto;
        if (!str_ends_with(strtolower($namaFinal), '.pdf')) $namaFinal .= '.pdf';

        // Simpan file + hitung hash
        $fileInfo = DigitalisasiService::simpanFile($this->filePdf, $namaFinal);

        $arsipDigital = ArsipDigital::create([
            'arsip_id'            => $this->arsip_id,
            'nama_file'           => $namaFinal,
            'path_file'           => $fileInfo['path_file'],
            'mime_type'           => $fileInfo['mime_type'],
            'ukuran_file'         => $fileInfo['ukuran_file'],
            'hash_sha256'         => $fileInfo['hash_sha256'],
            'jumlah_halaman'      => $this->jumlah_halaman ?: null,
            'resolusi_dpi'        => (int)$this->resolusi_dpi,
            'mode_warna'          => $this->mode_warna,
            'ocr_aktif'           => $this->ocr_aktif,
            'status'              => 'staging',
            'tanggal_digitalisasi'=> $this->tanggal_digitalisasi,
            'digitalisasi_oleh'   => auth()->id(),
        ]);

        AuditLog::catat('upload','ArsipDigital',$arsipDigital->id,[],['file'=>$namaFinal,'arsip'=>$this->arsipKode]);
        session()->flash('success', "File berhasil diupload ke staging. Lanjutkan dengan proses QC.");
        $this->redirect(route('arsip.digitalisasi.qc', $arsipDigital->id));
    }
}
