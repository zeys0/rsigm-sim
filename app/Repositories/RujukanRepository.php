<?php


namespace App\Repositories;

use App\Rujukan;

class RujukanRepository
{
    public function create(int $riwayatPasienAsalId, int $riwayatPasienRujukanId, string $dokterId, int $userId, string $description, string $dokterAsalId)
    {
        return Rujukan::create(
            [
                'dokter_asal_id'            => $dokterAsalId,
                'riwayat_pasien_asal_id'    => $riwayatPasienAsalId,
                'riwayat_pasien_rujukan_id' => $riwayatPasienRujukanId,
                'dokter_id'                 => $dokterId,
                'created_by'                => $userId,
                'description'               => $description
            ]
        );
    }
}
