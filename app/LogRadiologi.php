<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class LogRadiologi extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_radiologi';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'datetime',
        'user_id',
        'dokter_id',
        'pasien_id',
        'keluhan_utama',
        'information',
        'teknik_radiologi_id',
        'status',
        'pasien_type'
    ];

    protected $dates = [
        'datetime',
    ];

    protected $appends = ['tipe_pasien'];

    public function pasien()
    {
        if ($this->tipe_pasien == 'pasien_luar') {
            return $this->belongsTo('App\MasterPasienLuar', 'pasien_id', 'id');
        } else {
            return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
        }
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function teknik_radiologi()
    {
        return $this->belongsTo('App\MasterTindakan', 'teknik_radiologi_id', 'id');
    }

    public function getDatetime()
    {
        return $this->datetime->format('d M Y');
    }

    public function getTipePasienAttribute()
    {
        return $this->pasien_type;
    }
}

