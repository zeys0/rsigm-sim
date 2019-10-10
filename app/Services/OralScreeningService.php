<?php


namespace App\Services;


use App\LogOralScreening;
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
    public function createOralScreening(int $pendaftaranId, int $userId, int $pasienId)
    {
        $information = [
            'ortodogram_awal' => '',
            'keterangan_diagnosa' => '',
            'keterangan_rujukan' => '',
        ];

        $logId = LogOralScreening::create(
            [
                'log_pendaftaran_id' => $pendaftaranId,
                'datetime' => date('Y-m-d H:i:s'),
                'user_id' => $userId,
                'pasien_id' => $pasienId,
                'evaluasi_hasil' => json_encode($information),
                'status' => 'Ready',
            ]
        )->id;

        $this->riwayatPasienRepository->createRiwayatPasien(
            $pendaftaranId,
            $pasienId,
            '',
            'Oral Screening',
            'log_oralscreening',
            $logId,
            ''
        );
    }

}
