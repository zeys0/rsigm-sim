<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterSpesialisTindakan extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'master_spesialis_tindakan';

    // protected $appends      = ['tindakan'];

    protected $fillable     = [
        'master_spesialis_id',
        'master_tindakan_id',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $hidden       = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function masterTindakan()
    {
        return $this->belongsTo('App\MasterTindakan', 'master_tindakan_id', 'id');
    }

    // public function getTindakanAttribute()
    // {
    //     return $this->masterTindakan;
    // }


}
