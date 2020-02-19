<?php

namespace App\Repositories;

use App\LogRawatInap;
use App\Models\StatusTransaksi;
use Debugbar;
use DB;

class RawatInapRepository implements LogRepository
{
    /**
     * Ambil data log Rawat Inap
     *
     * @param int $rawatInapId 
     * 
     * @return mixed
     */
    public function get(int $rawatInapId)
    {
        return LogRawatInap::where('id', '=', $rawatInapId)->first();
    }

    /**
     * Mengambil data log radiologi diantara 2 tanggal.
     *
     * @param string $startDate
     * @param string $endDate
     *
     * @return mixed
     */
    public function getInRange($startDate, $endDate)
    {
        return LogRawatInap::where(
            DB::raw('LEFT(`log_rawat_inap`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($startDate)
            )
        )
            ->where(
                DB::raw('LEFT(`log_rawat_inap`.`datetime`, 10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($endDate)
                )
            )
            ->with('pasien')
            ->with('dokter')
            ->with('kamar.kamar_type')
            ->with('pendaftaran:id,nomor_pendaftaran'); 
    }

    public function getInRangeWithStatusFilter($startDate, $endDate, $status_finalisasi, $dokterId, $pasienId)
    {
        if ($status_finalisasi == 'All') {
            return LogRawatInap::where(DB::raw('LEFT(log_rawat_inap.datetime,10)'), '>=', date('Y-m-d', strtotime($startDate)))
                ->where(DB::raw('LEFT(log_rawat_inap.datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
                ->where(DB::raw('CONVERT(log_rawat_inap.dokter_id, CHAR(10))'), 'like', '%' . $dokterId . '%')
                ->where(DB::raw('CONVERT(log_rawat_inap.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%')
                ->with('pasien:id,nomor_rm,nama,kelamin')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('dokter:id,nama');
        }



    }

    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail)
    {
        return LogRawatInap::create(
            array_merge(
                [
                'log_pendaftaran_id'    => $pendaftaranId,
                'datetime'              => date('Y-m-d H:i:s'),
                'user_id'               => $userId,
                'pasien_id'             => $pasienId,
                'information'           => json_encode(array()),
                'status'                => StatusTransaksi::READY,
                ], 
                $detail
            )
        );
    }

    /**
     * Update data log Radiologi.
     *
     * @param int         $logRadiologiId
     * @param string|null $information
     * @param int|null    $dokterId
     * 
     * @return none
     */
    public function update(int $logRadiologiId, ?string $information, ?int $dokterId)
    {
        LogRawatInap::where('id', '=', $logRadiologiId)
            ->update(
                [
                    'information' => $information,
                    'dokter_id' => $dokterId,
                ]
            );
    }
}
