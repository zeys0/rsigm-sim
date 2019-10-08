<?php

namespace App\Repositories;

use App\LogRadiologi;
use Debugbar;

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
        Debugbar::info($detail);
        Debugbar::info(array_merge([
            'log_pendaftaran_id' => $pendaftaranId,
            'datetime' => date('Y-m-d H:i:s'),
            'user_id' => $userId,
            'pasien_id' => $pasienId,
            'information' => json_encode(array()),
        ], $detail));
        return LogRadiologi::create(
            array_merge([
                'log_pendaftaran_id' => $pendaftaranId,
                'datetime' => date('Y-m-d H:i:s'),
                'user_id' => $userId,
                'pasien_id' => $pasienId,
                'information' => json_encode(array()),
            ], $detail)
        );
    }
}
