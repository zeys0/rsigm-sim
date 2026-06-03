<?php

namespace App\Services;

use App\Models\LogType;
use App\Repositories\RiwayatPasienRepository;
use Illuminate\Http\Request;
use App\MasterUnit;

class RawatInapService
{
    protected $riwayatPasienRepository;
    protected $rekamMedisService;

    public function __construct(RiwayatPasienRepository $riwayatPasienRepository, RekamMedisService $rekamMedisService)
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->rekamMedisService = $rekamMedisService;
    }

    /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     */
    public function createRawatInap(int $pendaftaranId, int $userId, int $pasienId, int $unitId, Request $request)
    {
        $informasiUnit = MasterUnit::where('id', $unitId)->first();
        // $logId = LogRawatInap::create(
        //     [
        //         'log_pendaftaran_id' => $pendaftaranId,
        //         'datetime' => date('Y-m-d H:i:s'),
        //         'user_id' => $userId,
        //         'pasien_id' => $pasienId,
        //         'information' => '',
        //         'status' => StatusTransaksi::READY,
        //     ]
        // )->id;

        $logId = $this->rekamMedisService->create($request, $pendaftaranId, 'Rawat Inap', $informasiUnit, $pasienId, 'Ready')->id;


        return $this->riwayatPasienRepository->create(
            $pendaftaranId,
            $unitId,
            $pasienId,
            '',
            LogType::RAWAT_INAP,
            'log_rekam_medis',
            $logId,
            ''
        );
    }
}
