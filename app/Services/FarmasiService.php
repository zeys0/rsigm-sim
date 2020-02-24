<?php

namespace App\Services;

use App\Repositories\LogFarmasiRepository;
use App\Repositories\RiwayatPasienRepository;

class FarmasiService
{
    protected $riwayatPasienRepository;
    protected $LogFarmasiRepository;

    public function __construct(logFarmasiRepository $LogFarmasiRepository, RiwayatPasienRepository $RiwayatPasienRepository)
    {
        $this->LogFarmasiRepository = $LogFarmasiRepository;
        // $this->riwayatPasienRepository = $riwayatPasienRepository;
    }

    /**
     * Fungsi untuk membuat log farmasi
     * 
     * @param integer $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param integer $idResep       menerima id resep
     * 
     * @return mixed
     */
    public function createLogFarmasi($idPendaftaran)
    {
        $farmasi = $this->LogFarmasiRepository->create($idPendaftaran);
    }
}
