<?php

namespace App\Services;

use App\Models\LogType;
use App\Repositories\LogIgdRepository;
use App\Repositories\RiwayatPasienRepository;
use Illuminate\Http\Request;
use Auth;
use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\Models\StatusTransaksi;
use DB;
use Datatables;

class IgdService
{
    protected $riwayatPasienRepository;
    protected $logIgdRepository;

    public function __construct(RiwayatPasienRepository $riwayatPasienRepository, LogIgdRepository $logIgdRepository)
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->logIgdRepository = $logIgdRepository;
    }

    public function createLogIgd(int $pendaftaranId, String $igdType, int $userId, int $pasienId, ?string $keluhan)
    {
        $igd = $this->logIgdRepository->create(
            $pendaftaranId,
            $userId,
            $pasienId,
            [
                'keluhan_utama' => $keluhan,
                'igd_type' => $igdType,
                'form_type' => $this->igdFormType($igdType),
            ]
        );

        return $this->riwayatPasienRepository->create(
            $pendaftaranId,
            $pasienId,
            '',
            LogType::IGD,
            'log_igd',
            $igd->id,
            ''
        );
    }

    public function update(Request $request)
    {
        $information = array_filter($request->all());
        unset($information['_token']);
        unset($information['_method']);
        unset($information['igd_id']);
        unset($information['keluhan_utama']);
        
        $this->logIgdRepository->update(
            $request->igd_id,
            json_encode($information),
            $request->dokter_id,
            $request->keluhan_utama,
            isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY
        );

        // Simpan Tindakan
        if (!empty($request->tindakan_id)) {
            $LogTindakanId = LogTindakan::create(
                [
                    'log_type'      => 'IGD',
                    'log_table'     => 'log_igd',
                    'log_id'        => $request->igd_id,
                    'tindakan_id'   => $request->tindakan_id,
                    'keterangan'    => $request->keterangan_tindakan,
                    'harga'         => 0,
                    'user_id'       => Auth::user()->id
                ]
            )->id;
            if (!empty($request->tenaga_medis_id)) {
                for ($i=0; $i < count($request->tenaga_medis_id); $i++) { 
                    LogTindakanKaryawan::create(
                        [
                            'log_tindakan_id'   => $LogTindakanId,
                            'karyawan_id'       => $request->tenaga_medis_id[$i],
                            'sebagai'           => 'Perawat'
                        ]
                    );
                }
            }
        }
    }

    private function igdFormType(String $igdType)
    {
        switch ($igdType) {
            case 'Dental':
                return 'IGD-Dental-2';
            case 'Umum':
                return 'IGD-Umum-1';
        }
    }
}
