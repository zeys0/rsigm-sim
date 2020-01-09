<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterObat extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_obat';
    protected $softDelete   = true;

    protected $fillable     = [
        'id',
        'kategori_id',
        'satuan_id',
        'supplier_id',
        'nama_obat',
        'harga_jual'
    ];

    protected $hidden       = [];

    public function master_obat_supplier()
    {
        return $this->belongsTo('App\MasterObatSupplier', 'supplier_id', 'id');
    }
}
