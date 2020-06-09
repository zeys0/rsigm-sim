<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SettingApproval extends Model
{
    use SoftDeletes; 
    protected $softDelete   = true;
    protected $table = 'setting_approval';
    protected $connection = 'mysql';
    protected $fillable = [
        'jabatan',
        'tingkat',
        'karyawan_id',
        'keterangan',
        'updated_by'
    ];

    protected $appends = ['nama_karyawan', 'nama_updated_by'];

    public function updatedBy()
    {
        return $this->BelongsTo('App\Users', 'updated_by', 'id');
    }

    public function karyawan()
    {
        return $this->BelongsTo('App\Users', 'karyawan_id', 'id');
    }

    public function getNamaKaryawanAttribute()
    {
        return $this->karyawan->name;
    }

    public function getNamaUpdatedByAttribute()
    {
        return $this->updatedBy->name;
    }
}
