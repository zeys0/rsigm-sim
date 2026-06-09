<?php

namespace App\Repositories;

use App\LogRekamMedis;
use Illuminate\Support\Facades\DB;

class LogRekamMedisRepository
{
    public function get(int $id, string $tipe = null): ?LogRekamMedis
    {
        return LogRekamMedis::where('id', $id)
            ->when($tipe, function ($q) use ($tipe) {
                return $q->where('tipe', $tipe);
            })
            ->first();
    }

    public function getOrFail(int $id, string $tipe = null): LogRekamMedis
    {
        return LogRekamMedis::where('id', $id)
            ->when($tipe, function ($q) use ($tipe) {
                return $q->where('tipe', $tipe);
            })
            ->firstOrFail();
    }

    public function getByPendaftaran(int $pendaftaranId, string $tipe = null): ?LogRekamMedis
    {
        return LogRekamMedis::where('log_pendaftaran_id', $pendaftaranId)
            ->when($tipe, function ($q) use ($tipe) {
                return $q->where('tipe', $tipe);
            })
            ->first();
    }

    /**
     * Query builder data dalam rentang tanggal untuk tipe tertentu.
     *
     * @param string $dateColumn kolom tanggal yang difilter (default: tanggal_mulai)
     */
    public function getInRange(string $startDate, string $endDate, string $tipe, array $with = [], string $dateColumn = 'tanggal_mulai')
    {
        $query = LogRekamMedis::where('tipe', $tipe)
            ->where(DB::raw("LEFT(`log_rekam_medis`.`{$dateColumn}`, 10)"), '>=', date('Y-m-d', strtotime($startDate)))
            ->where(DB::raw("LEFT(`log_rekam_medis`.`{$dateColumn}`, 10)"), '<=', date('Y-m-d', strtotime($endDate)));

        if (!empty($with)) {
            $query->with($with);
        }

        return $query;
    }

    public function create(array $data): LogRekamMedis
    {
        return LogRekamMedis::create($data);
    }

    public function updateById(int $id, array $data, string $tipe = null): void
    {
        LogRekamMedis::where('id', $id)
            ->when($tipe, function ($q) use ($tipe) {
                return $q->where('tipe', $tipe);
            })
            ->update($data);
    }
}
