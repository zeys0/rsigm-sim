<?php


namespace App\Repositories;

use App\Rujukan;

class RujukanRepository
{
    public function create(int $riwayatPasienAsalId, int $riwayatPasienRujukanId, int $userId, string $description )
    {
        return Rujukan::create(
            [
                'riwayat_pasien_asal_id'    => $riwayatPasienAsalId,
                'riwayat_pasien_rujukan_id' => $riwayatPasienRujukanId,
                'created_by'                => $userId,
                'description'               => $description
            ]
        );
    }
}
