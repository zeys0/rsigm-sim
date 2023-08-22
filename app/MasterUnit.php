<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MasterUnit extends Model
{
    use SoftDeletes;
    const RADIOLOGI_ID = 1;
    const ORAL_SCREENING_ID = 2;
    const IGD_ID = 7;
    const RAWAT_INAP = 19;

    protected $connection = 'mysql';
    protected $table = 'master_unit';

    protected $fillable = [
        'id',
        'departemen_id',
        'unit',
        'log_type',
        'log_table',
        'tarif_jenis_id',
        'deskripsi',
        'master_form',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $hidden = [
        'deleted_at',
    ];

    public function master_departemen()
    {
        return $this->belongsTo('App\MasterDepartemen', 'departemen_id', 'id');
    }

    public function masterJenisTarif()
    {
        return $this->belongsTo('App\MasterJenisTarif', 'tarif_jenis_id', 'id');
    }
}
