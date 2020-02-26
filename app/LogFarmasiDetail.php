<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogFarmasiDetail extends Model
{
    use SoftDeletes;
    protected $table = 'log_farmasi_detail';
    protected $connection = 'mysql';
    protected $fillable = [
        'log_farmasi_id',
        'obat_id',
        'nama_obat',
        'dosis',
        'jumlah',
        'cara_pemberian',
        'waktu_pemberian',
        'harga_jual'
    ];

    public function logFarmasi()
    {
        return $this->belongsTo('App\LogFarmasi');
    }
}
