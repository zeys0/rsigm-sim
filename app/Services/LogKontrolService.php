<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Repositories\LogKontrolRepository;
use Yajra\DataTables\DataTables;

use App\LogKontrol;

class LogKontrolService
{
    protected $logKontrolRepository;

    public function __construct(LogKontrolRepository $logKontrolRepository)
    {
        $this->logKontrolRepository = $logKontrolRepository;
    }

    /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     * @param $referensi
     */
    public function save(Request $request, String $logType, String $logTable, String $logID, String $logPendaftaranID)
    {
        $isExist = $this->logKontrolRepository->isExist($logPendaftaranID);

        if ($isExist == null) {
            $logKontrol = $this->logKontrolRepository->create($request, $logPendaftaranID, $logType, $logTable, $logID);
        } else {
            $logKontrol = $this->logKontrolRepository->update($request, $isExist->id);
        }

        return $logKontrol;
    }

    public function isExist(String $logPendaftaranID)
    {
        $isExist = $this->logKontrolRepository->isExist($logPendaftaranID);
        if ($isExist == null) {
            return false;
        }
        return true;
    }
}
