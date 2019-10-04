<?php

namespace App\Services;

use App\Repositories\LogPendaftaranRepository;
use App\Repositories\PasienRepository;
use App\Repositories\RiwayatPasienRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

use DB;

class PendaftaranService
{
    const INSTALASI_IGD = '1';
    const INSTALASI_RAWAT_INAP = '2';
    const INSTALASI_RAWAT_JALAN = '3';

    protected $riwayatPasienRepository;
    protected $igdService;
    protected $oralScreeningService;
    protected $pasienRepository;
    protected $logPendaftaranRepository;

    public function __construct(
        RiwayatPasienRepository $riwayatPasienRepository,
        LogPendaftaranRepository $logPendaftaranRepository,
        IgdService $igdService,
        OralScreeningService $oralScreeningService,
        PasienRepository $pasienRepository
    ) {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->igdService = $igdService;
        $this->oralScreeningService = $oralScreeningService;
        $this->pasienRepository = $pasienRepository;
        $this->logPendaftaranRepository = $logPendaftaranRepository;
    }

    public function createPendaftaran(Request $request)
    {
        $pasienId = $request->pasien_id;
        if (empty($pasienId)) {
            $pasienId = $this->pasienRepository->createPasien($request);
        }
        $pendaftaranId = $this->createLogPendaftaran($pasienId, $request->instalasi_id);

        switch ($request->instalasi_id) {
            case PendaftaranService::INSTALASI_IGD:
                $this->igdService->createLogIgd($pendaftaranId, $request->igd_type, Session::get('user_id'), $pasienId, $request->keluhan);
                break;
            case PendaftaranService::INSTALASI_RAWAT_INAP:

                break;
            case PendaftaranService::INSTALASI_RAWAT_JALAN:

                break;
            default: break;
        }

        if ($request->oral_screening == 'on') {
            $this->oralScreeningService->createOralScreening($pendaftaranId, Session::get('user_id'), $pasienId);
        }

        return $pasienId;
    }

    public function validateNewPasien(Request $request)
    {
        if (!empty($request->pasien_id)) {
            return;
        }

        if (empty($request->ktp) && empty($request->sim) && empty($request->passport)) {
            throw new \Exception('Setidaknya harus memiliki satu Tanda Pengenal (KTP/SIM/Passport).');
        }

        if ($this->pasienRepository->isPasienIdentityRegistered($request->ktp, $request->sim, $request->passport)) {
            throw new \Exception('Pasien sudah terdaftar');
        }
    }

    public function createLogPendaftaran($pasienId, $instalasiId)
    {
        $pendaftaranId = $this->logPendaftaranRepository->createLogPendaftaran(
            $pasienId,
            $instalasiId
        )->id;
        $this->riwayatPasienRepository->createRiwayatPasien(
            $pendaftaranId,
            $pasienId,
            '',
            'Pendaftaran',
            'log_pendaftaran',
            $pendaftaranId,
            ''
        );
        return $pendaftaranId;
    }
}
