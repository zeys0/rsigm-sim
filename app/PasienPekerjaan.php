<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PasienPekerjaan extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'pasien_pekerjaan';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'pekerjaan'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function pasien()
    {
        return $this->hasMany('App\Pasien', 'id', 'pekerjaan_id');
    }
}
