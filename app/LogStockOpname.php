<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogStockOpname extends Model
{
    protected $connection = 'mysql';
    protected $table      = 'log_stock_opname';

    protected $fillable = [
        'master_obat_id',
        'nomor_batch',
        'expired_date',
        'alasan_penyesuaian',
        'notes',
        'created_by'
    ];

    public function obat()
    {
        return $this->belongsTo('App\MasterObat', 'master_obat_id', 'id');
    }

    public function stockMovements()
    {
        return $this->morphMany('App\LogStockMovement', 'referensi');
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'created_by', 'id');
    }
}
