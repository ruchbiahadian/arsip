<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QcDigitalisasi extends Model {
    protected $table = 'qc_digitalisasi';
    protected $fillable = ['no_form_qd','arsip_digital_id','nama_batch','jumlah_file_batch','tanggal_qc','petugas_qc','qc_kelengkapan_halaman','qc_keterbacaan_teks','qc_orientasi_halaman','qc_area_scan_lengkap','qc_kualitas_warna','qc_kesesuaian_asli','qc_integritas_file','qc_penamaan_file','qc_metadata_lengkap','hasil_qc','catatan_qc','tanggal_perbaikan','disetujui_kabag'];
    protected $casts = ['tanggal_qc'=>'date','tanggal_perbaikan'=>'date','qc_kelengkapan_halaman'=>'boolean','qc_keterbacaan_teks'=>'boolean','qc_orientasi_halaman'=>'boolean','qc_area_scan_lengkap'=>'boolean','qc_kualitas_warna'=>'boolean','qc_kesesuaian_asli'=>'boolean','qc_integritas_file'=>'boolean','qc_penamaan_file'=>'boolean','qc_metadata_lengkap'=>'boolean'];
    public function arsipDigital() { return $this->belongsTo(ArsipDigital::class); }
}
