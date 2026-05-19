<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogIgd extends Model
{ 

    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'log_igd';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'igd_type',
        'form_type',
        'datetime',
        'user_id',
        'dokter_id',
        'pasien_id',
        'keluhan_utama',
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

    public function rekamMedis()
    {
        return $this->hasOne('App\LogRekamMedis', 'referensi_id', 'id')
            ->where('referensi_tabel', 'log_igd');
    }

    public function tindakan()
    {
        return $this->hasManyThrough(
            'App\LogTindakan', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_igd');
    }

    public function odontogram()
    {
        return $this->hasManyThrough(
            'App\LogOdontogram', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_igd')
         ->where('log_odontogram.keterangan', 'Odontogram')
         ->orderBy('log_odontogram.id', 'DESC');
    }

    public function mukosa()
    {
        return $this->hasManyThrough(
            'App\LogOdontogram', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_igd')
         ->where('log_odontogram.keterangan', 'Mukosa')
         ->orderBy('log_odontogram.id', 'DESC');
    }

    public function resep()
    {
        return $this->hasManyThrough(
            'App\LogResep', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_igd')
         ->orderBy('log_resep.id', 'DESC');
    }
    
}
