<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogResepDetail extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_resep_detail';

    protected $fillable = [
        'id',
        'log_resep_id',
        'obat_id',
        'nama_obat',
        'satuan_id',
        'nama_satuan',
        'dosis',
        'jumlah',
        'aturan_pakai',
        'cara_pemberian',
        'waktu_pemberian',
        'harga_jual',
        'etiket',
        'keterangan',
        'merek',
        'sedian_obat'
    ];
    
    protected $hidden = [
        'created_at',
        'deleted_at',
        'updated_at'
    ];

    public function log_resep()
    {
        return $this->belongsTo('App\LogResep', 'log_resep_id', 'id');
    }

    public function master_obat()
    {
        return $this->belongsTo('App\MasterObat', 'obat_id', 'id');
    }

    public function master_satuan()
    {
        return $this->belongsTo('App\MasterObatSatuan', 'satuan_id', 'id');
    }
}
