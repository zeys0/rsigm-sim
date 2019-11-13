<?php


namespace App\Services;


use App\LogOralScreening;
use App\Models\LogType;
use App\Models\StatusTransaksi;
use App\Repositories\RiwayatPasienRepository;

class OralScreeningService
{
    protected $riwayatPasienRepository;
    public function __construct(RiwayatPasienRepository $riwayatPasienRepository)
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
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

}
