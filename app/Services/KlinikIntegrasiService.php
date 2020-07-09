<?php

namespace App\Services;

use App\LogRawatInap;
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
        return ;
    }
}
