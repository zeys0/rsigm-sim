<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\LogBilling;
use Symfony\Component\HttpFoundation\Request;
use Illuminate\Support\Facades\Auth;

class BillingRepository
{
    /**
     * Fungsi untuk membuat log billing
     * 
     * @param integer $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param integer $idResep       menerima id resep
     * @param Request $request       menerima data request
     * 
     * @return mixed
     */
    public function create($idPendaftaran, $pasienId)
    {
        try {
            DB::beginTransaction();
            LogBilling::create(
                [
                    'log_pendaftaran_id' => $idPendaftaran,
                    'pasien_id' => $pasienId,
                    'user_id' => Auth::user()->id,
                ]
            );
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw new $e;
        }
    }
}
