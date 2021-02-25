<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterPasienLuar extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'master_pasien_luar';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'nama',
        'kelamin',
        'tanggal_lahir',
        'alamat',
        'telepon',
        'created_at',
        'updated_at',
        'deleted_at',
        'ktp'
    ];

    protected $dates = [
        'deleted_at',
    ];

    public function logPendaftaran()
    {
        return $this->hasMany('App\LogPendaftaran', 'pasien_id', 'id');
    }

    public function logPendaftaranToday()
    {
        return $this->hasMany('App\LogPendaftaranTemp', 'pasien_id', 'id')
            ->where(DB::raw('LEFT(datetime, 10)'), '=', date('Y-m-d'))
            ->where('nomor_rm', '<>', '');
    }
}
