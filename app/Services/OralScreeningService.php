<?php


namespace App\Services;


use App\LogOralScreening;

class OralScreeningService
{
    protected $riwayatPasienService;
    public function __construct(RiwayatPasienService $riwayatPasienService)
    {
        $this->riwayatPasienService = $riwayatPasienService;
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
                'riwayat_id' => 0,
                'tanggal' => date('Y-m-d H:i:s'),
                'user_id' => $userId,
                'pasien_id' => $pasienId,
                'evaluasi_hasil' => json_encode($information),
                'status' => 'Ready',
            ]
        )->id;

        $this->riwayatPasienService->createRiwayatPasien($pendaftaranId, $pasienId, '', 'Oral Screening', 'log_oralscreening', $logId, '');
    }

}
