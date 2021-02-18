<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LogPendaftaran extends Model
{
    protected $connection = 'mysql';
    protected $table = 'log_pendaftaran';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'nomor_pendaftaran',
        'pasien_type',
        'pasien_id',
        'nomor_rm',
        'datetime',
        'user_id',
        'instalasi_id',
        'unit_id',
        'information',
        'referensi_id'  // Digunakan untuk identifikasi ID Transaksi pada Klinik Integrasi (API)
    ];

    protected $appends = ['tanggal'];

    protected $hidden = [];

    public function pasien()
    {
        // dd($this->);
        if ($this->pasien_type == 'pasien_luar') {
            return $this->belongsTo('App\MasterPasienLuar', 'pasien_id', 'id');
        } else {
            return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
        }
    }

    public function master_instalasi()
    {
        return $this->belongsTo('App\MasterInstalasi', 'instalasi_id', 'id');
    }

    public function masterUnit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

    public function riwayat_pasien()
    {
        return $this->hasMany('App\RiwayatPasien', 'log_pendaftaran_id', 'id')->orderBy('sort_riwayat_pasien', 'asc');
    }

    public function log_radiologi()
    {
        return $this->hasMany('App\LogRadiologi', 'log_pendaftaran_id', 'id')->select('status');
    }

    public function log_spesialis()
    {
        return $this->hasMany('App\LogSpesialis', 'log_pendaftaran_id', 'id')->select('status');
    }

    public function log_igd()
    {
        return $this->hasMany('App\LogIgd', 'log_pendaftaran_id', 'id')->select('status');
    }

    public function log_oralscreening()
    {
        return $this->hasMany('App\LogOralScreening', 'log_pendaftaran_id', 'id')->select('status');
    }

    public function log_rawatinap()
    {
        return $this->hasMany('App\LogRawatInap', 'log_pendaftaran_id', 'id')->select('status');
    }

    public function logFarmasi()
    {
        return $this->hasMany('App\LogFarmasi', 'log_pendaftaran_id', 'id');
    }

    public function logBilling()
    {
        return $this->hasMany('App\LogBilling', 'log_pendaftaran_id', 'id');
    }

    public function logTindakanOne()
    {
        return $this->hasOne('App\LogTindakan', 'log_pendaftaran_id', 'id');
    }

    public function getTanggalAttribute()
    {
        return Carbon::parse($this->datetime)->locale('id')->isoFormat('Do MMMM YYYY');
    }

    public function getTipePasienAttribute()
    {
        return $this->pasien_type;
    }

    public function TipePasien()
    {
        return $this->pasien_type;
    }

}
