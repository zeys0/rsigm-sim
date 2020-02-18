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
     * @param int        $pendaftaranId
     * @param int        $userId
     * @param int        $pasienId
     * @param array|null $detail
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
     * 
     * @return none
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
     * 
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
     * @param string $poli      get nama poli
     *
     * @return mixed
     */
    public function getInRange($startDate, $endDate, $poli)
    {
        return LogSpesialis::where(DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'), '>=', date('Y-m-d', strtotime($startDate)))->where(DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'), '<=', date('Y-m-d', strtotime($endDate)))->where('log_spesialis.unit_id', $poli)
            ->with('pasien:id,nomor_rm,nama,kelamin')
            ->with('dokter:id,nama')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->orderBy('log_spesialis.datetime', 'asc');
    }

    public function getInRangeWithStatus($startDate, $endDate, $poli, $status)
    {
        return LogSpesialis::where(DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'), '>=', date('Y-m-d', strtotime($startDate)))->where(DB::raw('LEFT(`log_spesialis`.`datetime`, 10)'), '<=', date('Y-m-d', strtotime($endDate)))->where('log_spesialis.unit_id', $poli)->where('status', $status)
            ->with('pasien:id,nomor_rm,nama,kelamin')
            ->with('pendaftaran:id,nomor_pendaftaran')
            ->orderBy('log_spesialis.datetime', 'asc');
    }

    public function getInRangeWithDokterAndPasien($startDate, $endDate, $dokterId, $pasienId, $status_finalisasi, $poli)
    {

        if ($status_finalisasi == 'All') {
            if ($pasienId == 'semua') {
                $pasienId = '%%';
                $typePasien = 'like';
            } else {
                $typePasien = '=';
            }

            if ($dokterId == 'semua') {
                $dokterId = '%%';
                $typeDokter = 'like';
            } else {
                $typeDokter = '=';
            }

            return LogSpesialis::where(DB::raw('LEFT(log_spesialis.datetime,10)'), '>=', date('Y-m-d', strtotime($startDate)))->where(DB::raw('LEFT(log_spesialis.datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))->where('log_spesialis.unit_id', $poli)->where('log_spesialis.dokter_id', $typeDokter, $dokterId)->where('log_spesialis.pasien_id', $typePasien, $pasienId)
                ->with('pasien:id,nomor_rm,nama,kelamin')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('dokter:id,nama');
        }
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
            ->where('log_spesialis.status', $status_finalisasi)->where('log_spesialis.unit_id', $poli)
            ->orderBy('log_spesialis.datetime', 'asc');
    }
}
