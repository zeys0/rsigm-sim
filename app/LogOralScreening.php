<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogOralScreening extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'log_oral_screening';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'tipe_pasien',
        'datetime',
        'user_id',
        'dokter_id',
        'pasien_id',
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

    public function rekamMedis()
    {
        return $this->hasOne('App\LogRekamMedis', 'referensi_id', 'id')
            ->where('referensi_tabel', 'log_oral_screening');
    }

    public function riwayat_pasien()
    {
        return $this->hasOneThrough(
            'App\RiwayatPasien', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_oral_screening')
         ->where('riwayat_pasien.log_table', 'log_rekam_medis');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function odontogram()
    {
        return $this->hasManyThrough(
            'App\LogOdontogram', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_oral_screening')
         ->where('log_odontogram.keterangan', 'Odontogram')
         ->orderBy('log_odontogram.id', 'DESC');
    }

    public function mukosa()
    {
        return $this->hasManyThrough(
            'App\LogOdontogram', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_oral_screening')
         ->where('log_odontogram.keterangan', 'Mukosa')
         ->orderBy('log_odontogram.id', 'DESC');
    }

    public function tindakan()
    {
        return $this->hasManyThrough(
            'App\LogTindakan', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_oral_screening');
    }
}
