<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SettingApproval extends Model
{
    use SoftDeletes; 
    protected $softDelete   = true;
    protected $table        = 'setting_approval';
    protected $connection   = 'mysql';

    protected $appends      = ['nama_karyawan', 'nama_updated_by'];

    protected $fillable = [
        'jabatan',
        'tingkat',
        'karyawan_id',
        'keterangan',
        'updated_by'
    ];

    public function updated_by()
    {
        return $this->belongsTo('App\Users', 'updated_by', 'id');
    }

    public function karyawan()
    {
        return $this->belongsTo('App\Users', 'karyawan_id', 'id');
    }

    public function getNamaKaryawanAttribute()
    {
        return (isset($this->karyawan->name)) ? $this->karyawan->name : 'Data belum tersedia';
    }

    public function getNamaUpdatedByAttribute()
    {
        return (isset($this->updated_by->name)) ? $this->updated_by->name : 'Data belum tersedia';
    }
}
