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
            ->orderBy('log_billing.created_at', 'desc');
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
        return DB::select("SELECT a.log_pendaftaran_id FROM riwayat_pasien a WHERE a.log_type = 'Billing' and a.log_status = 'Ready' and a.log_pendaftaran_id = $logPendaftaranId and NOT EXISTS (SELECT * FROM riwayat_pasien WHERE log_pendaftaran_id = $logPendaftaranId and log_type NOT IN ('Billing', 'Farmasi', 'Pendaftaran', 'Radiologi', 'Oral Screening') and log_status = 'Ready')");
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

    /**
     * Fungsi untuk get data billing 
     * 
     * @return array
     */
    public function getDataBilling()
    {
        return DB::select(
            "select lb.log_pendaftaran_id, lp.nomor_pendaftaran, lp.datetime, lb.pasien_type, p.nomor_rm, p.nama, p.kelamin, mpl.nama as nama_pasien_luar, mpl.kelamin as kelamin_pasien_luar,
            sum(rp3.total_cost) as grand_total
            from log_billing lb
            join riwayat_pasien rp on lb.log_pendaftaran_id = rp.log_pendaftaran_id and rp.log_type = 'Billing' and rp.log_status = 'Ready'
            and not exists (select id from riwayat_pasien rp2 where rp2.log_pendaftaran_id = rp.log_pendaftaran_id and rp2.log_type not in ('Billing', 'Farmasi', 'Pendaftaran', 'Radiologi', 'Oral Screening')
            and rp2.log_status = 'Ready')
            join riwayat_pasien rp3 on lb.log_pendaftaran_id = rp3.log_pendaftaran_id and rp3.log_type <> 'Billing'
            join log_pendaftaran lp on lp.id = lb.log_pendaftaran_id
            join pasien p on p.id = lp.pasien_id
            left join master_pasien_luar mpl on mpl.id = lp.pasien_id
            group by lb.log_pendaftaran_id, lp.nomor_pendaftaran, lp.datetime, lb.pasien_type, p.nomor_rm, p.nama, p.kelamin, mpl.nama, mpl.kelamin"
        );
    }

    /**
     * Fungsi untuk get data billing 
     * 
     * @return array
     */
    public function getDataIdBilling()
    {
        return DB::select(
            "select lb.log_pendaftaran_id
            from log_billing lb
            join riwayat_pasien rp on lb.log_pendaftaran_id = rp.log_pendaftaran_id and rp.log_type = 'Billing' and rp.log_status = 'Ready'
            and not exists (select id from riwayat_pasien rp2 where rp2.log_pendaftaran_id = rp.log_pendaftaran_id and rp2.log_type not in ('Billing', 'Farmasi', 'Pendaftaran', 'Radiologi', 'Oral Screening')
            and rp2.log_status = 'Ready')
            join log_pendaftaran lp on lp.id = lb.log_pendaftaran_id
            join pasien p on p.id = lp.pasien_id
            left join master_pasien_luar mpl on mpl.id = lp.pasien_id"
        );
    }
}
