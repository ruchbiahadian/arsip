<?php
// ── app/Models/KodeFungsi.php ──────────────────────────────────
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class KodeFungsi extends Model {
    use SoftDeletes;
    protected $table = 'kode_fungsi';
    protected $fillable = ['kode','nama','deskripsi','is_aktif','created_by'];
    protected $casts = ['is_aktif'=>'boolean'];
    public function subFungsi() { return $this->hasMany(KodeSubFungsi::class); }
    public function subFungsiAktif() { return $this->hasMany(KodeSubFungsi::class)->where('is_aktif',true); }
}
