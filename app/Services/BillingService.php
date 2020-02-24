<?php

namespace App\Services;

use App\LogBilling;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Repositories\BillingRepository;


class BillingService
{
    protected $logBillingRepository;

    public function __construct(BillingRepository $BillingRepository)
    {
        $this->BillingRepository = $BillingRepository;
    }
    /**
     * Fungsi untuk membuat log Billing ketika mendaftar
     * 
     * @param integer $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param integer $pasienId      menerima pasien id
     * 
     * @return mixed
     */
    public function createLogBilling($idPendaftaran, $pasienId)
    {
        $billing = $this->BillingRepository->create($idPendaftaran, $pasienId);
    }
}
