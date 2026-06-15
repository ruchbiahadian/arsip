<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BeritaAcaraPemusnahan extends Model {
    protected $table = 'berita_acara_pemusnahan';
    protected $fillable = ['no_ba','usulan_pemusnahan_id','tipe','tanggal_pelaksanaan','lokasi_pelaksanaan','metode_pemusnahan','jumlah_arsip','keterangan','path_dokumen','created_by'];
    protected $casts = ['tanggal_pelaksanaan'=>'date'];
    public function usulanPemusnahan() { return $this->belongsTo(UsulanPemusnahan::class); }
    public function creator() { return $this->belongsTo(User::class,'created_by'); }
}
