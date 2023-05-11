<?php

namespace App\Repositories;

use Illuminate\Http\Request;
use App\LogKontrol;
use Illuminate\Database\Eloquent\Collection;

class LogKontrolRepository
{
    public function create(Request $request, String $logPendaftaranID, String $logType, String $logTable, String $logID)
    {
        return LogKontrol::create(
            [
                'log_pendaftaran_id'        => $logPendaftaranID,
                'log_type'                  => $logType,
                'log_table'                 => $logTable,
                'log_id'                    => $logID,
                'unit_id'                   => $request->unit_id,
                'dokter_id'                 => $request->dokter_id,
                'pasien_id'                 => $request->pasien_id,
                'tanggal_rencana_kontrol'   => date('Y-m-d H:i:s', strtotime($request->tanggal_kontrol)),
                'jam_rencana_kontrol'       => $request->jam_kontrol,
                'keterangan'                => $request->keterangan_kontrol,
                'tanggal_kunjungan'         => null
            ]
        );
    }

    /**
     * Summary of update
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return mixed
     */
    public function update(Request $request, String $id)
    {
        return LogKontrol::where('id', $id)
            ->update(
                [
                    'unit_id'                   => $request->unit_id,
                    'dokter_id'                 => $request->dokter_id,
                    'tanggal_rencana_kontrol'   => date('Y-m-d H:i:s', strtotime($request->tanggal_kontrol)),
                    'jam_rencana_kontrol'       => $request->jam_kontrol,
                    'keterangan'                => $request->keterangan_kontrol,
                    'tanggal_kunjungan'         => isset($request->tanggal_kunjungan) ? date('Y-m-d H:i:s', strtotime($request->tanggal_kunjungan)) : null
                ]
            );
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
     * @return Collection
     */
    public function isExist(String $logPendaftaranID)
    {
        $isExist = LogKontrol::where('log_pendaftaran_id', $logPendaftaranID)->first();
        return $isExist;
    }
}

