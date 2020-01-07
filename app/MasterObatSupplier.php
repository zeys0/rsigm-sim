<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterObatSupplier extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_obat_supplier';
    protected $softDelete   = true;

    protected $fillable     = [
        'id',
        'nama_supplier',
        'npwp_supplier',
        'alamat_supplier',
        'telepon_supplier',
        'email_supplier'
    ];

    protected $hidden       = [];

    public function master_obat()
    {
        return $this->belongsTo('App\MasterObat', 'id', 'supplier_id');
    }
}
