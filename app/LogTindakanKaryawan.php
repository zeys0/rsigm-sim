<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class LogTindakanKaryawan extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'log_tindakan_karyawan';

    protected $fillable = [
        'id',
        'log_tindakan_id',
        'karyawan_id',
        'sebagai',
        'total_jasa_medis',
        'jasa_medis_pr',
        'jasa_medis_rp',
        'pph_pr',
        'pph_rp'
    ];

    public function tindakan()
    {
        return $this->belongsTo('App\LogTindakan', 'log_tindakan_id', 'id');
    }

    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'karyawan_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo('App\Users', 'karyawan_id', 'id');
    }
}
