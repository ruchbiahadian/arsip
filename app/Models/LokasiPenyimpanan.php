<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class LokasiPenyimpanan extends Model {
    use SoftDeletes;
    protected $table = 'lokasi_penyimpanan';
    protected $fillable = ['kode_cabang_id','tipe','kode_lokasi','nama','kapasitas','is_aktif'];
    protected $casts = ['is_aktif'=>'boolean'];
    public function kodeCabang() { return $this->belongsTo(KodeCabang::class); }
    public function arsipLokasi() { return $this->hasMany(ArsipLokasi::class); }
}
