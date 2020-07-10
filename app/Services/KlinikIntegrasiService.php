<?php

namespace App\Services;

use App\LogKlinikIntegrasi;
use App\Models\LogType;
use App\Models\StatusTransaksi;
use App\Repositories\RiwayatPasienRepository;

class KlinikIntegrasiService
{
    protected $riwayatPasienRepository;

    public function __construct(RiwayatPasienRepository $riwayatPasienRepository)
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
    }

    /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     */
    public function createKlinikIntegrasi(int $pendaftaranId, int $userId, int $pasienId, int $unitId)
    {
        $logId = LogKlinikIntegrasi::create(
            [
                'log_pendaftaran_id' => $pendaftaranId,
                'datetime' => date('Y-m-d H:i:s'),
                'user_id' => $userId,
                'pasien_id' => $pasienId,
                'unit_id'  => $unitId,
                'information' => '[]',
                'status' => StatusTransaksi::READY,
            ]
        )->id;

        return $this->riwayatPasienRepository->create(
            $pendaftaranId,
            $unitId,
            $pasienId,
            '',
            LogType::KLINIK_INTEGRASI,
            'log_klinik_integrasi',
            $logId,
            ''
        );
    }
}
