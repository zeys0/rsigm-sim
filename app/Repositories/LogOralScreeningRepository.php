<?php

namespace App\Repositories;

use App\LogOralScreening;

class LogOralScreeningRepository
{
    /**
     * Update data log OralScreening.
     *
     * @param int         $logOralScreeningId
     * @param string|null $information
     * @param string|null $status
     */
    public function update(int $logOralScreeningId, ?string $information, ?string $status)
    {
        LogOralScreening::where('id', '=', $logOralScreeningId)
            ->update(
                [
                    'information' => $information,
                    'status'      => $status,
                ]
            );
    }

    /**
     * Ambil data log OralScreening
     *
     * @param int $logOralScreeningId
     * @return mixed
     */
    public function get(int $logOralScreeningId)
    {
        return LogOralScreening::where('id', '=', $logOralScreeningId)->first();
    }
}
