<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KetersediaanTempatTidur extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'bpjs_ketersediaantt';

    protected $fillable = [
        'id',
        'kamar_type_id',
        'kode_kelas',
        'nama_kelas',
        'kode_ruang',
        'nama_ruang',
        'kapasitas',
        'tersedia',
        'tersedia_l',
        'tersedia_p',
        'tersedia_lp',
        'updated_at'
    ];

    protected $hidden = [
        'created_at',
        'deleted_at'
    ];
}
