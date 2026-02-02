<?php


namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Karyawan;
use Illuminate\Http\Request;

class MahasiswaRepository
{
    /**
     * Mengambil data dokter dari tabel karyawan berdasarkan nama
     *
     * @param string $query
     * @param int $limit
     * @param int $offset
     * @return mixed
     */
    public function getMahasiswaByName(string $query = null, int $limit, int $offset = 0)
    {
        if ( $query ) {
            return Karyawan::select('id', 'username', 'tipe', 'name', 'email', 'deposit')
                    ->where('users_groups_id', '=', '2')
                    ->where(DB::raw('UPPER(name)'), 'like', '%' . strtoupper($query) . '%')
                    ->orderBy('name', 'ASC')
                    ->offset($offset)
                    ->limit($limit)
                    ->get();
        }
    }

    public function getAllMahasiswa()
    {
        return cache()->remember('all_mahasiswa', now()->addHours(24), function() {
            return Karyawan::where('tipe', '=', 'Mahasiswa')->get();
        });
    }

    public function getAllMahasiswaAsOptions()
    {
        $optionsMapper = function ($perawat) {
            return [
                'value' => $perawat['id'],
                'label' => $perawat['name']
            ];
        };
        return array_map($optionsMapper, $this->getAllMahasiswa()->toArray());
    }
}
