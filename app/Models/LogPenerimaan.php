<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LogPenerimaan extends Model {
    protected $table = 'log_penerimaan';
    protected $fillable = ['no_tta','arsip_id','tanggal_terima','asal_pengirim','jabatan_pengirim','jenis_arsip','judul_dokumen','nama_nasabah','jumlah_lembar','kondisi','keterangan_kondisi','unit_tujuan','petugas_penerima','status_distribusi','tanggal_distribusi','catatan','created_by'];
    protected $casts = ['tanggal_terima'=>'date','tanggal_distribusi'=>'date'];
    public function arsip() { return $this->belongsTo(Arsip::class); }
    public function petugas() { return $this->belongsTo(User::class,'petugas_penerima'); }
    public static function generateNoTTA(): string {
        $year = date('Y'); $month = date('m');
        $last = static::whereYear('created_at',$year)->whereMonth('created_at',$month)->count();
        return sprintf('TTA-%s%s-%04d', $year, $month, $last+1);
    }
}
