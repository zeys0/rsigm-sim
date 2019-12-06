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
        'dokter_id',
        'keterangan',
        'user_id',
        'created_at'
    ];

    protected $hidden = [
        'deleted_at',
        'updated_at'
    ];

    // public function tenaga_medis()
    // {
    //     return $this->hasMany('App\LogOdontogramKaryawan', 'log_odontogram_id', 'id');
    // }

    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'user_id', 'id');
    }
}
