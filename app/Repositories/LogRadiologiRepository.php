<?php

namespace App\Repositories;

use App\LogRadiologi;

class LogRadiologiRepository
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
}
