<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogStockMovement extends Model
{
    protected $connection = 'mysql';
    protected $table      = 'log_stock_movements';

    protected $fillable = [
        'master_obat_id',
        'nomor_batch',
        'expired_date', 
        'tipe_pergerakan',
        'referensi_id',
        'referensi_type',
        'kuantitas',
        'stock_sebelumnya',
        'stock_setelahnya',
        'notes',
        'created_by'
    ];

    protected $casts = [
        'expired_date' => 'date',
    ];

    public function obat()
    {
        return $this->belongsTo('App\MasterObat', 'master_obat_id', 'id');
    }

    public function referensi()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'created_by', 'id');
    }

    public function scopePerBatch($query, $masterObatId, $nomorBatch, $expiredDate)
    {
        return $query->where('master_obat_id', $masterObatId)
                     ->where('nomor_batch', $nomorBatch)
                     ->where('expired_date', $expiredDate);
    }
    
}