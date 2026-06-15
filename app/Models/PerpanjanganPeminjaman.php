<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PerpanjanganPeminjaman extends Model {
    protected $table = 'perpanjangan_peminjaman';
    protected $fillable = ['log_peminjaman_id','tanggal_pengajuan','tanggal_baru_kembali','alasan','status','diputuskan_oleh','tanggal_keputusan','catatan_keputusan','created_by'];
    protected $casts = ['tanggal_pengajuan'=>'date','tanggal_baru_kembali'=>'date','tanggal_keputusan'=>'date'];
    public function logPeminjaman() { return $this->belongsTo(LogPeminjaman::class); }
    public function diputuskanOleh() { return $this->belongsTo(User::class,'diputuskan_oleh'); }
}
