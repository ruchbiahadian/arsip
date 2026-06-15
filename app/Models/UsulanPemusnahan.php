<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class UsulanPemusnahan extends Model {
    protected $table = 'usulan_pemusnahan';
    protected $fillable = ['no_usulan','tanggal_usulan','deskripsi','status','tanggal_persetujuan','disetujui_oleh','catatan_persetujuan','created_by'];
    protected $casts = ['tanggal_usulan'=>'date','tanggal_persetujuan'=>'date'];
    public function detail() { return $this->hasMany(UsulanPemusnahanDetail::class); }
    public function beritaAcara() { return $this->hasOne(BeritaAcaraPemusnahan::class); }
    public function creator() { return $this->belongsTo(User::class,'created_by'); }
}
