<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogPeriodeApproval extends Model
{
    use SoftDeletes;
    protected $table = 'log_periode_approval';
    protected $connection = 'mysql';
    protected $fillable = [
        'log_periode_id',
        'jabatan',
        'tingkat',
        'karyawan_id',
        'keterangan',
        'status_approve'
    ];

    public function periode()
    {
        return $this->belongsTo('App\LogPeriode', 'log_periode_id', 'id');
    }

    public function karyawan()
    {
        return $this->belongsTo('App\Users', 'karyawan_id', 'id');
    }

    public function getNamaKaryawanAttribute()
    {
        return (isset($this->karyawan->name)) ? $this->karyawan->name : 'Belum ada data';
    }
}
