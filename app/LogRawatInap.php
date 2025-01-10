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
        'kamar_id',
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

    public function kamar()
    {
        return $this->belongsTo('App\Kamar', 'kamar_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function riwayatPasien()
    {
        return $this->belongsTo('App\RiwayatPasien', 'id', 'log_id')
            ->where('log_type', 'Rawat Inap');
    }

    public function rawat_inap_layanan()
    {
        // return $this->hasMany('App\LogRawatInapLayanan', 'log_rawat_inap_id', 'id');
        return $this->hasMany('App\LogTindakan', 'log_id', 'id')->where('log_type', 'Rawat Inap');
    }
}
