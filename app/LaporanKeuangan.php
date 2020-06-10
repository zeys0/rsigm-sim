<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LaporanKeuangan extends Model
{
    protected $table = 'laporan_keuangan';
    protected $connection = 'mysql';
    protected $fillable = [
        'id',
        'log_periode_id',
        'log_pendaftaran_id',
        'log_type',
        'log_table',
        'log_id',
        'pasien_id',
        'tindakan_id',
        'kode_tindakan',
        'nama_tindakan',
        'tarif_jenis_id',
        'nama_tarif_jenis',
        'keterangan',
        'fixed_cost',
        'variable_cost',
        'total_cost',
        'laba',
        'harga_jual',
        'jasa_medis',
        'tarif',
        'tarif_pembulatan',
        'user_id',
        'status_tindakan',
        'created_at',
        'updated_at',
    ];

    public function periode()
    {
        return $this->belongsTo('App\LogPeriode', 'log_periode_id', 'id');
    }
}
