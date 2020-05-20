<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class Pasien extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'pasien';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'nomor_rm',
        'nama',
        'alamat',
        'agama',
        'golongan_darah',
        'tanggal_lahir',
        'kelamin',
        'status_pernikahan',
        'pekerjaan',
        'telp',
        'ktp',
        'sim',
        'passport',
        'alergi',
        'pendidikan_id',
        'pekerjaan_id',
        'kelurahan_id',
        'created_at',
    ];

    protected $hidden = [
        'updated_at',
        'deleted_at',
    ];

    public function logPendaftaran()
    {
        return $this->hasMany('App\LogPendaftaran', 'pasien_id', 'id');
    }

    public function logPendaftaranToday()
    {
        return $this->hasMany('App\LogPendaftaran', 'pasien_id', 'id')
            ->where(DB::raw('LEFT(datetime, 10)'), '=', date('Y-m-d'));
    }

    public function logPendaftaranTmpToday()
    {
        return $this->hasMany('App\LogPendaftaranTmp', 'pasien_id', 'id')
            ->where(DB::raw('LEFT(datetime, 10)'), '=', date('Y-m-d'));
    }

    public function pasien_pendidikan()
    {
        return $this->belongsTo('App\PasienPendidikan', 'pendidikan_id', 'id');
    }

    public function pasien_pekerjaan() 
    {
        return $this->belongsTo('App\PasienPekerjaan', 'pekerjaan_id', 'id');
    }

    public function wilayah_kelurahan()
    {
        return $this->belongsTo('App\WilayahKelurahan', 'kelurahan_id', 'id');
    }
}
