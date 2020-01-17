<?php

namespace App\Repositories;

use DB;
use App\LogIgd;
use App\Models\StatusTransaksi;

class LogIgdRepository implements LogRepository
{
    /**
     * Mengambil data log IGD diantara 2 tanggal.
     *
     * @param string $startDate
     * @param string $endDate
     *
     * @return mixed
     */
    public function getInRangeWithStatus(string $startDate, string $endDate, $status_finalisasi)
    {
        return LogIgd::where(
            DB::raw('LEFT(datetime,10)'), '>=', date('Y-m-d', strtotime($startDate))
        )
            ->where(DB::raw('LEFT(datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
            ->where('status', $status_finalisasi)
            ->with('pasien');
    }
    
    public function getInRange(string $startDate, string $endDate)
    {
        return LogIgd::where(
            DB::raw('LEFT(datetime,10)'), '>=', date('Y-m-d', strtotime($startDate))
        )
            ->where(DB::raw('LEFT(datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
            ->with('pasien');
    }

    public function getByDate()
    {
        return LogIgd::orderBy('log_igd.datetime', 'asc')
            ->with('pasien')
            ->with('pendaftaran'); 
    }

    public function getByDateWithStatus($status_finalisasi)
    {
        return LogIgd::where('status', $status_finalisasi)
            ->with('pendaftaran')
            ->with('pasien')
            ->orderBy('log_igd.datetime');
    }

    /**
     * Membuat log IGD baru.
     *
     * @param int         $pendaftaranId
     * @param int         $userId
     * @param int         $pasienId
     * @param array|null  $detail
     *
     * @return mixed
     */
    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail)
    {
        return LogIgd::create(
            array_merge([
                'log_pendaftaran_id' => $pendaftaranId,
                'datetime' => date('Y-m-d H:i:s'),
                'user_id' => $userId,
                'pasien_id' => $pasienId,
                'information' => json_encode(array()),
                'status' => StatusTransaksi::READY,
            ], $detail)
        );
    }

    /**
     * Update data log IGD.
     *
     * @param int         $igdId
     * @param string|null $information
     * @param int|null    $dokterId
     * @param string|null $keluhanUtama
     * @param string|null $status
     */
    public function update(int $igdId, ?string $information, ?int $dokterId, ?string $keluhanUtama, ?string $status)
    {
        LogIgd::where('id', '=', $igdId)
            ->update(
                [
                    'information' => $information,
                    'dokter_id' => $dokterId,
                    'keluhan_utama' => $keluhanUtama,
                    'status' => $status,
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
