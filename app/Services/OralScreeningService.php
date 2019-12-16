<?php

namespace App\Services;

use App\LogOralScreening;
use App\LogOdontogram;
use App\LogOdontogramDetail;
use App\Models\LogType;
use App\Models\StatusTransaksi;
use App\Repositories\LogOralScreeningRepository;
use App\Repositories\RiwayatPasienRepository;
use Illuminate\Http\Request;
use Auth;

class OralScreeningService
{
    protected $riwayatPasienRepository;
    protected $logOralScreeningRepository;

    public function __construct(RiwayatPasienRepository $riwayatPasienRepository, LogOralScreeningRepository $logOralScreeningRepository)
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->logOralScreeningRepository = $logOralScreeningRepository;
    }

    /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     * @param $referensi
     */
    public function createOralScreening(int $pendaftaranId, int $userId, int $pasienId, String $tipePasien)
    {
        $logId = LogOralScreening::create(
            [
                'log_pendaftaran_id'    => $pendaftaranId,
                'tipe_pasien'           => $tipePasien,
                'datetime'              => date('Y-m-d H:i:s'),
                'user_id'               => $userId,
                'pasien_id'             => $pasienId,
                'information'           => '[]',
                'status'                => StatusTransaksi::READY,
            ]
        )->id;
        
        return  $this->riwayatPasienRepository->create(
            $pendaftaranId,
            $pasienId,
            '',
            LogType::ORAL_SCREENING,
            'log_oral_screening',
            $logId,
            ''
        );
    }

    /**
     * @param Request $request
     */
    public function update(Request $request)
    {
        $information = array_filter($request->all());
        unset($information['_token']);
        unset($information['_method']);
        
        $this->logOralScreeningRepository->update(
            $request->oral_screening_id,
            json_encode($information),
            isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY,
        );

        $logOdontogramId = LogOdontogram::create(
            [
                'log_type'      => 'Oral Screening',
                'log_table'     => 'log_oral_screening',
                'log_id'        => $request->oral_screening_id,
                'keterangan'    => 'Odontogram',                      //Odontogram atau Mukosa
                'user_id'       => Auth::user()->id
            ]
        )->id;

        if (isset($request->diagnosa_id)) {
            $posisiGigi     = $request->posisi_gigi;
            $diagnosaId     = $request->diagnosa_id;
            
            for ($i=0; $i < count($diagnosaId); $i++) { 
                if ($diagnosaId[$i]<>null) {
                    LogOdontogramDetail::create(
                        [
                            'log_odontogram_id'     => $logOdontogramId,
                            'posisi_gigi'           => $posisiGigi[$i],
                            'diagnosa_id'           => $diagnosaId[$i]
                        ]
                    );
                }
            }
        }

        $logMukosaId = LogOdontogram::create(
            [
                'log_type'      => 'Oral Screening',
                'log_table'     => 'log_oral_screening',
                'log_id'        => $request->oral_screening_id,
                'keterangan'    => 'Mukosa',                      //Odontogram atau Mukosa
                'user_id'       => Auth::user()->id
            ]
        )->id;

        if (isset($request->keterangan_mukosa)) { 
            $mukosaNomor        = $request->mukosa_nomor;
            $keteranganMukosa   = $request->keterangan_mukosa;
            
            for ($i=0; $i < count($keteranganMukosa); $i++) { 
                if ($keteranganMukosa[$i]<>null) {
                    LogOdontogramDetail::create(
                        [
                            'log_odontogram_id'             => $logMukosaId,
                            'posisi_gigi'                   => $mukosaNomor[$i],
                            'keterangan_odontogram_detail'  => $keteranganMukosa[$i]
                        ]
                    );
                }
            }
        }
    }

}
