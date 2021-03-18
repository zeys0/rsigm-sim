<?php

namespace App\Repositories;

use App\LogOralScreening;
use Illuminate\Support\Facades\DB;

class LogOralScreeningRepository
{
    /**
     * Update data log OralScreening.
     *
     * @param int         $logOralScreeningId mencari logOralScreeningId
     * @param string|null $information        informasi 
     * @param string|null $status             status dari pasien
     * 
     * @return none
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
     * @param int $logOralScreeningId mencari  logOralScreeningId
     * 
     * @return mixed
     */
    public function get(int $logOralScreeningId)
    {
        return LogOralScreening::where('id', '=', $logOralScreeningId)->first();
    }

    public function getByDate()
    {
        return LogOralScreening::orderBy('log_oral_screening.datetime', 'desc')
            ->with('pasien')
            ->with('pendaftaran:id,nomor_pendaftaran');
    }

    public function getByDateWithStatus($status_finalisasi)
    {
        return LogOralScreening::where('status', $status_finalisasi)
            ->orderBy('log_oral_screening.datetime', 'desc')
            ->with('pasien')
            ->with('pendaftaran:id,nomor_pendaftaran');
    }
    
    public function getInRangeWithStatusFilter($startDate, $endDate, $status_finalisasi, $pasienId)
    {
        if ($status_finalisasi == 'All') {
            return LogOralScreening::where(DB::raw('LEFT(log_oral_screening.datetime,10)'), '>=', date('Y-m-d', strtotime($startDate)))
                ->where(DB::raw('LEFT(log_oral_screening.datetime,10)'), '<=', date('Y-m-d', strtotime($endDate)))
                ->where(DB::raw('CONVERT(log_oral_screening.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%')
                ->with('pasien:id,nomor_rm,nama,kelamin')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('dokter:id,name');
        }
            
    }

}
