<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogResepDetail extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'log_resep_detail';

    protected $fillable = [
        'id',
        'log_resep_id',
        'tipe',
        'racikan_reference',
        'obat_id',
        'nama_obat',
        'satuan_id',
        'nama_satuan',
        'dosis',
        'jumlah',
        'aturan_pakai',
        'cara_pemberian',
        'waktu_pemberian',
        'metode_racikan',
        'harga_jual',
        'etiket',
        'keterangan',
        'merek',
        'sedian_obat'
    ];

    protected $hidden = [
        'created_at',
        'deleted_at',
        'updated_at'
    ];

    public function log_resep()
    {
        return $this->belongsTo('App\LogResep', 'log_resep_id', 'id');
    }

    public function master_obat()
    {
        return $this->belongsTo('App\MasterObat', 'obat_id', 'id');
    }

    public function master_satuan()
    {
        return $this->belongsTo('App\MasterObatSatuan', 'satuan_id', 'id');
    }

    public function scopeTunggal($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('racikan_reference')->orWhere('tipe', 'NC');
        });
    }

    public function scopeRacikan($query)
    {
        return $query->where(function ($q) {
            $q->whereNotNull('racikan_reference')->orWhereIn('tipe', ['SD', 'EP']);
        });
    }

    public function komponen_racikan()
    {
        return $this->hasMany('App\LogResepRacikanDetail', 'log_resep_detail_id');
    }

    /**
     * Alias lama — hanya dipakai jika ada kode lain yang masih memanggil racikan_komponen().
     * @deprecated  Gunakan komponen_racikan() untuk konsistensi.
     */
    public function racikan_komponen()
    {
        return $this->hasMany('App\LogResepRacikanDetail', 'log_resep_detail_id');
    }
}
