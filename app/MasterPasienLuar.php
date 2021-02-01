<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterPasienLuar extends Model
{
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

    protected $hidden = [
        'deleted_at',
    ];
}
