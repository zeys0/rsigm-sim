<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogRujukanInternalIcd10 extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_rujukan_internal_icd10';

    protected $fillable = [
        'id',
        'log_rujukan_internal_id',
        'icd10_id',
        'kode_icd10',
        'nama_icd10',
        'tipe_icd10'
    ];

    public function logRujukanInternal()
    {
        return $this->belongsTo('App\LogRujukanInternal', 'log_rujukan_internal_id', 'id');
    }
}
