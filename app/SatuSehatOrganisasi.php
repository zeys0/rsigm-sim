<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SatuSehatOrganisasi extends Model
{
    protected $table = 'master_organisasi_satusehat';

    protected $fillable = [
        'nama',
        'organisasi_id',
        'kode_internal',
        'referensi_id',
        'telepon',
        'email',
        'website',
        'tipe'
    ];
}
