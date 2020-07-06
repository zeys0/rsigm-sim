<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SettingApproval extends Model
{
    use SoftDeletes; 
    protected $softDelete   = true;
    protected $table        = 'setting_approval';
    protected $connection   = 'mysql';

    protected $appends = ['nama_karyawan', 'nama_updated_by'];

    protected $fillable = [
        'jabatan',
        'tingkat',
        'karyawan_id',
        'keterangan',
        'updated_by'
    ];

    public function updatedBy()
    {
        return $this->belongsTo('App\Users', 'updated_by', 'id');
    }

    public function karyawan()
    {
        return $this->belongsTo('App\Users', 'karyawan_id', 'id');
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
