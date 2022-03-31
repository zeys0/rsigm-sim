<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BpjsRujukBalik extends Model
{
    protected $table = 'sep_rujuk_balik';

    protected $fillable = [
        'log_pendaftaran_id',
        'noSEP',
        'noSEB',
        'tglSRB',
        'noKartu',
        'nama',
        'request',
        'response',
        'status'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function BpjsSep()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }
}


