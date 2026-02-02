<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class LogRekamMedisCppt extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'log_rekam_medis_cppt';
    protected $appends = ['info'];

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'log_rekam_medis_id',
        'user_id',
        'dokter_id',
        'tipe',
        'datetime',
        'information',
        'is_default',
        'is_verified',
        'verified_at',
        'verified_by'
    ];


    public function getInfoAttribute()
    {
        return json_decode($this->attributes['information'], true);
    }

    public function dokter()
    {
        return $this->belongsTo('App\User', 'dokter_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'user_id', 'id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo('App\User', 'verified_by', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function rekamMedis()
    {
        return $this->belongsTo('App\LogRekamMedis', 'log_rekam_medis', 'id');
    }

    public function logIcd9()
    {
        return $this->hasMany('App\LogIcd9', 'log_rekam_medis_cppt_id', 'id');
    }

    public function logIcd10()
    {
        return $this->hasMany('App\LogIcd10', 'log_rekam_medis_cppt_id', 'id');
    }
}
