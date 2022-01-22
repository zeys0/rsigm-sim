<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\LogTindakan;

class LogRekamMedis extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_rekam_medis';

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'tipe',
        'master_form',
        'tanggal_mulai',
        'tanggal_selesai',
        'instalasi_id',
        'unit_id',
        'kamar_id',
        'dokter_id',
        'pasien_id',
        'keluhan_utama',
        'information',
        'total',
        'status',
        'user_id',
        'sort',
        'referensi_id'
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function dokter()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo('App\Karyawan', 'dokter_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function unit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

    public function master_unit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

    public function tindakan()
    {
        return $this->hasMany('App\LogTindakan', 'log_id', 'referensi_id')
            ->where('log_pendaftaran_id', $this->log_pendaftaran_id);
    }

    public function odontogram()
    {
        // return $this->belongsTo('App\LogOdontogram', 'referensi_id', 'log_id')
        //     ->where('keterangan', '=', 'Odontogram')
        //     ->orderBy('id', 'DESC');
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('keterangan', '=', 'Odontogram');
    }

    public function mukosa()
    {
        // return $this->hasMany('App\LogOdontogram', 'referensi_id', 'log_id')
        //     ->where('keterangan', '=', 'Mukosa')
        //     ->orderBy('id', 'DESC');
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('keterangan', '=', 'Mukosa');
    }

    public function bahan()
    {
        return $this->hasMany('App\LogBahan', 'log_pendaftaran_id', 'id');
    }

    public function resep()
    {
        return $this->hasMany('App\LogResep', 'id', 'log_id')
            ->where('log_type', '=', 'Spesialis')
            ->where('log_table', '=', 'log_spesialis')
            ->orderBy('id', 'DESC');
    }
}
