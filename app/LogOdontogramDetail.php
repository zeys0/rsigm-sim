<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogOdontogramDetail extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_odontogram_detail';

    protected $fillable = [
        'id',
        'log_odontogram_id',
        'posisi_gigi',
        'diagnosa_id',
        'kode_diagnosa',
        'diagnosa',
        'tindakan_id',
        'kode_tindakan',
        'tindakan',
        'keterangan_odontogram_detail',
        'simbol_odontogram',
        'is_dbn', // Dalam Batas Normal
        'created_at'
    ];

    protected $hidden = [
        'deleted_at',
        'updated_at'
    ];

    public function log_odontogram()
    {
        return $this->belongsTo('App\LogOdontogram', 'log_odontogram_id', 'id');
    }

    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'user_id', 'id');
    }
}
