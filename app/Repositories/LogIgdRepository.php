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
    public function getInRangeWithStatus($startDate, $endDate, $status_finalisasi)
    {
        return LogIgd::where(
            DB::raw('LEFT(log_igd.datetime,10)'),
            '>=',
            date('Y-m-d', strtotime($startDate))
        )
            ->where(DB::raw('LEFT(log_igd.datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
            ->where('log_igd.status', $status_finalisasi)
            ->with('pasien')
            ->with('pendaftaran')
            ->with('dokter');
    }

    public function getInRangeWithDokterAndPasien($startDate, $endDate, $dokterId, $pasienId, $status_finalisasi)
    {

        if ($status_finalisasi == 'All') {
            if ($pasienId == 'semua') {
                $pasienId = '';
            }

            if ($dokterId == 'semua') {
                $dokterId == '';
            }
            return LogSpesialis::where(DB::raw('LEFT(log_spesialis.datetime,10)'), '>=', date('Y-m-d', strtotime($startDate)))->where(DB::raw('LEFT(log_spesialis.datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))->where('log_spesialis.dokter_id', 'like', '%' . $dokterId . '%')->where('log_spesialis.pasien_id', 'like', '%' . $pasienId . '%')->where('log_spesialis.unit_id', $poli)
                ->with('pasien: nomor_rm,nama,kelamin')
                ->with('pendaftaran: id,nomor_pendaftaran')
                ->with('dokter: id, nama');
        }

        if ($dokterId == 'semua' && $pasienId != 'semua') {
            $filterId = $pasienId;
            $type = 'pasien_id';
        } else if ($dokterId != 'semua' && $pasienId == 'semua') {
            $filterId = $dokterId;
            $type = 'dokter_id';
        } else {
            return LogIgd::where(
                DB::raw('LEFT(log_igd.datetime,10)'),
                '>=',
                date('Y-m-d', strtotime($startDate))
            )
                ->where(DB::raw('LEFT(log_igd.datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
                ->where('log_igd.dokter_id', $dokterId)
                ->where('log_igd.pasien_id', $pasienId)
                ->where('log_igd.status', $status_finalisasi)
                ->with('pasien')
                ->with('pendaftaran')
                ->with('dokter');
        }

        if ($status_finalisasi == 'All') {
            return LogIgd::where(
                DB::raw('LEFT(log_igd.datetime,10)'),
                '>=',
                date('Y-m-d', strtotime($startDate))
            )
                ->where(DB::raw('LEFT(log_igd.datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
                ->where('log_igd.' . $type, $filterId)
                ->with('pasien')
                ->with('pendaftaran')
                ->with('dokter');
        }
    }

    public function getInRange($startDate,  $endDate)
    {
        return LogIgd::where(
            DB::raw('LEFT(log_igd.datetime,10)'),
            '>=',
            date('Y-m-d', strtotime($startDate))
        )
            ->where(DB::raw('LEFT(log_igd.datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
            ->with('pasien')
            ->with('pendaftaran')
            ->with('dokter');
    }

    public function getByDate()
    {
        return LogIgd::orderBy('log_igd.datetime', 'asc')
            ->with('pasien')
            ->with('pendaftaran')
            ->with('dokter');
    }

    public function getByDateWithStatus($status_finalisasi)
    {
        return LogIgd::where('status', $status_finalisasi)
            ->with('pendaftaran')
            ->with('pasien')
            ->with('dokter')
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
