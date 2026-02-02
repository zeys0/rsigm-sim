<?php

namespace App\Services;

use App\LogRawatInap;
use App\Models\LogType;
use App\Models\StatusTransaksi;
use App\Repositories\LogRadiologiRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Repositories\RekamMedisRepository;
use Illuminate\Http\Request;
use App\MasterUnit;

class RawatInapService
{
    protected $riwayatPasienRepository;
    protected $rekamMedisRepository;

    public function __construct(RiwayatPasienRepository $riwayatPasienRepository, RekamMedisRepository $rekamMedisRepository)
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->rekamMedisRepository = $rekamMedisRepository;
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

        $logId =  $this->rekamMedisRepository->create($request, $pendaftaranId, 'Rawat Inap', $informasiUnit, $pasienId, 'Ready')->id;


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
