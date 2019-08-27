<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class M_peg extends Model {
  protected $connection = 'mysql2';
  protected $table      = 'm_peg';
  public $timestamps    = false;

  protected $fillable   = [
    'id',
    'kd',
    'ref_id',
    'nm',
    'almt', 
    'telp', 
    'hp',
    'del',
    'foto'
  ];

  protected $hidden     = [
  ];

}
