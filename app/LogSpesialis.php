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

    public function tindakan()
    {
        return $this->hasMany('App\LogTindakan', 'log_id', 'id')->where('log_type', 'Spesialis');
    }

    public function odontogram()
    {
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('log_type', '=', 'Spesialis')
            ->where('keterangan', '=', 'Odontogram')
            ->orderBy('id', 'DESC');
    }

    public function mukosa()
    {
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('log_type', '=', 'Spesialis')
            ->where('keterangan', '=', 'Mukosa')
            ->orderBy('id', 'DESC');
    }

    public function bahan()
    {
        return $this->hasMany('App\LogBahan', 'log_pendaftaran_id', 'id');
    }

    public function resep()
    {
        return $this->belongsTo('App\LogResep', 'id', 'log_id')
            ->where('log_type', '=', 'Spesialis')
            ->where('log_table', '=', 'log_spesialis')
            ->orderBy('id', 'DESC');
    }

    public function billing()
    {
        return $this->belongsTo('App\LogBilling','log_pendaftaran_id','id');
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
