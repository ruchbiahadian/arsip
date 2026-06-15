<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TingkatKerahasiaan extends Model {
    protected $table = 'tingkat_kerahasiaan';
    protected $fillable = ['kode','nama','deskripsi','urutan','is_aktif'];
    protected $casts = ['is_aktif'=>'boolean'];
    public function arsip() { return $this->hasMany(Arsip::class); }
}
