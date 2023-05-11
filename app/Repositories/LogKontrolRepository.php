<?php

namespace App\Repositories;

use Illuminate\Http\Request;
use App\LogKontrol;

class LogKontrolRepository
{
    public function create()
    {
        return LogKontrol::create(
            [

            ]
        );
    }

    public function update($id)
    {
        return LogDeposit::where('mahasiswa_id', '=', $id)->where('deleted_at', '=', null);
    }

    /**
     * Summary of delete
     * @param mixed $id
     * @return boolean
     */
    public function delete(String $id)
    {
        $delete = LogKontrol::where('id', $id)->delete();
        return $delete;
    }

    /**
     * Summary of ifExits
     * @param mixed $logPendaftaranID
     * @return boolean
     */
    public function isExist(String $logPendaftaranID)
    {
        $isExist = LogKontrol::where('log_pendaftaran_id', $logPendaftaranID)->first();
        if ($isExist == null) {
            return false;
        }
        return true;
    }
}

