<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PasienGolongan extends Model {
  protected $table   = 'rsimg_rs.m_psn_gol';
  public $timestamps = false;

  protected $fillable = [
    'id',
    'nm',
    'jns_kartu',
    'ket',
    'jasmed_disc_ps', 
    'profit_rs_ps'
  ];

  protected $hidden = [
  ];

  public function Pasien(){
    return $this->hasMany('App\Pasien', 'id', 'psn_gol_id');
  }

}
