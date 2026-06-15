<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = ['name','email','password','unit_kerja_id','is_aktif','last_login_at'];
    protected $hidden   = ['password','remember_token'];
    protected $casts    = ['email_verified_at'=>'datetime','password'=>'hashed','is_aktif'=>'boolean','last_login_at'=>'datetime'];

    public function unitKerja()  { return $this->belongsTo(UnitKerja::class); }
    public function notifikasi() { return $this->hasMany(Notifikasi::class); }
    public function notifikasiBelumDibaca() { return $this->hasMany(Notifikasi::class)->where('is_dibaca',false); }

    public function getRoleNamaAttribute(): string {
        $role = $this->roles->first();
        return match($role?->name) {
            'direksi'      => 'Direksi',
            'kabag_sispro' => 'Kabag Sispro',
            'petugas_arsip'=> 'Petugas Arsip',
            'it_admin'     => 'IT Admin',
            'pegawai'      => 'Pegawai',
            default        => $role?->name ?? '-'
        };
    }
}
