<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogSpesialis extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'log_spesialis';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'unit_id',
        'log_pendaftaran_id',
        'datetime',
        'user_id',
        'dokter_id',
        'pasien_id',
        'information',
        'status',
        'pasien_type'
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

    public function unit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

    public function rekamMedis()
    {
        return $this->hasOne('App\LogRekamMedis', 'referensi_id', 'id')
            ->where('referensi_tabel', 'log_spesialis');
    }

    public function tindakan()
    {
        return $this->hasManyThrough(
            'App\LogTindakan', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_spesialis');
    }

    public function odontogram()
    {
        return $this->hasManyThrough(
            'App\LogOdontogram', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_spesialis')
         ->where('log_odontogram.keterangan', 'Odontogram')
         ->orderBy('log_odontogram.id', 'DESC');
    }

    public function mukosa()
    {
        return $this->hasManyThrough(
            'App\LogOdontogram', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_spesialis')
         ->where('log_odontogram.keterangan', 'Mukosa')
         ->orderBy('log_odontogram.id', 'DESC');
    }

    public function bahan()
    {
        return $this->hasMany('App\LogBahan', 'log_pendaftaran_id', 'id');
    }

    public function resep()
    {
        return $this->hasManyThrough(
            'App\LogResep', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_spesialis')
         ->orderBy('log_resep.id', 'DESC');
    }

    public function billing()
    {
        return $this->belongsTo('App\LogBilling','id','log_pendaftaran_id');
    }

    public function getIcd10()
    {
        return $this->hasMany('App\LogIcd10', 'log_pendaftaran_id','log_pendaftaran_id');
    }

    public function getIcd9()
    {
        return $this->hasMany('App\LogIcd9', 'log_pendaftaran_id','log_pendaftaran_id');
    }

}
