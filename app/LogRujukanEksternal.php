<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class LogRujukanEksternal extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_rujukan_eksternal';

    protected $fillable = [
        'id',
        'faskes_tujuan',
        'log_pendaftaran_id',
        'datetime',
        'pasien_id',
        'user_id',
        'dokter_id', 
        'information'
    ];

    protected $dates = [
        'datetime',
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

}

