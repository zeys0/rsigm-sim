<?php

namespace App\Repositories;

interface LogRepository
{
    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail);
}
