<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterPasienLuar extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'master_pasien_luar';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'nama',
        'kelamin',
        'tanggal_lahir',
        'alamat',
        'telepon',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $dates = [
        'deleted_at',
    ];
}
