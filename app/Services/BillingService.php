<?php

namespace App\Services;

use App\LogBilling;
use App\Models\LogType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Repositories\BillingRepository;
use App\Repositories\RiwayatPasienRepository;


class BillingService
{
    protected $logBillingRepository;
    protected $riwayatPasienRepository;

    public function __construct(BillingRepository $BillingRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        $this->logBillingRepository = $BillingRepository;
        $this->riwayatPasienRepository = $riwayatPasienRepository;
    }
    /**
     * Fungsi untuk membuat log Billing ketika mendaftar
     * 
     * @param integer $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param integer $pasienId      menerima pasien id
     * 
     * @return mixed
     */
    public function createLogBilling($idPendaftaran, $unitId, $pasienId, $pasienType = 'pasien')
    {
        $billing = $this->logBillingRepository->create($idPendaftaran, $pasienId, $pasienType);

        return $this->riwayatPasienRepository->create(
            $idPendaftaran,
            $unitId,
            $pasienId,
            '',
            LogType::BILLING,
            'log_billing',
            $billing,
            '',
            null,
            null,
            $pasienType
        );
    }

    /**
     * Fungsi untuk mendapatkan semua (sum) total cost
     * 
     * @param integer $pendaftaranid menerima id pendafataran
     * 
     * @return integer
     */
    public function getAllTotalCost($pendaftaranid)
    {
        $sumCost = LogBilling::select(DB::raw('SUM(total_cost) as total_cost'))
            ->where('log_pendaftaran_id', '=', $pendaftaranid);

        return $sumCost->total_cost;
    }
}
