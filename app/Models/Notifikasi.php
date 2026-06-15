<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Notifikasi extends Model {
    protected $table = 'notifikasi';
    protected $fillable = ['user_id','tipe','judul','pesan','url_aksi','is_dibaca','dibaca_at','arsip_id'];
    protected $casts = ['is_dibaca'=>'boolean','dibaca_at'=>'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function arsip() { return $this->belongsTo(Arsip::class); }
    public function tandaiDibaca(): void { $this->update(['is_dibaca'=>true,'dibaca_at'=>now()]); }
}
