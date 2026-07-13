<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterObatSatuan extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_obat_satuan';

    protected $fillable     = [
        'id',
        'kode_satuan',
        'nama_satuan',
    ];

    protected $hidden       = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function masterObat()
    {
        return $this->belongsTo('App\MasterObat', 'id', 'satuan_id');
    }
}

