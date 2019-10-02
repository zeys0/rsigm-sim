<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RiwayatPasien extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'riwayat_pasien';
    protected $softDelete   = true;

    protected $fillable     = [
        'id',
        'log_pendaftaran_id',
        'pasien_id',
        'nomor_rm',
        'log_type',
        'log_table',
        'log_id',
        'nomor_referensi',
        'datetime'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }
}
