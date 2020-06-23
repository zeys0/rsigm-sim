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
}
