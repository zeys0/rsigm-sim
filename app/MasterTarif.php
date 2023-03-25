<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterTarif extends Model
{
    protected $connection = 'mysql';
    protected $table = 'master_tarif';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'tindakan_id',
        'tarif_jenis_id',
        'fixed_cost',
        'variable_cost',
        'dsc_cost',
        'lab_cost',
        'total_cost',
        'laba',
        'harga_jual',
        'jasa_medis',
        'jasmed_dokter_bedah',
        'jasmed_dokter_anastesi',
        'jasmed_perawat_anastesi',
        'tarif',
        'tarif_pembulatan'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function jenisTarif()
    {
        return $this->belongsTo('App\MasterJenisTarif', 'tarif_jenis_id', 'id');
    }

    public function masterTindakan()
    {
        return $this->belongsTo('App\MasterTindakan', 'tindakan_id', 'id');
    }
}
