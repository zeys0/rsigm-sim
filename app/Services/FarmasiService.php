<?php

namespace App\Services;

use App\Repositories\LogFarmasiRepository;

class FarmasiService
{
    protected $riwayatPasienRepository;
    protected $LogFarmasiRepository;

    public function __construct(logFarmasiRepository $LogFarmasiRepository)
    {
        $this->LogFarmasiRepository = $LogFarmasiRepository;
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
