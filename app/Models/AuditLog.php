<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AuditLog extends Model {
    protected $table = 'audit_log';
    public $timestamps = false;
    protected $fillable = ['user_id','nama_user','aksi','model','model_id','data_lama','data_baru','ip_address','user_agent','created_at'];
    protected $casts = ['data_lama'=>'array','data_baru'=>'array','created_at'=>'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public static function catat(string $aksi, ?string $model=null, ?int $modelId=null, array $dataLama=[], array $dataBaru=[]): void {
        static::create([
            'user_id'=>auth()->id(),'nama_user'=>auth()->user()?->name,
            'aksi'=>$aksi,'model'=>$model,'model_id'=>$modelId,
            'data_lama'=>$dataLama?:null,'data_baru'=>$dataBaru?:null,
            'ip_address'=>request()->ip(),'user_agent'=>request()->userAgent(),
            'created_at'=>now(),
        ]);
    }
}
