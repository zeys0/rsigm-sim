<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterObatKategori extends Model
{
    protected $connection = 'mysql';
    protected $table = 'master_obat_kategori';

    protected $fillable = [
        'id',
        'nama_kategori',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function masterObat()
    {
        return $this->belongsTo('App\MasterObat', 'id', 'kategori_id');
    }
}
