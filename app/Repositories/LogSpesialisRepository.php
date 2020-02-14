<?php

namespace App\Repositories;

use DB;
use App\LogSpesialis;
use App\Models\StatusTransaksi;

class LogSpesialisRepository implements LogRepository
{
    /**
     * Membuat log Spesialis baru.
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
        return LogSpesialis::create(
            array_merge(
                [
                    'log_pendaftaran_id' => $pendaftaranId,
                    'datetime' => date('Y-m-d H:i:s'),
                    'user_id' => $userId,
                    'pasien_id' => $pasienId,
                    'information' => json_encode(array()),
                    'status' => StatusTransaksi::READY,
                ],
                $detail
            )
        );
    }

    /**
     * Update data log Spesialis.
     *
     * @param int         $logSpesialisId
     * @param string|null $information
     * @param int|null    $dokterId
     * @param string|null $status
     */
    public function update(int $logSpesialisId, ?string $information, ?int $dokterId, ?string $status = StatusTransaksi::READY)
    {
        LogSpesialis::where('id', '=', $logSpesialisId)
            ->update(
                [
                    'information' => $information,
                    'dokter_id' => $dokterId,
                    'status' => $status,
                ]
            );
    }

    /**
     * Ambil data log Spesialis
     *
     * @param int $logSpesialisId
     * @return mixed
     */
    public function get(int $logSpesialisId)
    {
        return LogSpesialis::where('id', '=', $logSpesialisId)->first();
    }

    /**
     * Mengambil data log Spesialis diantara 2 tanggal.
     *
     * @param string $startDate
     * @param string $endDate
     *
     * @return mixed
     */
    public function getInRange($startDate, $endDate, $unit_id)
    {
        return LogSpesialis::where(
            DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($startDate)
            )
        )
            ->where(
                DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($endDate)
                ) 
            )
            ->where('log_spesialis.unit_id', $unit_id)
            ->with('pasien')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->orderBy('log_spesialis.datetime', 'asc');
    }


    public function getInRangeWithStatus($startDate, $endDate, $filter_dokter, $filter_pasien, $unit_id )
    {
        if ($filter_dokter == "semua" && $filter_pasien != "semua") {
            $type = "log_spesialis.pasien_id"; 
            $filter = $filter_pasien; 
        } else if ($filter_dokter != "semua" && $filter_pasien == "semua") {
            $type = "log_spesialis.dokter_id"; 
            $filter = $filter_dokter;
        } else {

            return LogSpesialis::where(
                DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'),
                '>=',
                date(
                    'Y-m-d',
                    strtotime($startDate)
                )
            )
                ->where(
                    DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'),
                    '<=',
                    date(
                        'Y-m-d',
                        strtotime($endDate)
                    )
                )
                ->where('log_spesialis.unit_id', $unit_id)
                ->where('log_spesialis.dokter_id', $filter_dokter)
                ->where('log_spesialis.pasien_id', $filter_pasien)
                ->with('pasien')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->orderBy('log_spesialis.datetime', 'asc');
            
        }

        return LogSpesialis::where(
            DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($startDate)
            )
        )
            ->where(
                DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($endDate)
                )
            )
            ->where('log_spesialis.unit_id', $unit_id)
            ->where($type, $filter)
            ->with('pasien')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->orderBy('log_spesialis.datetime', 'asc');
    }

    public function getByDate($poli)
    {
        return LogSpesialis::with('pasien')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->where('log_spesialis.unit_id', $poli)
            ->orderBy('log_spesialis.datetime', 'asc');
    }

    public function getByDateWithStatus($status_finalisasi, $poli)
    {
        return LogSpesialis::with('pasien')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->where('log_spesialis.status', $status_finalisasi)
            ->where('log_spesialis.unit_id', $poli)
            ->orderBy('log_spesialis.datetime', 'asc');
    }
}
