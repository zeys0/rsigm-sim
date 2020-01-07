<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterObatSatuan extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_obat_satuan';

    protected $fillable     = [
        'id',
        'nama_satuan',
    ];

    protected $hidden       = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function master_obat()
    {
        return $this->belongsTo('App\MasterObat', 'id', 'satuan_id');
    }
}
