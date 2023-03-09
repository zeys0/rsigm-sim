<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterTindakan extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'master_tindakan';
    protected $softDelete   = true;

    protected $fillable     = [
        'id',
        'type',
        'tindakan',
        'kode_tindakan',
        'master_unit_id',
        'harga',
        'tipe',
        'simbol_odontogram',
        'anastesi',
        'tindakan_khusus',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $hidden       = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function selectMasterTarif()
    {
        return $this->belongsTo('App\MasterTarif', 'id', 'tindakan_id');
    }

    public function masterTarif()
    {
        return $this->hasMany('App\MasterTarif', 'tindakan_id', 'id');
    }
}
