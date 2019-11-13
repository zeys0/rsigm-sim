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
     * @param int|null    $dokterId
     */
    public function update(int $logOralScreeningId, ?string $information)
    {
        LogOralScreening::where('id', '=', $logOralScreeningId)
            ->update(
                [
                    'information' => $information,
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
