<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogKlinikIntegrasi extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'log_klinik_integrasi';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'unit_id',
        'tanggal',
        'user_id',
        'mahasiswa_id',
        'supervisor_id',
        'pasien_id',
        'ok1',
        'tanggal_ok1',
        'ok2',
        'tanggal_ok2',
        'information',
        'status',
        'created_at'
    ];

    protected $hidden = [
        'deleted_at',
        'updated_at'
    ];

    public function unit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function getDokter()
    {
        return $this->belongsTo('App\Karyawan', 'supervisor_id', 'id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo('App\Karyawan', 'mahasiswa_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function rekamMedis()
    {
        return $this->hasOne('App\LogRekamMedis', 'referensi_id', 'id')
            ->where('referensi_tabel', 'log_klinik_integrasi');
    }

    public function tindakan()
    {
        return $this->hasManyThrough(
            'App\LogTindakan', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_klinik_integrasi');
    }

    public function odontogram()
    {
        return $this->hasManyThrough(
            'App\LogOdontogram', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_klinik_integrasi')
         ->where('log_odontogram.keterangan', 'Odontogram')
         ->orderBy('log_odontogram.id', 'DESC');
    }

    public function mukosa()
    {
        return $this->hasManyThrough(
            'App\LogOdontogram', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_klinik_integrasi')
         ->where('log_odontogram.keterangan', 'Mukosa')
         ->orderBy('log_odontogram.id', 'DESC');
    }

    public function bahan()
    {
        return $this->hasMany('App\LogBahan', 'log_pendaftaran_id', 'id');
    }

    public function resep()
    {
        return $this->hasManyThrough(
            'App\LogResep', 'App\LogRekamMedis',
            'referensi_id', 'log_id', 'id', 'id'
        )->where('log_rekam_medis.referensi_tabel', 'log_klinik_integrasi')
         ->orderBy('log_resep.id', 'DESC');
    }

    public function logBilling(){
        return $this->belongsTo('App\LogBilling','log_pendaftaran_id','log_pendaftaran_id');
    }

    public function dataIcd10()
    {
        return $this->hasMany('App\LogIcd10', 'log_pendaftaran_id','log_pendaftaran_id');
    }

    public function dataIcd9()
    {
        return $this->hasMany('App\LogIcd9', 'log_pendaftaran_id','log_pendaftaran_id');
    }

}
