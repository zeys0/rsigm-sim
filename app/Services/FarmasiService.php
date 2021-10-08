<?php

namespace App\Services;

use App\Models\LogType;
use App\Repositories\LogFarmasiRepository;
use App\Repositories\RiwayatPasienRepository;


class FarmasiService
{
    protected $riwayatPasienRepository;
    protected $LogFarmasiRepository;

    public function __construct(logFarmasiRepository $LogFarmasiRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        $this->LogFarmasiRepository = $LogFarmasiRepository;
        $this->riwayatPasienRepository = $riwayatPasienRepository;
    }

    /**
     * Fungsi untuk membuat log farmasi
     * 
     * @param integer $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param integer $unitId        menerima id unit
     * @param integer $pasienId      menerima id pasien
     * 
     * @return mixed
     */
    public function createLogFarmasi($idPendaftaran, $unitId, $pasienId)
    {
        $farmasi = $this->LogFarmasiRepository->create($idPendaftaran);

        return $this->riwayatPasienRepository->create(
            $idPendaftaran, 
            $unitId,
            $pasienId,
            '',
            LogType::FARMASI,
            'log_farmasi',
            $farmasi,
            ''
        );
    }
}
