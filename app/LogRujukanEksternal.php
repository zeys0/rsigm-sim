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
        'datetime',
        'pasien_id',
        'user_id',
        'information'
    ];

    protected $dates = [
        'datetime',
    ];

    // public function pasien()
    // {
    //     return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    // }

    // public function dokter()
    // {
    //     return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    // }

    // public function pendaftaran()
    // {
    //     return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    // }

    // public function teknikRadiologi()
    // {
    //     return $this->belongsTo('App\MasterTeknikRadiologi', 'teknik_radiologi_id', 'id');
    // }

    // public function getDatetime()
    // {
    //     return $this->datetime->format('d M Y');
    // }
}

