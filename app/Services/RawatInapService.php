<?php
namespace App\Services;

use App\LogRawatInap;
use App\Repositories\RiwayatPasienRepository;

class RawatInapService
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
    public function createRawatInap(int $pendaftaranId, int $userId, int $pasienId)
    {
        $information = array();

        $logId = LogRawatInap::create(
            [
                'log_pendaftaran_id'    => $pendaftaranId,
                'datetime'              => date('Y-m-d H:i:s'),
                'user_id'               => $userId,
                'pasien_id'             => $pasienId,
                'information'           => '[]',
                'status'                => 'Ready',
            ]
        )->id;

        $this->riwayatPasienRepository->createRiwayatPasien(
            $pendaftaranId,
            $pasienId,
            '',
            'Rawat Inap',
            'log_rawat_inap',
            $logId,
            ''
        );
    }

}
