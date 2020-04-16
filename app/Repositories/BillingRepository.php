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
    public function create($idPendaftaran, $pasienId)
    {
        try {
            DB::beginTransaction();
            $billing = LogBilling::create(
                [
                    'log_pendaftaran_id' => $idPendaftaran,
                    'pasien_id' => $pasienId,
                    'user_id' => Auth::user()->id,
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
     * @param String $startDate  menerima data tanggal awal
     * @param String $endDate    menerima data tanggal akhir
     * @param String $pasienId   menerima data pasien
     * 
     * @return mixed
     */
    public function getListDataReport($startDate, $endDate, $pasienId)
    {
        return LogBilling::where(DB::raw('LEFT(`log_billing`.`created_at`, 10)'), '>=', date('Y-m-d', strtotime($startDate)))
            ->where(DB::raw('LEFT(`log_billing`.`created_at`, 10)'), '<=', date('Y-m-d', strtotime($endDate)))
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
            ->with('logPendaftaran:id,datetime,nomor_pendaftaran');
    }

    /**
     * Fungsi untuk mendapatkan log pendaftaran id
     * 
     * @return mixed
     */
    public function getLogPendaftaranIdFromBilling()
    {
        //FIXME: kenapa disini tidak difilter langsung disini tidak difilter langsung dimana set
        return LogBilling::whereHas(
            'riwayat_pasien', 
            function ($query) {
                $query->where('log_status', '=', 'Ready');
            }
        )->get();
        // return LogBilling::where('deleted_at', '=', null)->get('log_pendaftaran_id');
    }

    /**
     * Fungsi untuk mendapatkan riwayat pasien berdasarkan log pendaftaran id
     * 
     * @param $logPendaftaranId data log pendaftaran id
     * 
     * @return boolean
     */
    public function getRiwayatPasien($logPendaftaranId)
    {
        return RiwayatPasien::where('deleted_at', '=', null)
            ->where('log_pendaftaran_id', '=', $logPendaftaranId)
            ->whereNotIn('log_type', ['Billing'])
            ->count();
    }

    /**
     * Fungsi untuk mendapatkan riwayat pasien berdasarkan log pendaftaran id yang done
     * 
     * @param $logPendaftaranId data log pendaftaran id
     * 
     * @return boolean
     */
    public function getRiwayatPasienDone($logPendaftaranId)
    {
        return RiwayatPasien::where('deleted_at', '=', null)
            ->where('log_pendaftaran_id', '=', $logPendaftaranId)
            ->where('log_status', '=', 'Done')
            ->whereNotIn('log_type', ['Billing'])
            ->count();
    }

    /**
     * Fungsi untuk cek apakah data billing sudah done
     * 
     * @param $logPendaftaranId data log pendaftaran id
     * 
     * @return boolean
     */
    public function checkBillingDone($logPendaftaranId)
    {
        return RiwayatPasien::where('deleted_at', '=', null)
            ->where('log_pendaftaran_id', '=', $logPendaftaranId)
            ->where('log_type', '=', 'Billing')
            ->first()->log_status;
    }
}
