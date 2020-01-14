<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class PasienPendidikan extends Model
{
    use SoftDeletes;

    protected $connection   = 'mysql';
    protected $table        = 'pasien_pendidikan';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'pendidikan'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $dates = [
        'deleted_at'
    ];

    public function pasien()
    {
        return $this->hasMany('App\Pasien', 'id', 'pendidikan_id');
    }
}
