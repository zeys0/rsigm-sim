<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SepBpjs extends Model
{
    protected $table = 'sep_bpjs';

    protected $fillable = [
        'log_pendaftaran_id',
        'noSep',
        'tglSep',
        'jnsPelayanan',
        'kelasRawat',
        'diagnosa',
        'noRujukan',
        'poli',
        'poliEksekutif',
        'catatan',
        'noKartu',
        'nama',
        'tglLahir',
        'noMr',
        'kelamin',
        'jnsPeserta',
        'hakKelas',
        'asuransi',
        'response',
        'status'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function sepBpjsRencanaKontrol()
    {
        return $this->hasMany('App\SepBpjsRencanaKontrol', 'log_pendaftaran_id', 'log_pendaftaran_id')
            ->where('status', 'Aktif');
    }
}
