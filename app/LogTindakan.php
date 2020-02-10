<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogTindakan extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'log_tindakan';

    protected $fillable = [
        'id',
        'log_type',
        'log_table',
        'log_id',
        'tindakan_id',
        'keterangan',
        'harga',
        'user_id',
        'created_at'
    ];

    public function layanan()
    {
        return $this->belongsTo('App\MasterTindakan', 'tindakan_id', 'id');
    }

    public function tenaga_medis()
    {
        return $this->hasMany('App\LogTindakanKaryawan', 'log_tindakan_id', 'id');
    }

    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'user_id', 'id');
    }
}
