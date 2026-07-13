<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogPembelianDetail extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_pembelian_detail';

    protected $fillable     = [
        'pembelian_id',
        'master_obat_id',
        'nomor_batch',
        'expired_date',
        'jumlah',
        'harga_beli',
        'notes'
    ];

    protected $casts = [
        'expired_date' => 'date'
    ];

    // Relasi ke embelian
    public function pembelian()
    {
        return $this->belongsTo('App\LogPembelian', 'pembelian_id', 'id');
    }

    // Relasi ke master obat
    public function obat()
    {
        return $this->belongsTo('App\MasterObat', 'master_obat_id', 'id');
    }

    // Relasi ke stock movements (one to many)
    public function stockMovements()
    {
        return $this->morphMany('App\LogStockMovement', 'referensi');
    }

    // Accessor subtotal (jumlah * harga_beli)
    public function getSubtotalAttribute()
    {
        return $this->jumlah * $this->harga_beli;
    }
}
