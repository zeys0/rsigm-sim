<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogPembelian extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_pembelian';

    protected $fillable     = [
        'nomor_invoice',
        'tanggal_pembelian',
        'tanggal_jatuh_tempo',
        'jenis_pembayaran',
        'supplier_id',
        'total_nilai',
        'created_by'
    ];

    // Relasi ke detail pembelian
    public function detail()
    {
        return $this->hasMany('App\LogPembelianDetail', 'pembelian_id', 'id');
    }

    // Relasi ke supplier
    public function supplier()
    {
        return $this->belongsTo('App\MasterObatSupplier', 'supplier_id', 'id');
    }

    // Relasi ke user yang input
    public function user()
    {
        return $this->belongsTo('App\User', 'created_by', 'id');
    }
}
