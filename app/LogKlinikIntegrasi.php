<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogKlinikIntegrasi extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_klinik_integrasi';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'unit_id',
        'tanggal',
        'user_id',
        'mahasiswa_id',
        'supervisor_id',
        'pasien_id',
        'ok1',
        'tanggal_ok1',
        'ok2',
        'tanggal_ok2',
        'information',
        'status',
        'created_at'
    ];

    protected $hidden = [
        'deleted_at',
        'updated_at'
    ];

    public function unit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'supervisor_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function tindakan() 
    {
        return $this->hasMany('App\LogTindakan', 'log_id', 'id')->where('log_type', 'Klinik Integrasi');
    }

}
