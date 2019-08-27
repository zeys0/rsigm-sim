<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PasienLuar extends Model {
  protected $table   = 'rsimg_rs.m_psn_luar';
  public $timestamps = false;

  protected $fillable = [
    'id',
    'ref_id',
    'kel_psn_id',
    'kd',
    'nm', 
    'nm_instansi', 
    'tmp_lhr', 
    'tgl_lhr',
    'almt',
    'telp',
    'klmn',
    'del',
    'tgl_daftar',
    'tgl_edit',
    'user_id',
    'nm_pengirim'
  ];

  protected $hidden = [
  ];

  public function PasienGolongan(){
    return $this->belongsTo('App\PasienGolongan', 'psn_gol_id', 'id');
  }

}
