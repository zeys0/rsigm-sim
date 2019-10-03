<?php

namespace App\Services;

use App\LogPendaftaran;
use App\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

use DB;

class PendaftaranService
{
    const INSTALASI_IGD = '1';
    const INSTALASI_RAWAT_INAP = '2';
    const INSTALASI_RAWAT_JALAN = '3';

    protected $riwayatPasienService;
    protected $igdService;
    protected $oralScreeningService;
    protected $pasienService;
    public function __construct(RiwayatPasienService $riwayatPasienService, IgdService $igdService, OralScreeningService $oralScreeningService, PasienService $pasienService)
    {
        $this->riwayatPasienService = $riwayatPasienService;
        $this->igdService = $igdService;
        $this->oralScreeningService = $oralScreeningService;
        $this->pasienService = $pasienService;
    }

    public function createPendaftaran(Request $request)
    {
        $pasienId = $request->pasien_id;
        if (empty($pasienId)) {
            $pasienId = $this->createPasien($request);
        }
        $pendaftaranId = $this->createLogPendaftaran($pasienId, $request->instalasi_id);

        switch ($request->instalasi_id) {
            case PendaftaranService::INSTALASI_IGD:
                $this->igdService->createLogIgd($pendaftaranId, $request->igd_type, Session::get('user_id'), $pasienId, $request->keluhan);
                if ($request->oral_screening == 'on') {
                    $this->oralScreeningService->createOralScreening($pendaftaranId, Session::get('user_id'), $pasienId);
                }
                break;
            case PendaftaranService::INSTALASI_RAWAT_INAP:

                break;
            case PendaftaranService::INSTALASI_RAWAT_JALAN:

                break;
            default:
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

        if ($this->pasienService->isPasienIdentityRegistered($request->ktp, $request->sim, $request->passport)) {
            throw new \Exception('Pasien sudah terdaftar');
        }
    }

    public function createPasien(Request $request)
    {
        $newNomorRm = $this->createNewNomorRm();
        return Pasien::create(
            [
                'nama' => $request->nama,
                'nomor_rm' => $newNomorRm,
                'alamat' => $request->alamat,
                'agama' => $request->agama,
                'golongan_darah' => $request->golongan_darah,
                'tanggal_lahir' => date('Y-m-d', strtotime($request->tanggal_lahir)),
                'kelamin' => $request->kelamin,
                'status_pernikahan' => $request->status_pernikahan,
                'pekerjaan' => $request->pekerjaan,
                'telp' => $request->telp,
                'ktp' => ((!empty($request->ktp)) ? $request->ktp : ''),
                'sim' => ((!empty($request->sim)) ? $request->sim : ''),
                'passport' => ((!empty($request->passport)) ? $request->passport : ''),
                'alergi' => $request->alergi,
            ]
        )->id;
    }

    public function createLogPendaftaran($pasienId, $instalasiId)
    {
        $nomorPendaftaran = $this->createNomorPendaftaran();
        $pendaftaranId = LogPendaftaran::create(
            [
                'nomor_pendaftaran' => $nomorPendaftaran,
                'pasien_id' => $pasienId,
                'nomor_rm' => '',
                'datetime' => date('Y-m-d H:i:s'),
                'user_id' => Session::get('user_id'),
                'instalasi_id' => $instalasiId,
            ]
        )->id;
        $this->riwayatPasienService->createRiwayatPasien($pendaftaranId, $pasienId, '', 'Pendaftaran', 'log_pendaftaran', $pendaftaranId, '');
        return $pendaftaranId;
    }

    protected function createNomorPendaftaran()
    {
        $defaultFormat = date('Ymd-');
        $getLastNomorPendaftaran = DB::table('log_pendaftaran')->select(DB::raw('IFNULL(MAX(nomor_pendaftaran),0) as id_max'))
            ->where('nomor_pendaftaran', 'like', '%'.$defaultFormat.'%')
            ->first();
        $resultNewNomorPendaftaran = $defaultFormat.str_pad(((int) (substr($getLastNomorPendaftaran->id_max, -4)) + 1), 4, '0', STR_PAD_LEFT);

        return $resultNewNomorPendaftaran;
    }

    protected function createNewNomorRm()
    {
        $defaultFormat = date('Y-m-');
        $getLastNomorRm = DB::table('pasien')->select(DB::raw('IFNULL(MAX(nomor_rm),0) as id_max'))
            ->where('nomor_rm', 'like', '%'.$defaultFormat.'%')
            ->first();
        $resultNewNomorRm = $defaultFormat.str_pad(((int) (substr($getLastNomorRm->id_max, -5)) + 1), 5, '0', STR_PAD_LEFT);

        return $resultNewNomorRm;
    }
}
