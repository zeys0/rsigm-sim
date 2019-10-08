<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogRadiologi extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_radiologi';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'tanggal',
        'user_id',
        'dokter_id',
        'pasien_id',
        'keluhan_utama',
        'information',
        'status_igd',
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }
}

