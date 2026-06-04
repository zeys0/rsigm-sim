<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogFarmasiRacikanDetail extends Model
{
    use SoftDeletes;
    
    protected $table = 'log_farmasi_racikan_detail';
    protected $connection = 'mysql';
    protected $fillable = [
        'log_farmasi_detail_id',
        'tipe',
        'obat_id',
        'nama_obat',
        'merek',
        'sedian_obat',
        'nomor_batch',
        'expired_date',
        'jumlah',
        'dosis',
        'satuan_id',
        'nama_satuan',
        'harga_jual',
        'log_stock_movement_id'
    ];

    public function logFarmasiDetail()
    {
        return $this->belongsTo('App\LogFarmasiDetail');
    }

    public function masterObat()
    {
        return $this->belongsTo('App\MasterObat', 'obat_id', 'id');
    }

    public function logStockMovement()
    {
        return $this->belongsTo('App\LogStockMovement');
    }
}