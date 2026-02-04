<?php


namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Karyawan;
use App\Users;

class KaryawanRepository
{
    /**
     * Mengambil data dokter dari tabel karyawan berdasarkan nama
     *
     * @param string $query
     * @param int $limit
     * @param int $offset
     * @return mixed
     */
    public function getDokterByName(string $query, int $limit, int $offset = 0)
    {
        if ( $query ) {
            return Karyawan::select('id', 'username', 'tipe', 'name')
                        ->where('tipe', '=', 'Dokter')
                        ->where(DB::raw('UPPER(name)'), 'like', '%' . strtoupper($query) . '%')
                        ->orderBy('name', 'ASC')
                        ->offset($offset)
                        ->limit($limit)
                        ->get();
        }

    }

    public function getAllDokter()
    {
        return cache()->remember('all_dokter', now()->addHours(24), function() {
            return Karyawan::where('tipe', '=', 'Dokter')->get();
        });
    }

    public function getAllDokterAsOptions()
    {
        $optionsMapper = function ($dokter) {
            return [
                'value' => $dokter['id'],
                'label' => $dokter['name'],
            ];
        };
        return array_map($optionsMapper, $this->getAllDokter()->toArray());
    }

    public function getAllPerawat()
    {
        return cache()->remember('all_perawat', now()->addHours(24), function() {
            return Karyawan::where('tipe', '=', 'Perawat')->get();
        });
    }

    public function getPerawatbyName(string $query, int $limit, int $offset = 0)
    {
        return Karyawan::select('id', 'username', 'tipe', 'name')
            ->where('tipe', '=', 'Perawat')
            ->where(DB::raw('UPPER(name)'), 'like', '%' . strtoupper($query) . '%')
            ->offset($offset)
            ->limit($limit)
            ->get();
    }

    public function getAllPerawatAsOptions()
    {
        $optionsMapper = function ($perawat) {
            return [
                'value' => $perawat['id'],
                'label' => $perawat['name']
            ];
        };
        return array_map($optionsMapper, $this->getAllPerawat()->toArray());
    }

    /**
     * Get semua tenaga medis
     *
     * @param none
     *
     * @return mixed
     */
    public function getTenagaMedis()
    {
        return cache()->remember('all_tenaga_medis', now()->addHours(24), function() {
            return Users::where('deleted_at', '=', null)
                ->where('tipe', '!=', 'Karyawan')
                ->where('tipe', '!=', 'Mahasiswa')->get();
        });
    }

    public function getAllNakesAsOptions()
    {
        $optionsMapper = function ($dokter) {
            return [
                'value' => $dokter['id'],
                'label' => $dokter['name'],
            ];
        };
        return array_map($optionsMapper, $this->getTenagaMedis()->toArray());
    }

    public function getNakesNameByID(int $id): string
    {
        $data = Users::where('id', '=', $id)->first();
        return $data ? $data->name : '';
    }

    public function getNakesByID(int $id)
    {
        $data = Users::where('id', '=', $id)->first();
        return $data;
    }

    public function forgetCache()
    {
        cache()->forget('all_dokter');
        cache()->forget('all_perawat');
        cache()->forget('all_tenaga_medis');
    }
}
