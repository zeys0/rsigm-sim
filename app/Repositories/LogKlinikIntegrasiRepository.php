<?php

namespace App\Repositories;

use DB;
use App\LogKlinikIntegrasi;

class LogKlinikIntegrasiRepository implements LogRepository
{
    /**
     * Ambil data log Rawat Inap
     *
     * @param int $klinikIntegrasiId 
     * 
     * @return mixed
     */
    public function get(int $klinikIntegrasiId)
    {
        return LogKlinikIntegrasi::where('id', '=', $klinikIntegrasiId)->first();
    }

    /**
     * Membuat log Klinik Integrasi baru.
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
        return LogKlinikIntegrasi::create(
            array_merge(
                [
                    'log_pendaftaran_id'=> $pendaftaranId,
                    'datetime'          => date('Y-m-d H:i:s'),
                    'user_id'           => $userId,
                    'pasien_id'         => $pasienId,
                    'information'       => json_encode(array())
                ],
                $detail
            )
        );
    }

    /**
     * Update data log Klinik Integrasi.
     *
     * @param int         $logKlinikIntegrasi
     * @param string|null $information
     * @param int|null    $dokterId
     * @param string|null $status
     *  
     * @return none
     */
    public function update(int $logKlinikIntegrasi, ?string $information, ?int $dokterId, ?string $status = StatusTransaksi::READY)
    {
        LogKlinikIntegrasi::where('id', '=', $logKlinikIntegrasi)
            ->update(
                [
                    'information' => $information,
                    'supervisor_id' => $dokterId,
                    'status' => $status,
                ]
            );
    }


    /**
     * Mengambil data log Klinik Integrasi diantara 2 tanggal.
     *
     * @param string $startDate
     * @param string $endDate
     * @param string $poli      get nama poli
     *
     * @return mixed
     */
    public function getInRange($startDate, $endDate)
    {
        
        return LogKlinikIntegrasi::where(
            DB::raw('LEFT(`log_klinik_integrasi`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($startDate)
            )
        )
            ->where(
                DB::raw('LEFT(`log_klinik_integrasi`.`datetime`, 10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($endDate)
                )
            )
            ->with('pasien:id,nomor_rm,nama,kelamin')
            ->with('dokter:id,name')
            ->with('pendaftaran:id,nomor_pendaftaran'); 
    }


}