<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogRawatInap extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_rawat_inap';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'datetime',
        'user_id',
        'dokter_id',
        'pasien_id',
        'information',
        'status',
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
