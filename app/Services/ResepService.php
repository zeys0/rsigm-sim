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

        if (isset($request->id_obat)) {
            $logResep = $this->logResepRepository->findOrCreateLogResep($idPendaftaran, $log_type, $log_table, $log_id, $request);
            $this->logResepRepository->createLogResepDetail($logResep->id, $request);

            $logFarmasi = LogFarmasi::where('log_pendaftaran_id', $idPendaftaran)->first();
            $this->logResepRepository->createLogFarmasiDetail($logFarmasi->id, $request);

            // // Insert Notification
            // if (!$this->notificationService->checkNotification($logResep['log_type'], $logResep['log_id'])) {
            //     $logFarmasiId = LogFarmasi::where('log_pendaftaran_id', $log_pendaftaran_id)->first();
            //     $dataToNotif = new stdClass();
            //     $dataToNotif->log_type = "Farmasi";
            //     $dataToNotif->log_id = $logFarmasiId->id;
            //     $dataToNotif->log_table = 'log_farmasi';
            //     $dataToNotif->title = "Spesialis #$spesialisId";
            //     $dataToNotif->deskripsi = "Resep baru ditambahkan";
            //     $dataToNotif->url = "/pendaftaran/$log_pendaftaran_id";

            //     $userFarmasi = User::where('users_groups_id', $this->notificationService::USER_GROUP_FARMASI)->get();

            //     foreach ($userFarmasi as $farmasi) {
            //         $dataToNotif->to_id = $farmasi->id;

            //         $this->notificationService->insert($dataToNotif);
            //     }
            // }

            return $logResep;
        }
        return null;
    }
}

