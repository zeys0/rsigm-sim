<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PasienPekerjaan extends Model
{
    use SoftDeletes; 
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

    protected $dates = [
        'deleted_at'
    ];

    public function pasien()
    {
        return $this->hasMany('App\Pasien', 'id', 'pekerjaan_id');
    }
}
