<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogPendaftaranTemp extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_pendaftaran_temp';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'nomor_pendaftaran',
        'pasien_id',
        'nomor_rm',
        'datetime',
        'user_id',
        'instalasi_id',
        'unit_id',
        'information',
        'referensi_id'  // Digunakan untuk identifikasi ID Transaksi pada Klinik Integrasi (API)
    ];

    protected $hidden = [];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function master_instalasi()
    {
        return $this->belongsTo('App\MasterInstalasi', 'instalasi_id', 'id');
    }
}
