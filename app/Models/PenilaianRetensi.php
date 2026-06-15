<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PenilaianRetensi extends Model {
    protected $table = 'penilaian_retensi';
    protected $fillable = ['no_penilaian','tanggal_penilaian','tahun_pemantauan','deskripsi','status','created_by'];
    protected $casts = ['tanggal_penilaian'=>'date'];
    public function detail() { return $this->hasMany(PenilaianRetensiDetail::class); }
    public function creator() { return $this->belongsTo(User::class,'created_by'); }
}
