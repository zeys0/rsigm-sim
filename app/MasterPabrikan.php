<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterPabrikan extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'master_pabrikan';

    protected $fillable = [
        'kode_pabrikan',
        'nama_pabrikan',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function masterObat()
    {
        return $this->hasMany('App\MasterObat', 'pabrikan_id', 'id');
    }
}

