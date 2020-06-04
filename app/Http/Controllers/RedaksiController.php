<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class RedaksiController extends Controller
{
    /**
     * Halaman approval keuangan redaksi
     * 
     * @param $bulan menerima data bulan dalam angka
     * @param $tahun menerima data tahun
     * 
     * @return view
     */
    public function approvalKeuangan($month, $year)
    {
        $rekapBulanan = DB::select(
            "SELECT
                MONTH(created_at) as month,
                YEAR(created_at) as year,
                SUM(tarif_pembulatan) as total_pendapatan,
                SUM(jasa_medis) as total_pengeluaran,
                (SUM(tarif_pembulatan) - SUM(jasa_medis)) as laba_kotor
            FROM log_tindakan
            WHERE 
                MONTH(created_at) = $month AND
                YEAR(created_at) = $year
            GROUP BY
                MONTH(created_at),
                YEAR(created_at)"

        );
        return view('pages.laporan_keuangan.approval_keuangan', compact('month', 'year', 'rekapBulanan'));
    }
}
