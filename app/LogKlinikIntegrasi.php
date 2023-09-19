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

    public function tindakan()
    {
        return $this->hasMany('App\LogTindakan', 'log_id', 'id')->where('log_type', 'Klinik Integrasi');
    }

    public function odontogram()
    {
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('log_type', '=', 'Klinik Integrasi')
            ->where('keterangan', '=', 'Odontogram')
            ->orderBy('id', 'DESC');
    }

    public function mukosa()
    {
        return $this->belongsTo('App\LogOdontogram', 'id', 'log_id')
            ->where('log_type', '=', 'Klinik Integrasi')
            ->where('keterangan', '=', 'Mukosa')
            ->orderBy('id', 'DESC');
    }

    public function bahan()
    {
        return $this->hasMany('App\LogBahan', 'log_pendaftaran_id', 'id');
    }

    public function resep()
    {
        return $this->belongsTo('App\LogResep', 'id', 'log_id')
            ->where('log_type', '=', 'Klinik Integrasi')
            ->where('log_table', '=', 'log_klinik_integrasi')
            ->orderBy('id', 'DESC');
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
