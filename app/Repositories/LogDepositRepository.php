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
     * getDepositWithTindakanHistory untuk mendapatkan list history dengan tindakan
     *
     * @param integer|string    $mahasiswa_id   mahasiswa id
     * @param integer           $limit          limit
     * 
     * @return object
     */
    public function getDepositWithTindakanHistory($mahasiswa_id, $limit = null)
    {
        if ($limit != null) {
            return DB::select("SELECT 
            log_deposit.log_type, log_deposit.log_table, log_deposit.log_id, log_deposit.tanggal, log_deposit.deposit_in, log_deposit.deposit_out, log_deposit.sisa_saldo, log_deposit.mahasiswa_id,
            log_billing.log_pendaftaran_id, log_billing.total_bayar as total, 
            case 
                when log_deposit.log_type = 'Billing' then 
                    (select group_concat(nama_tindakan) from log_tindakan where log_tindakan.log_pendaftaran_id = log_billing.log_pendaftaran_id group by log_tindakan.log_pendaftaran_id)
                else 'Deposit masuk'
            end as tindakan
            from log_deposit 
            left join log_billing on log_billing.id = log_deposit.log_id
            where log_deposit.mahasiswa_id = $mahasiswa_id and log_deposit.deleted_at is null
            order by log_deposit.tanggal desc limit $limit");
        }

        return DB::select("SELECT 
        log_deposit.log_type, log_deposit.log_table, log_deposit.log_id, log_deposit.tanggal, log_deposit.deposit_in, log_deposit.deposit_out, log_deposit.sisa_saldo, log_deposit.mahasiswa_id,
        log_billing.log_pendaftaran_id, log_billing.total_bayar as total, 
        case 
            when log_deposit.log_type = 'Billing' then 
                (select group_concat(nama_tindakan) from log_tindakan where log_tindakan.log_pendaftaran_id = log_billing.log_pendaftaran_id group by log_tindakan.log_pendaftaran_id)
	        else 'Deposit masuk'
        end as tindakan
        from log_deposit 
        left join log_billing on log_billing.id = log_deposit.log_id
        where log_deposit.mahasiswa_id = $mahasiswa_id and log_deposit.deleted_at is null
        order by log_deposit.tanggal desc");
    }
}
