<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\LogBilling;
use App\RiwayatPasien;
use Symfony\Component\HttpFoundation\Request;
use Illuminate\Support\Facades\Auth;

class BillingRepository
{
    /**
     * Fungsi untuk membuat log billing
     * 
     * @param integer $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param integer $pasienId       menerima id pasien
     * 
     * @return mixed
     */
    public function create($idPendaftaran, $pasienId, $pasienType = 'pasien')
    {
        try {
            DB::beginTransaction();
            $billing = LogBilling::create(
                [
                    'log_pendaftaran_id' => $idPendaftaran,
                    'pasien_id' => $pasienId,
                    'user_id' => Auth::user()->id,
                    'pasien_type' => $pasienType
                ]
            );
            DB::commit();
            return $billing->id;
        } catch (\Exception $e) {
            DB::rollback();
            throw new $e;
        }
    }

    /**
     * Men-generate data report
     * 
     * @param String $startDate    menerima data tanggal awal
     * @param String $endDate      menerima data tanggal akhir
     * @param String $pasienId     menerima data pasien
     * @param Array  $listDataDone menerima data yang sudah bisa di eksport
     * 
     * @return mixed
     */
    public function getListDataReport($startDate, $endDate, $pasienId, $listDataDone)
    {
        return LogBilling::where(DB::raw('LEFT(`log_billing`.`created_at`, 10)'), '>=', date('Y-m-d', strtotime($startDate)))
            ->where(DB::raw('LEFT(`log_billing`.`created_at`, 10)'), '<=', date('Y-m-d', strtotime($endDate)))
            ->whereIn('log_pendaftaran_id', $listDataDone)
            ->where(DB::raw('CONVERT(log_billing.pasien_id, CHAR(10))'), 'like', '%' . $pasienId . '%')
            ->with('pasien:id,nomor_rm,nama,kelamin')
            ->with('logPendaftaran:id,nomor_pendaftaran,datetime')
            ->orderBy('log_billing.created_at', 'asc');
    }

    /**
     * Generate data billing
     * 
     * @param integer $logPendaftaranId Data id dari log pendaftaran
     * 
     * @return mixed
     */
    public function getListBilling($logPendaftaranId)
    {
        return LogBilling::where('deleted_at', '=', null)
            ->whereIn('log_pendaftaran_id', $logPendaftaranId)
            ->with('pasien:id,nomor_rm,nama,kelamin')
            ->with('pasien_luar')
            ->with('logPendaftaran:id,datetime,nomor_pendaftaran')
            ->with('riwayat_pasien:log_id');
    }

    /**
     * Fungsi untuk mendapatkan log pendaftaran id
     * 
     * @param $status Status data apakah done atau ready
     * 
     * @return mixed
     */
    public function getLogPendaftaranIdFromBilling($status)
    {
        return DB::select("SELECT log_pendaftaran_id FROM log_billing WHERE log_pendaftaran_id IN (SELECT log_pendaftaran_id FROM riwayat_pasien WHERE log_status = '$status' and log_type = 'Billing')");
    }

    /**
     * Fungsi untuk cek apakah data billing sudah done semua termasuk instalasi lainnya
     * 
     * @param $logPendaftaranId data log pendaftaran id
     * 
     * @return boolean
     */
    public function getReadyBillingId($logPendaftaranId)
    {
        return DB::select("SELECT a.log_pendaftaran_id FROM riwayat_pasien a WHERE a.log_type = 'Billing' and a.log_status = 'Ready' and a.log_pendaftaran_id = $logPendaftaranId and NOT EXISTS (SELECT * FROM riwayat_pasien WHERE log_pendaftaran_id = $logPendaftaranId and log_type NOT IN ('Billing', 'Farmasi', 'Pendaftaran', 'Radiologi') and log_status = 'Ready')");
    }

    /**
     * Fungsi untuk cek apakah data billing sudah done
     * 
     * @param $logPendaftaranId data log pendaftaran id
     * 
     * @return boolean
     */
    public function getDoneBillingId($logPendaftaranId)
    {
        return DB::select("SELECT log_pendaftaran_id FROM riwayat_pasien a WHERE a.log_type = 'Billing' and a.log_status = 'Done' and a.log_pendaftaran_id = $logPendaftaranId and NOT EXISTS (SELECT * FROM riwayat_pasien WHERE log_pendaftaran_id = $logPendaftaranId and log_type NOT IN ('Billing', 'Pendaftaran') and log_status = 'Ready')");
    }
}
