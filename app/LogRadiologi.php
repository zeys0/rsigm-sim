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
        'tarif_jenis_id',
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

    public function rekamMedis()
    {
        return $this->hasOne('App\LogRekamMedis', 'referensi_id', 'id')
            ->where('referensi_tabel', 'log_radiologi');
    }

    public function teknik_radiologi()
    {
        return $this->belongsTo('App\MasterTindakan', 'teknik_radiologi_id', 'id');
    }

    public function radiologiImages()
    {
        return $this->hasMany('App\RadiologiImage', 'log_radiologi_id', 'id');
    }

    public function getDatetime()
    {
        return $this->datetime->format('d M Y');
    }

}

