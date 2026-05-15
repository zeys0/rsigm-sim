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
        'golongan_id',
        'rute_id',
        'satuan_id',
        'supplier_id',
        'pabrikan_id',
        'sediaan_id',
        'kode_kfa',
        'merek',
        'dosis',
        'nama_obat',
        'penjamin',
        'harga_jual'
    ];

    protected $hidden       = [];

    protected $casts        = [
        'penjamin' => 'array'
    ];

    public function master_obat_supplier()
    {
        return $this->belongsTo('App\MasterObatSupplier', 'supplier_id', 'id');
    }
    
    public function master_obat_kategori()
    {
        return $this->belongsTo('App\MasterObatKategori', 'kategori_id', 'id');
    }

    public function master_obat_satuan()
    {
        return $this->belongsTo('App\MasterObatSatuan', 'satuan_id', 'id');
    }

    public function master_golongan_obat()
    {
        return $this->belongsTo('App\MasterGolonganObat', 'golongan_id', 'id');
    }

    public function master_rute_pemberian()
    {
        return $this->belongsTo('App\MasterRutePemberian', 'rute_id', 'id');
    }

    public function master_pabrikan()
    {
        return $this->belongsTo('App\MasterPabrikan', 'pabrikan_id', 'id');
    }

    public function master_sediaan()
    {
        return $this->belongsTo('App\MasterObatSediaan', 'sediaan_id', 'id');
    }
}
