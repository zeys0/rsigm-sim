<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogResep extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_resep';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'log_type',
        'log_table',
        'log_id',
        'dokter_id',
        'keterangan',
        'user_id',
    ];

    protected $hidden = [
        'created_at',
        'deleted_at',
        'updated_at'
    ];

    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'user_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function resep_detail()
    {
        return $this->hasMany('App\LogResepDetail', 'log_resep_id', 'id');
    }

    public function getInformation()
    {
        return $this->belongsTo('App\LogRekamMedis', 'log_pendaftaran_id', 'log_pendaftaran_id')
            ->where('unit_id', 21);
    }
}
