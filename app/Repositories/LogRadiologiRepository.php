<?php

namespace App\Repositories;

use App\LogIgd;
use App\LogRadiologi;

class LogRadiologiRepository implements LogRepository
{
    /**
     * Ambil data log Radiologi
     *
     * @param int $radiologiId
     * @return mixed
     */
    public function get(int $radiologiId)
    {
        return LogRadiologi::where('id', '=', $radiologiId)->first();
    }

    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail)
    {
        return LogIgd::create(
            array_merge([
                'log_pendaftaran_id' => $pendaftaranId,
                'tanggal' => date('Y-m-d H:i:s'),
                'user_id' => $userId,
                'pasien_id' => $pasienId,
                'information' => json_encode(array()),
            ], $detail)
        );
    }
}
