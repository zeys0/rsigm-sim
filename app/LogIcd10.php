<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogIcd10 extends Model
{
    use SoftDeletes;

    protected $table = 'log_icd10';
    protected $fillable = [
        'log_pendaftaran_id',
        'icd10_id',
        'kode_icd10',
        'nama_icd10',
        'tipe_icd10',
        'is_operasi',
        'log_rekam_medis_cppt_id'
    ];
}
