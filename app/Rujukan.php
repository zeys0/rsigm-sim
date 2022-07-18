<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Rujukan extends Model
{
    protected $connection = 'mysql';
    protected $table = 'rujukan';

    protected $fillable = [
        'id',
        'riwayat_pasien_asal_type',
        'dokter_asal_id',
        'riwayat_pasien_rujukan_type',
        'riwayat_pasien_asal_id',
        'riwayat_pasien_rujukan_id',
        'dokter_id',
        'description',
        'created_by'
    ];

    public function riwayat_pasien_asal()
    {
        return $this->belongsTo('App\RiwayatPasien', 'riwayat_pasien_asal_id', 'id');
    }

    public function riwayat_pasien_rujukan()
    {
        return $this->belongsTo('App\RiwayatPasien', 'riwayat_pasien_rujukan_id', 'id');
    }

    public function dokter_asal()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_asal_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function created_by()
    {
        return $this->belongsTo('App\Karyawan', 'created_by', 'id');
    }
}
