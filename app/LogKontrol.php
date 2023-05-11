<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogKontrol extends Model
{
    use SoftDeletes;
    protected $table = 'log_kontrol';
    protected $fillable = [
        'log_pendaftaran_id',
        'log_type',
        'log_table',
        'log_id',
        'unit_id',
        'dokter_id',
        'tanggal_rencana_kontrol',
        'jam_rencana_kontrol',
        'keterangan',
        'tanggal_kunjungan'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }
}
