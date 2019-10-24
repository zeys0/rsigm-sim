<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DefaultTerapiGigi extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'default_terapi_gigi';
    // protected $softDelete   = true;

    protected $fillable = [
        'idterapi_gigi',
        'kode_terapi',
        'nama_terapi',
        'catatan'
    ];

    protected $hidden = [

    ];
}
