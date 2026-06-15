<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class KodeSubFungsi extends Model {
    use SoftDeletes;
    protected $table = 'kode_sub_fungsi';
    protected $fillable = ['kode_fungsi_id','kode','nama','cakupan_arsip','is_aktif','created_by'];
    protected $casts = ['is_aktif'=>'boolean'];
    public function kodeFungsi() { return $this->belongsTo(KodeFungsi::class); }
    public function jraMaster() { return $this->hasOne(JraMaster::class); }
    public function arsip() { return $this->hasMany(Arsip::class); }
}
