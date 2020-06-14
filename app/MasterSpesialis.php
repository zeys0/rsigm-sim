<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterSpesialis extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_spesialis';

    protected $fillable     = [
        'id',
        'kode',
        'nama',
        'keterangan',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $hidden       = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function masterSpesialisTindakan()
    {
        return $this->hasMany('App\MasterSpesialisTindakan', 'master_spesialis_id', 'id');
    }

}
