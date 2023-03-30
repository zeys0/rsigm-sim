<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogTindakanDental extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'log_tindakan_dental';

    protected $fillable = [
        'id',
        'log_tindakan_id',
        'tindakan_id',
        'nama_tindakan',
        'tarif_jenis_id',
        'nama_tarif_jenis',
        'kode_tindakan',
        'fixed_cost',
        'variable_cost',
        'total_cost',
        'laba',
        'harga_jual',
        'jasa_medis',
        'tarif',
        'tarif_pembulatan',
        'diskon_laba_pr',
        'diskon_laba_rp',
        'diskon_jasa_medis_pr',
        'diskon_jasa_medis_rp',
        'pph_pr',
        'pph_rp',
        'jumlah',
        'total_tarif'
    ];

    // public function tindakan_karyawan()
    // {
    //     return $this->hasMany('App\LogTindakanKaryawan', 'log_tindakan_id', 'id');
    // }

    // public function klinik_integrasi()
    // {
    //     return $this->belongsTo('App\LogKlinikIntegrasi', 'log_id', 'id');
    // }

}
