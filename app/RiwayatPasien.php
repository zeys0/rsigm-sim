<?php

namespace App;

use Illuminate\Support\Facades\DB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatPasien extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';
    protected $table = 'riwayat_pasien';
    protected $appends = ['dokter'];

    protected $fillable = [
        'id',
        'log_pendaftaran_id',
        'unit_id',
        'pasien_type',
        'pasien_id',
        'nomor_rm',
        'log_type',
        'log_table',
        'log_id',
        'log_status',
        'nomor_referensi',
        'datetime',
        'total_cost',
        'sort_riwayat_pasien',
        'dokter_eksternal_id',
        'faskes_eksternal_id'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function pasien()
    {
        return $this->belongsTo('App\Pasien', 'pasien_id', 'id');
    }

    public function rujukan_dari()
    {
        return $this->belongsTo('App\Rujukan', 'id', 'riwayat_pasien_asal_id');
    }

    public function rujukan_ke()
    {
        return $this->belongsTo('App\Rujukan', 'id', 'riwayat_pasien_rujukan_id');
    }

    public function master_unit()
    {
        return $this->belongsTo('App\MasterUnit', 'unit_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo('App\LogPendaftaran', 'log_pendaftaran_id', 'id');
    }

    public function logRujukanInternalAsal()
    {
        return $this->belongsTo('App\LogRujukanInternal', 'id', 'riwayat_pasien_asal_id');
    }

    public function logRujukanInternalTujuan()
    {
        return $this->belongsTo('App\LogRujukanInternal', 'id', 'riwayat_pasien_asal_id');
    }

    public function getDokterAttribute()
    {
        if ($this->log_table=='log_billing' || $this->log_table=='log_farmasi' || $this->log_table=='log_pendaftaran' || $this->log_table=='log_klinik_integrasi') {
            return '~';
        } else {
            $data = DB::table($this->log_table)
                    ->select('users.name')
                    ->join('users', 'users.id', '=', $this->log_table . '.dokter_id')
                    ->where($this->log_table . '.id', $this->log_id)
                    ->first();
            if ($data) {
                return $data->name;
            } else {
                return '~';
            }
        }
    }
}
