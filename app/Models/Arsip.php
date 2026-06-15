<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Arsip extends Model {
    use SoftDeletes;
    protected $table = 'arsip';
    protected $fillable = [
        'kode_arsip','kode_sub_fungsi_id','kode_cabang_id','unit_kerja_id','jra_master_id',
        'tingkat_kerahasiaan_id','judul','deskripsi','tahun_arsip','nomor_urut',
        'is_pembiayaan','no_register','no_kontrak','no_cif','nama_nasabah',
        'tanggal_dibuat','tanggal_mulai_retensi','akhir_retensi_aktif','akhir_retensi_inaktif',
        'status','catatan','created_by','updated_by'
    ];
    protected $casts = [
        'is_pembiayaan'=>'boolean',
        'tanggal_dibuat'=>'date',
        'tanggal_mulai_retensi'=>'date',
        'akhir_retensi_aktif'=>'date',
        'akhir_retensi_inaktif'=>'date',
    ];
    public function kodeSubFungsi()        { return $this->belongsTo(KodeSubFungsi::class); }
    public function kodeCabang()           { return $this->belongsTo(KodeCabang::class); }
    public function unitKerja()            { return $this->belongsTo(UnitKerja::class); }
    public function jraMaster()            { return $this->belongsTo(JraMaster::class); }
    public function tingkatKerahasiaan()   { return $this->belongsTo(TingkatKerahasiaan::class); }
    public function lokasiAktif()          { return $this->hasOne(ArsipLokasi::class)->where('is_aktif',true); }
    public function logPeminjaman()        { return $this->hasMany(LogPeminjaman::class); }
    public function arsipDigital()         { return $this->hasMany(ArsipDigital::class); }
    public function creator()              { return $this->belongsTo(User::class,'created_by'); }

    public function getSisaHariRetensiAttribute(): ?int {
        if (!$this->akhir_retensi_inaktif) return null;
        return now()->diffInDays($this->akhir_retensi_inaktif, false);
    }
    public function getFlagRetensiAttribute(): string {
        $sisa = $this->sisa_hari_retensi;
        if ($sisa === null) return 'normal';
        if ($sisa < 0) return 'melewati_batas';
        if ($sisa <= 180) return 'mendekati_batas';
        return 'normal';
    }
    public function getStatusLabelAttribute(): string {
        return match($this->status) {
            'aktif'=>'Aktif','inaktif'=>'Inaktif','dipinjam'=>'Dipinjam',
            'didigitalisasi'=>'Didigitalisasi','menunggu_musnah'=>'Menunggu Musnah',
            'permanen'=>'Permanen','musnah'=>'Musnah', default=>$this->status
        };
    }

    /** Generate kode arsip otomatis (non-pembiayaan) */
    public static function generateKode(string $kf, string $ks, string $kc, int $tahun): string {
        $prefix = "{$kf}.{$ks}.{$kc}-{$tahun}-";
        $last = static::where('kode_arsip','like',"{$prefix}%")->orderByDesc('nomor_urut')->first();
        $next = $last ? ($last->nomor_urut + 1) : 1;
        return $prefix . str_pad($next, 3, '0', STR_PAD_LEFT);
    }
}
