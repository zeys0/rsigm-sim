<?php

namespace App\Repositories;

use App\Helpers\CustomHelpers;
use Illuminate\Support\Facades\DB;
use App\LogBilling;
use App\LogBillingBayar;
use App\LogTindakan;
use App\RiwayatPasien;
use App\Users;
use App\Repositories\LogDepositRepository;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;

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
        return DB::select(
            "SELECT log_pendaftaran_id
            FROM log_billing
            WHERE log_pendaftaran_id IN (
                SELECT log_pendaftaran_id
                FROM riwayat_pasien
                WHERE log_status ='$status' AND log_type = 'Billing'
                AND deleted_at IS NULL
            ) AND deleted_at IS NULL;"
        );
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
        return DB::select("SELECT log_pendaftaran_id FROM riwayat_pasien a WHERE a.log_type = 'Billing' and a.log_status = 'Done' and a.log_pendaftaran_id = $logPendaftaranId and NOT EXISTS (SELECT * FROM riwayat_pasien WHERE log_pendaftaran_id = $logPendaftaranId and log_type NOT IN ('Billing', 'Pendaftaran', 'Oral Screening', 'Radiologi') and log_status = 'Ready')");
    }

    /**
     * Fungsi untuk get data billing
     *
     * @return array
     */
    public function getDataBilling($request)
    {
        $tanggalAwal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggalAkhir = Carbon::parse($request->tanggal_akhir)->endOfDay()->format("Y-m-d H:i:s");

        return DB::select(
            "SELECT lb.log_pendaftaran_id, lp.nomor_pendaftaran, lp.datetime, lb.pasien_type, mu.unit,
                p.nomor_rm, IF(STRCMP(p.nama, '~') != 0, p.nama, rm.pasien) as nama, p.kelamin, sum(lt.total_tarif) AS grand_total
            FROM log_billing lb
                JOIN riwayat_pasien rp ON lb.log_pendaftaran_id = rp.log_pendaftaran_id
                    AND rp.log_type = 'Billing' AND rp.log_status = 'Ready'
                INNER JOIN log_tindakan lt ON lt.log_pendaftaran_id = lb.log_pendaftaran_id AND lt.deleted_at IS NULL
                JOIN log_pendaftaran lp ON lp.id = lb.log_pendaftaran_id
                JOIN pasien p ON p.id = lp.pasien_id
                LEFT JOIN log_rekam_medis rm ON rm.log_pendaftaran_id = lb.log_pendaftaran_id
                LEFT JOIN master_unit mu ON mu.id = lp.unit_id
                WHERE lp.datetime >= :start_date AND lp.datetime <= :end_date
                GROUP BY
                lb.log_pendaftaran_id, lp.nomor_pendaftaran, lp.datetime,
                lb.pasien_type, p.nomor_rm, p.nama, p.kelamin, rm.pasien, mu.unit",
            ['start_date' => $tanggalAwal, 'end_date' => $tanggalAkhir]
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
            join riwayat_pasien rp ON lb.log_pendaftaran_id = rp.log_pendaftaran_id and rp.log_type = 'Billing' and rp.log_status = 'Ready'
            and not exists (select id from riwayat_pasien rp2 where rp2.log_pendaftaran_id = rp.log_pendaftaran_id and rp2.log_type not in ('Billing', 'Farmasi', 'Pendaftaran', 'Radiologi', 'Oral Screening')
            and rp2.log_status = 'Ready')
            join log_pendaftaran lp ON lp.id = lb.log_pendaftaran_id
            join pasien p ON p.id = lp.pasien_id"
        );
    }

    /**
     * Finalisasi billing: set status Done pada LogBilling
     *
     * @param integer $logPendaftaranId
     * @param integer $userId
     *
     * @return void
     */
    public function finalizeBilling($logPendaftaranId, $userId)
    {
        LogBilling::where('log_pendaftaran_id', '=', $logPendaftaranId)
            ->update([
                'status'  => 'Done',
                'user_id' => $userId,
            ]);
    }

    public function insertBillingBayar(Request $request)
    {
        $logBillingBayar = LogBillingBayar::create(
            [
                'log_pendaftaran_id' => $request->log_pendaftaran_id,
                'log_billing_id' => $request->log_billing_id,
                'pasien_id' => $request->pasien_id,
                'pembayaran_tanggal' => Date::now(),
                'pembayaran_total' => CustomHelpers::parseNumber($request->pembayaran_total),
                'pembayaran_diskon' => CustomHelpers::parseNumber($request->pembayaran_diskon),
                'pembayaran_bersih' => CustomHelpers::parseNumber($request->pembayaran_bersih),
                'pembayaran_jenis' => $request->metode_pembayaran,
                'pembayaran_debit_bank' => 'Deposit',
                'pembayaran_tunai' => isset($request->dengan_deposit) ? 0 : CustomHelpers::parseNumber($request->pembayaran_tunai),
                'pembayaran_debit_nominal' => isset($request->dengan_deposit) ? CustomHelpers::parseNumber($request->pembayaran_non_tunai) : 0,
                'pembayaran_status' => 'Done',
            ]
        );

        $total = LogBillingBayar::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)->where('log_billing_id', '=', $request->log_billing_id)
            ->sum(DB::raw('pembayaran_debit_nominal + pembayaran_tunai'));

        LogBilling::where('id', $request->log_billing_id)->update(
            [
                'pembayaran_total' => CustomHelpers::parseNumber($request->pembayaran_total),
                'pembayaran_diskon' => CustomHelpers::parseNumber($request->pembayaran_diskon),
                'pembayaran_bersih' => CustomHelpers::parseNumber($request->pembayaran_bersih),
                'total_bayar' => $total,
                'user_id' => Auth::user()->id,
                'pembayaran_jenis' => $request->metode_pembayaran
            ]
        );

        if ($request->dengan_deposit) {
            Users::where('id', '=', $request->mahasiswa_id)->decrement('deposit', CustomHelpers::parseNumber($request->pembayaran_non_tunai));

            $updatedSaldo = Users::where('id', '=', $request->mahasiswa_id)->first()->deposit;

            (new LogDepositRepository)->createBillingPayment(
                $request->mahasiswa_id,
                $request->log_billing_id,
                CustomHelpers::parseNumber($request->pembayaran_non_tunai),
                $updatedSaldo,
                Auth::user()->id
            );
        }


        LogTindakan::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)->update(
            [
                'status_tindakan' => 'Done',
            ]
        );

        return $logBillingBayar;
    }
}
