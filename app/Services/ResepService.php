<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Repositories\LogResepRepository;
use App\LogFarmasi;
use App\LogResep;

class ResepService
{
    protected $logResepRepository;

    public function __construct(
        LogResepRepository $logResepRepository
    )
    {
        $this->logResepRepository = $logResepRepository;
    }

    public function createLogResep($idPendaftaran, $log_type, $log_table, $log_id, Request $request)
    {
        $this->logResepRepository->deleteLogResepDetailByPendaftaranId($idPendaftaran);
        $this->logResepRepository->deleteLogFarmasiDetailByPendaftaranId($idPendaftaran);

        if ($request->has('id_obat') || $request->has('racikan_items')) {
            $logResep = $this->logResepRepository->findOrCreateLogResep($idPendaftaran, $log_type, $log_table, $log_id, $request);
            
            // Simpan ke LogResepDetail (tunggal dan racikan)
            $this->logResepRepository->createLogResepDetailWithRacikan($logResep->id, $request);

            $logFarmasi = LogFarmasi::where('log_pendaftaran_id', $idPendaftaran)->first();
            
            // Simpan ke LogFarmasiDetail (tunggal dan racikan placeholder)
            $this->logResepRepository->createLogFarmasiDetail($logFarmasi->id, $request);

            return $logResep;
        }
        return null;
    }
}

