<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogOdontogram extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_odontogram';

    protected $fillable = [
        'id',
        'log_type',
        'log_table',
        'log_id',
        'pasien_id',
        'dokter_id',
        'keterangan',
        'form_id',
        'user_id',
        'created_at'
    ];

    protected $hidden = [
        'deleted_at',
        'updated_at'
    ];

    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'user_id', 'id');
    }

    public function odontogram_detail()
    {
        return $this->hasMany('App\LogOdontogramDetail', 'log_odontogram_id', 'id');
    }
}
