<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Karyawan extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'users';

    protected $appends = [
        'nama_spesialis',
        'nama_hak_akses',
        'tunggakan_kunjungan'
    ];

    protected $fillable = [
        'id',
        'username',
        'tipe',
        'name',
        'nik',
        'password',
        'users_groups_id',
        'email',
        'spesialis_id',
        'deposit',
        'kode_dokter_bpjs',
        'nama_dokter_bpjs'
    ];

    protected $hidden = [
        'password',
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
        if ($this->masterSpesialis == null) {
            return "-";
        } else {
            return $this->masterSpesialis['nama'];
        }
    }

    public function getNamaHakAksesAttribute()
    {
        return $this->hakAkses ? $this->hakAkses->groups_name : '';
    }

    public function getTunggakanKunjunganAttribute()
    {
        // if ($this->tipe='Mahasiswa') {
            $findId = $this->id;
            $getTunggakan = DB::select(
                "SELECT a.id, a.username, a.name, a.email, a.deposit,
                    b.sebagai, c.total_tarif, d.log_status
                FROM users a INNER JOIN log_tindakan_karyawan b ON a.id=b.karyawan_id
                    INNER JOIN log_tindakan c ON b.log_tindakan_id=c.id AND c.created_at>='2021-12-23'
                    INNER JOIN riwayat_pasien d ON d.log_type='Billing' AND d.created_at>='2021-12-23'
                        AND c.log_pendaftaran_id=d.log_pendaftaran_id
                        AND d.log_status='Ready'
                WHERE a.tipe='Mahasiswa' AND a.id=$findId;"
            );

            return $getTunggakan;
        // }
        // return [];
    }
}
