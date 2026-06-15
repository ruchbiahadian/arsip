<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class UnitKerja extends Model {
    use SoftDeletes;
    protected $table = 'unit_kerja';
    protected $fillable = ['kode_cabang_id','kode','nama','is_aktif','created_by'];
    protected $casts = ['is_aktif'=>'boolean'];
    public function kodeCabang() { return $this->belongsTo(KodeCabang::class); }
    public function arsip() { return $this->hasMany(Arsip::class); }
}
