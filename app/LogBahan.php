<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogBahan extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_bahan';
    
    protected $fillable = [
        'id',
        'log_type',
        'log_table',
        'log_id',
        'dokter_id',
        'kode_bahan',
        'nama_bahan',
        'harga_beli',
        'harga_pokok',
        'harga_jual',
        'jumlah_bahan',
        'user_id'
    ];
    
    protected $hidden = [
        'created_at',
        'deleted_at',
        'updated_at'
    ];


    public function karyawan()
    {
        return $this->belongsTo('App\Karyawan', 'user_id', 'id');
    }

    public function log_spesialis()
    {
        return $this->belongsTo('App\LogSpesialis', 'log_id', 'id');
    }

}
