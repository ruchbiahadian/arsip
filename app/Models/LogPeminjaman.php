<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LogPeminjaman extends Model {
    protected $table = 'log_peminjaman';
    protected $fillable = ['no_pa','arsip_id','peminjam_id','nama_peminjam','jabatan_peminjam','nik_peminjam','unit_kerja_peminjam','keperluan','jenis_akses','tanggal_pinjam','tanggal_wajib_kembali','tanggal_kembali_aktual','status','kondisi_kembali','keterangan_kerusakan','disetujui_oleh','created_by'];
    protected $casts = ['tanggal_pinjam'=>'date','tanggal_wajib_kembali'=>'date','tanggal_kembali_aktual'=>'date'];
    public function arsip() { return $this->belongsTo(Arsip::class); }
    public function peminjam() { return $this->belongsTo(User::class,'peminjam_id'); }
    public function getSisaHariAttribute(): int { return now()->diffInDays($this->tanggal_wajib_kembali, false); }
    public function getIsTerlambatAttribute(): bool { return $this->status==='dipinjam' && now()->isAfter($this->tanggal_wajib_kembali); }
    public static function generateNoPa(): string {
        $year = date('Y'); $month = date('m');
        $last = static::whereYear('created_at',$year)->whereMonth('created_at',$month)->count();
        return sprintf('PA-%s%s-%04d', $year, $month, $last+1);
    }
}
