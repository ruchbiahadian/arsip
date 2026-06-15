<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Fuka extends Model {
    protected $table = 'fuka';
    protected $fillable = ['no_fuka','tanggal_pengajuan','unit_kerja_id','pengusul','deskripsi_arsip','fungsi_terkait','kode_usulan','alasan','status','hasil_kajian','kode_baru_ditetapkan','dikaji_oleh','tanggal_keputusan','created_by'];
    protected $casts = ['tanggal_pengajuan'=>'date','tanggal_keputusan'=>'date'];
    public function unitKerja() { return $this->belongsTo(UnitKerja::class); }
    public function dikajiOleh() { return $this->belongsTo(User::class,'dikaji_oleh'); }
    public function creator() { return $this->belongsTo(User::class,'created_by'); }
}
