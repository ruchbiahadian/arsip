<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class JraMaster extends Model {
    use SoftDeletes;
    protected $table = 'jra_master';
    protected $fillable = ['kode_sub_fungsi_id','retensi_aktif','retensi_inaktif','nasib_akhir','keterangan','dasar_hukum','is_aktif','created_by'];
    protected $casts = ['is_aktif'=>'boolean'];
    public function kodeSubFungsi() { return $this->belongsTo(KodeSubFungsi::class); }
    public function getTotalRetensiAttribute() { return $this->retensi_aktif + $this->retensi_inaktif; }
    public function getNasibAkhirLabelAttribute() {
        return match($this->nasib_akhir) { 'M'=>'Musnah','P'=>'Permanen','DK'=>'Dinilai Kembali',default=>'-' };
    }
}
