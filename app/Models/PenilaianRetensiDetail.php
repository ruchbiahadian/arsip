<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PenilaianRetensiDetail extends Model {
    protected $table = 'penilaian_retensi_detail';
    protected $fillable = ['penilaian_retensi_id','arsip_id','rekomendasi','alasan','dinilai_oleh'];
    public function penilaianRetensi() { return $this->belongsTo(PenilaianRetensi::class); }
    public function arsip() { return $this->belongsTo(Arsip::class); }
    public function dinilaiOleh() { return $this->belongsTo(User::class,'dinilai_oleh'); }
}
