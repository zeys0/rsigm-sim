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
    public function getSaldo($date, $deposit = null)
    {
        if ($deposit == null) {
            $saldo = LogDeposit::where(DB::raw('LEFT(`log_deposit`.`tanggal`, 10)'), '<=', date('Y-m-d', strtotime($date)))->sum('deposit_in');
        } else {
            $saldo = LogDeposit::where(DB::raw('LEFT(`log_deposit`.`tanggal`, 10)'), '<=', date('Y-m-d', strtotime($date)))->sum('deposit_in');
            $saldo -= $deposit;
        }
        return $saldo;
    }
}
