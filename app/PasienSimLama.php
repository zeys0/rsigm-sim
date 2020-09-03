<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PasienSimLama extends Model
{
    protected $connection = 'pgsql_sim_lama';
    protected $table = 'rs.m_psn';
    protected $fillable = [
        'id',
        'kd',
        'nm',
        'tgl_lhr',
        'almt',
        'del',
        'telp'
    ];


    protected $appends = ['nama', 'tanggal_lahir', 'alamat', 'nomor_rm', 'golongan_darah', 'status_pernikahan', 'kelamin', 'alergi'];

    public function getNamaAttribute()
    {
        return $this->nm;
    }

    public function getTanggalLahirAttribute()
    {
        return $this->tgl_lhr;
    }

    public function getAlamatAttribute()
    {
        return $this->almt;
    }

    public function getNomorRmAttribute()
    {
        return $this->kd;
    }

    public function getGolonganDarahAttribute()
    {
        return $this->gol_drh;
    }

    public function getStatusPernikahanAttribute()
    {
        return $this->stat_nkh;
    }

    public function getKelaminAttribute()
    {
        return $this->klmn;
    }

    public function getAlergiAttribute()
    {
        return '-';
    }
}
