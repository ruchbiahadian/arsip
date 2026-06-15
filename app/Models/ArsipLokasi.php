<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ArsipLokasi extends Model {
    protected $table = 'arsip_lokasi';
    protected $fillable = ['arsip_id','lokasi_penyimpanan_id','no_box','no_rak','tanggal_masuk','tanggal_keluar','is_aktif','created_by'];
    protected $casts = ['tanggal_masuk'=>'date','tanggal_keluar'=>'date','is_aktif'=>'boolean'];
    public function arsip() { return $this->belongsTo(Arsip::class); }
    public function lokasi() { return $this->belongsTo(LokasiPenyimpanan::class,'lokasi_penyimpanan_id'); }
}
