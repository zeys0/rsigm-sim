<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Karyawan extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'users';

    protected $appends = ['nama_spesialis', 'nama_hak_akses'];

    protected $fillable = [
        'id',
        'username',
        'tipe',
        'name',
        'password',
        'users_groups_id',
        'email', 
        'spesialis_id',
        'deposit'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];


    public function logIgd()
    {
        return $this->hasMany('App\LogIgd', 'id', 'dokter_id');
    }

    public function hakAkses()
    {
        return $this->belongsTo('App\UsersGroups', 'users_groups_id', 'id');
    }

    public function logSpesialis()
    {
        return $this->hasMany('App\LogSpesialis', 'id', 'dokter_id');
    }

    public function tindakan_karyawan()
    {
        return $this->hasMany('App\LogTindakanKaryawan', 'karyawan_id', 'id');
    }

    public function log_bahan()
    {
        return $this->hasMany('App\LogBahan', 'karyawan_id', 'id');
    }
    
    public function masterSpesialis()
    {
        return $this->belongsTo('App\MasterSpesialis', 'spesialis_id', 'id');
    }

    public function getNamaSpesialisAttribute()
    {
        if ($this->masterSpesialis['nama'] == null) {
            return "-";
        } else {
            return $this->masterSpesialis['nama'];
        }
    }

    public function getNamaHakAksesAttribute()
    {
        return $this->hakAkses ? $this->hakAkses->groups_name : '';
    }
}
