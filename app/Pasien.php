<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model {
  protected $connection = 'mysql2';
  protected $table      = 'm_psn';
  public $timestamps = false;

  protected $fillable = [
    'id',
    'ref_id',
    'kel_psn_id',
    'kd',
    'nm', 
    'tmp_lhr', 
    'tgl_lhr',
    'almt',
    'kota',
    'prov',
    'ngr',
    'kdps',
    'telp',
    'kerja',
    'stat_nkh',
    'agama',
    'foto',
    'gol_drh',
    'jn_idn',
    'no_idn',
    'klmn',
    'pj_stat',
    'pj_nm',
    'pj_almt',
    'pj_kerja',
    'pend',
    'gelar',
    'stat_wn',
    'del',
    'tgl_daftar',
    'tgl_edit',
    'user_id',
    'id_prov',
    'id_kab',
    'id_kec',
    'id_kel',
    'is_yayasan',
    'is_yayasan_kel',
    'pj_lain',
    'jabatan',
    'psn_gol_id',
    'pj_telp'
  ];

  protected $hidden = [
  ];

  public function PasienGolongan(){
    return $this->belongsTo('App\PasienGolongan', 'psn_gol_id', 'id');
  }

}
