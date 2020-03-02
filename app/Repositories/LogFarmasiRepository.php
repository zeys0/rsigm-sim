<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\LogResepDetail; 
use App\LogFarmasi;
use App\LogFarmasiDetail; 
use Symfony\Component\HttpFoundation\Request;
use Illuminate\Support\Facades\Auth;

class LogFarmasiRepository
{
    /**
     * Fungsi untuk membuat log farmasi
     * 
     * @param integer $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * 
     * @return mixed
     */
    public function create($idPendaftaran)
    {
        try { 
            DB::beginTransaction();
            $farmasi = LogFarmasi::create(
                [
                    'log_pendaftaran_id' => $idPendaftaran,
                    'log_resep_id' => 0,
                    'user_id' => Auth::user()->id,
                ]
            );
            DB::commit();
            return $farmasi->id;
        } catch (\Exception $e) {
            DB::rollback();
            throw new $e;
        } 
    }

    public function getDataObat($id)
    {
        $logResep = LogFarmasi::where('log_pendaftaran_id', $id)->value('log_resep_id');
        $getObat = LogResepDetail::where('log_resep_id', $logResep)->get();
        dd($getObat);
        return $getObat;
    }

}
