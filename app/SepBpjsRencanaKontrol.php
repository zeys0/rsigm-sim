<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SepBpjsRencanaKontrol extends Model
{
    protected $table = 'sep_bpjs_rencana_kontrol';

    protected $fillable = [
        'log_pendaftaran_id',
        'noSuratKontrol',
        'tglRencanaKontrol',
        'namaDokter',
        'noKartu',
        'nama',
        'kelamin',
        'tglLahir',
        'namaDiagnosa',
        'response',
        'status'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }
}

