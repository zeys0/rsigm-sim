<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogFarmasiDetail extends Model
{
    use SoftDeletes;
    protected $table = 'log_farmasi_detail';
    protected $connection = 'mysql';
    protected $fillable = [
        'log_farmasi_id',
        'racikan_reference',
        'obat_id',
        'nama_obat',
        'satuan_id',
        'tipe',
        'nama_satuan',
        'dosis',
        'jumlah',
        'aturan_pakai',
        'cara_pemberian',
        'waktu_pemberian',
        'harga_jual',
        'etiket',
        'keterangan',
        'metode_racikan',
        'merek',
        'sedian_obat',
        'nomor_batch',
        'expired_date'
    ];

    public function logFarmasi()
    {
        return $this->belongsTo('App\LogFarmasi');
    }

    public function master_obat()
    {
        return $this->belongsTo('App\MasterObat', 'obat_id', 'id');
    }

    public function master_satuan()
    {
        return $this->belongsTo('App\MasterObatSatuan', 'satuan_id', 'id');
    }

    public function racikan_komponen()
    {
        return $this->hasMany('App\LogFarmasiRacikanDetail', 'log_farmasi_detail_id');
    }
}

