<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Users extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'users';

    protected $appends = ['deposit_format'];

    protected $fillable = [
        'id',
        'ip_address',
        'username',
        'password',
        'tipe',
        'salt',
        'email',
        'activation_code',
        'forgotten_password_code',
        'forgotten_password_time',
        'remember_code',
        'created_on',
        'last_login',
        'active',
        'full_name',
        'peg_id',
        'api_key',
        'remember_token',
        'api_token',
        'name',
        'users_groups_id',
        'deposit',
        'spesialis_id',
        'kode_dokter_bpjs',
        'nama_dokter_bpjs',
        'sip_nomor',
        'sip_terbit',
        'sip_expired'
    ];

    protected $hidden = [
        'password',
        'salt',
        'activation_code',
        'forgotten_password_code',
        'forgotten_password_time',
        'remember_code',
        'created_on',
        'last_login',
        'active',
        'api_key',
        'remember_token',
        'api_token',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function users_groups()
    {
        return $this->belongsTo('App\UsersGroups', 'users_groups_id', 'id');
    }

    public function getDepositFormatAttribute()
    {
        return number_format($this->deposit);
    }

    public function logDeposit()
    {
        return $this->hasMany('App\LogDeposit', 'mahasiswa_id', 'id')->orderBy('id', 'desc');
    }

    public function logKlinikIntegrasi()
    {
        return $this->hasMany('App\LogKlinikIntegrasi', 'mahasiswa_id', 'id');
    }

    public function masterSpesialis()
    {
        return $this->hasMany('App\MasterSpesialisTindakan', 'master_spesialis_id', 'spesialis_id');
    }

}
