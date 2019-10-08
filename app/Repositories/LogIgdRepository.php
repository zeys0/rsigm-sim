<?php

namespace App\Repositories;

use DB;
use App\LogIgd;

class LogIgdRepository
{
    /**
     * Mengambil data log IGD diantara 2 tanggal.
     *
     * @param string $startDate
     * @param string $endDate
     *
     * @return mixed
     */
    public function getInRange(string $startDate, string $endDate)
    {
        return LogIgd::where(
            DB::raw('LEFT(datetime,10)'), '>=', date('Y-m-d', strtotime($startDate))
        )
            ->where(DB::raw('LEFT(datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
            ->with('pasien');
    }

    /**
     * Membuat log IGD baru.
     *
     * @param int         $pendaftaranId
     * @param string      $igdType
     * @param string      $formType
     * @param int         $userId
     * @param int         $pasienId
     * @param string|null $keluhan
     *
     * @return mixed
     */
    public function create(int $pendaftaranId, String $igdType, string $formType, int $userId, int $pasienId, ?string $keluhan)
    {
        return LogIgd::create(
            [
                'log_pendaftaran_id' => $pendaftaranId,
                'igd_type' => $igdType,
                'form_type' => $formType,
                'datetime' => date('Y-m-d H:i:s'),
                'user_id' => $userId,
                'pasien_id' => $pasienId,
                'keluhan_utama' => $keluhan,
                'information' => json_encode(array()),
                'status_igd' => 'Ready',
            ]
        );
    }

    /**
     * Update data log IGD.
     *
     * @param int         $igdId
     * @param string|null $information
     * @param int|null    $dokterId
     * @param string|null $keluhanUtama
     */
    public function update(int $igdId, ?string $information, ?int $dokterId, ?string $keluhanUtama)
    {
        LogIgd::where('id', '=', $igdId)
            ->update(
                [
                    'information' => $information,
                    'dokter_id' => $dokterId,
                    'keluhan_utama' => $keluhanUtama,
                ]
            );
    }

    /**
     * Ambil data log IGD
     *
     * @param int $igdId
     * @return mixed
     */
    public function get(int $igdId)
    {
        return LogIgd::where('id', '=', $igdId)->first();
    }
}
