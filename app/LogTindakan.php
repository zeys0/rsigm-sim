<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogTindakan extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'log_tindakan';

    protected $fillable = [
        'id',
        'log_type',
        'log_pendaftaran_id',
        'log_table',
        'log_id',
        'pasien_id',
        'tindakan_id',
        'tarif_jenis_id',
        'keterangan',
        'user_id',
        'created_at',
        'kode_tindakan',
        'nama_tindakan',
        'nama_tarif_jenis',
        'fixed_cost',
        'variable_cost',
        'dsc_cost',
        'total_cost',
        'laba',
        'harga_jual',
        'lab_cost',
        'jasa_medis',
        'tarif',
        'tarif_pembulatan',
        'status_tindakan',
        'diskon_laba_pr',
        'diskon_laba_rp',
        'diskon_jasa_medis_pr',
        'diskon_jasa_medis_rp',
        'pph_pr',
        'pph_rp',
        'jumlah',
        'total_tarif',
        'anestesi',
        'tindakan_lab'
    ];

    protected $appends = ['profit_center', 'dokter_id'];

    public function tindakan_dental()
    {
        return $this->hasMany('App\LogTindakanDental', 'log_tindakan_id', 'id');
    }

    public function tindakan_karyawan()
    {
        return $this->hasMany('App\LogTindakanKaryawan', 'log_tindakan_id', 'id');
    }

    public function klinik_integrasi()
    {
        return $this->belongsTo('App\LogKlinikIntegrasi', 'log_id', 'id');
    }

    public function layanan()
    {
        return $this->belongsTo('App\MasterTindakan', 'tindakan_id', 'id');
    }

    public function tenaga_medis()
    {
        return $this->hasMany('App\LogTindakanKaryawan', 'log_tindakan_id', 'id');
    }

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function dokter()
    {
        return $this->hasMany('App\LogTindakanKaryawan', 'log_tindakan_id', 'id')
            ->where('sebagai', 'LIKE', 'Dokter%');
    }

    public function dokterOne()
    {
        return $this->hasOne('App\LogTindakanKaryawan', 'log_tindakan_id', 'id')
            ->where('sebagai', 'LIKE', 'Dokter%');
    }

    public function riwayat_pasien()
    {
        return $this->hasMany('App\RiwayatPasien', 'log_pendaftaran_id', 'log_pendaftaran_id');
    }

    public function getProfitCenterAttribute()
    {
        if ($this->log_type == 'IGD') {
            return 'IGD';
        } else if ($this->log_type == 'Rawat Inap') {
            return 'Rawat Inap';
        } else if ($this->log_type == 'Spesialis') {
            $data = $this->getSpesialis();
            return $data->first()->unit->master_departemen->nama;
        } else {
            return 'Not Found';
        }
    }

    public function getSpesialis()
    {
        return $this->belongsTo('App\LogSpesialis', 'log_id', 'id')->with('unit.master_departemen');
    }

    public function getDokterIdAttribute()
    {
        return $this->hasOne('App\LogTindakanKaryawan', 'log_tindakan_id', 'id')
            ->where('sebagai', 'LIKE', 'Dokter%')->first();
    }
}
