<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogIcd9 extends Model
{
    use SoftDeletes;

    protected $table = 'log_icd9';
    protected $fillable = [
        'log_pendaftaran_id',
        'icd9_id',
        'kode_icd9',
        'nama_icd9',
        'is_operasi',
        'log_rekam_medis_cppt_id'
    ];
}
