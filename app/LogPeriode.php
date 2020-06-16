<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogPeriode extends Model
{
    use SoftDeletes;
    protected $table = 'log_periode';
    protected $connection = 'mysql';
    protected $fillable = [
        'periode', 'status'
    ];

    public function approval()
    {
        return $this->hasMany('App\LogPeriodeApproval', 'log_periode_id', 'id')->orderBy('tingkat', 'ASC');
    }

    public function laporanKeuangan()
    {
        return $this->hasMany('App\LaporanKeuangan', 'log_periode_id', 'id');
    }
}
