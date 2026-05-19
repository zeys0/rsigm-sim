<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogRawatInap extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_rawat_inap';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'datetime',
        'user_id',
        'dokter_id',
        'pasien_id',
        'kamar_id',
        'information',
        'status',
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function kamar()
    {
        return $this->belongsTo('App\Kamar', 'kamar_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function rekamMedis()
    {
        return $this->hasOne('App\LogRekamMedis', 'referensi_id', 'id')
            ->where('referensi_tabel', 'log_rawat_inap');
    }

    public function riwayatPasien()
    {
        return $this->hasOneThrough(
            'App\RiwayatPasien', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_rawat_inap')
         ->where('riwayat_pasien.log_table', 'log_rekam_medis');
    }

    public function rawat_inap_layanan()
    {
        return $this->hasManyThrough(
            'App\LogTindakan', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_rawat_inap');
    }
}
