<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model 
{
  protected $connection = 'mysql';
  protected $table      = 'pasien';
  protected $softDelete = true;

  protected $fillable = [
    'id',
    'nomor_rm',
    'nama',
    'alamat',
    'agama', 
    'golongan_darah', 
    'tanggal_lahir',
    'kelamin',
    'status_pernikahan',
    'telp',
    'ktp',
    'sim',
    'passport',
    'alergi',
    'created_at'
  ];

  protected $hidden = [
  ];

  public function PasienGolongan(){
    return $this->belongsTo('App\PasienGolongan', 'psn_gol_id', 'id');
  }

}
