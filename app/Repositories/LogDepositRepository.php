<?php

namespace App\Repositories;

use Illuminate\Http\Request;
use App\LogDeposit;
use DB;

class LogDepositRepository
{
    /**
     * Get Riwayat Deposit
     *
     * @return object
     */
    public function getDepositHistory()
    {
        return LogDeposit::where('mahasiswa_id', '=', Auth()->user()->id)->where('deleted_at', '=', null);
    }

    /**
     * Get Riwayat Deposit User
     *
     * @return object
     */
    public function getDepositHistoryUser($id)
    {
        return LogDeposit::where('mahasiswa_id', '=', $id)->where('deleted_at', '=', null);
    }



    /**
     * Hitung saldo tiap transaksi
     *
     * @param $date    menerima tanggal saat itu, saldo akan dihitung sebelum tanggal ini
     * @param $deposit menerima data besarnya deposit
     *
     * @return number
     */
    public function getSaldo($date, $user = null, $deposit = null)
    {
        $saldo_in = LogDeposit::where([
                ['tanggal', '<=', $date],
                ['mahasiswa_id', '=', $user]
            ])->sum('deposit_in');


        $saldo_out = LogDeposit::where([
            ['tanggal', '<=', $date],
            ['mahasiswa_id', '=', $user]
        ])->sum('deposit_out');

        $saldo = $saldo_in - $saldo_out;

        return $saldo;
    }

    /**
     * Membuat log deposit untuk Top Up saldo mahasiswa
     *
     * @param integer $mahasiswaId
     * @param float   $saldo
     * @param float   $updatedSaldo saldo setelah top up
     * @param integer $userId
     *
     * @return \App\LogDeposit
     */
    public function createTopUp($mahasiswaId, $saldo, $updatedSaldo, $userId)
    {
        return LogDeposit::create([
            'mahasiswa_id' => $mahasiswaId,
            'tanggal'      => date('Y-m-d H:i:s'),
            'log_type'     => 'Top Up Deposit',
            'log_tabel'    => '',
            'log_id'       => 0,
            'keterangan'   => 'Top Up Deposit',
            'deposit_in'   => $saldo,
            'deposit_out'  => 0,
            'sisa_saldo'   => $updatedSaldo,
            'user_id'      => $userId,
        ]);
    }

    /**
     * Membuat log deposit untuk pembayaran billing
     *
     * @param integer $mahasiswaId
     * @param integer $logBillingId
     * @param float   $amount       jumlah yang diambil dari deposit
     * @param float   $updatedSaldo saldo setelah pembayaran
     * @param integer $userId
     *
     * @return \App\LogDeposit
     */
    public function createBillingPayment($mahasiswaId, $logBillingId, $amount, $updatedSaldo, $userId)
    {
        return LogDeposit::create([
            'mahasiswa_id' => $mahasiswaId,
            'log_type'     => 'Billing',
            'log_table'    => 'log_billing',
            'log_id'       => $logBillingId,
            'deposit_out'  => $amount,
            'tanggal'      => now(),
            'keterangan'   => 'Pembayaran Kunjungan',
            'sisa_saldo'   => $updatedSaldo,
            'user_id'      => $userId,
        ]);
    }

    /**
     * getDepositWithTindakanHistory untuk mendapatkan list history dengan tindakan
     *
     * @param integer|string    $mahasiswa_id   mahasiswa id
     * @param integer           $limit          limit
     *
     * @return object
     */
    public function getDepositWithTindakanHistory($mahasiswa_id, $limit = null)
    {
        $queryLimit = "";
        if ($limit != null) {
            $queryLimit = "limit $limit";
        }
        $queryString = "SELECT
                            log_deposit.id, log_deposit.log_type, log_deposit.log_table, log_deposit.log_id, log_deposit.tanggal, log_deposit.deposit_in, log_deposit.deposit_out, log_deposit.sisa_saldo, log_deposit.mahasiswa_id,
                            log_billing.log_pendaftaran_id, log_billing.total_bayar as total,
                            case
                                when log_deposit.log_type = 'Billing' then
                                    (select group_concat(nama_tindakan) from log_tindakan where log_tindakan.log_pendaftaran_id = log_billing.log_pendaftaran_id group by log_tindakan.log_pendaftaran_id)
                                else 'Deposit masuk'
                            end as tindakan
                        from log_deposit
                        left join log_billing on log_billing.id = log_deposit.log_id
                        where log_deposit.mahasiswa_id = $mahasiswa_id and log_deposit.deleted_at is null
                        order by log_deposit.tanggal desc $queryLimit";
        return DB::select($queryString);
    }
}
