<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class UsulanPemusnahanDetail extends Model {
    protected $table = 'usulan_pemusnahan_detail';
    protected $fillable = ['usulan_pemusnahan_id','arsip_id','metode_usul','keterangan'];
    public function usulanPemusnahan() { return $this->belongsTo(UsulanPemusnahan::class); }
    public function arsip() { return $this->belongsTo(Arsip::class); }
}
