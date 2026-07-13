<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogResepRacikanDetail extends Model
{
    protected $table = 'log_resep_racikan_detail';
    protected $connection = 'mysql';
    protected $fillable = [
        'log_resep_detail_id',
        'obat_id',
        'nama_obat',
        'merek',
        'sedian_obat',
        'jumlah',
        'dosis',
        'satuan_id',
        'nama_satuan',
        'harga_jual',
    ];

    public function logResepDetail()
    {
        return $this->belongsTo('App\LogResepDetail', 'log_resep_detail_id');
    }

    public function masterObat()
    {
        return $this->belongsTo('App\MasterObat', 'obat_id', 'id');
    }
}
