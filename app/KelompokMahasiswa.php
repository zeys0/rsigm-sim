<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KelompokMahasiswa extends Model
{
    use SoftDeletes; 
    protected $connection   = 'mysql';
    protected $table        = 'master_kelompok_mahasiswa';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'nama_kelompok_mahasiswa'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $dates = [
        'deleted_at'
    ];

    public function users()
    {
        return $this->hasMany('App\Users', 'id', 'kelompok_mahasiswa_id');
    }
}
