<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class KodeCabang extends Model {
    use SoftDeletes;
    protected $table = 'kode_cabang';
    protected $fillable = ['kode','nama','alamat','telepon','is_aktif','created_by'];
    protected $casts = ['is_aktif'=>'boolean'];
    public function unitKerja() { return $this->hasMany(UnitKerja::class); }
    public function arsip() { return $this->hasMany(Arsip::class); }
    public function lokasiPenyimpanan() { return $this->hasMany(LokasiPenyimpanan::class); }
}
