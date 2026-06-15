<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ArsipDigital extends Model {
    use SoftDeletes;
    protected $table = 'arsip_digital';
    protected $fillable = ['arsip_id','nama_file','path_file','mime_type','ukuran_file','jumlah_halaman','resolusi_dpi','mode_warna','hash_sha256','ocr_aktif','status','tanggal_digitalisasi','digitalisasi_oleh','tanggal_verifikasi_hash'];
    protected $casts = ['tanggal_digitalisasi'=>'date','ocr_aktif'=>'boolean'];
    public function arsip() { return $this->belongsTo(Arsip::class); }
    public function qcDigitalisasi() { return $this->hasOne(QcDigitalisasi::class); }
    public function getUkuranFileMbAttribute(): string { return round($this->ukuran_file/1024/1024, 2).' MB'; }
}
