<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogTindakan;
use DB;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class RekapKeuanganController extends Controller
{
    /**
     * Halaman index rekap keuangan harian
     * 
     * @param $request menerima request
     * 
     * @return view
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $listDataBulanan = DB::select(
                "SELECT
                YEAR(created_at) as tahun,
                MONTH(created_at) as bulan,
                SUM(tarif_pembulatan) as total_pendapatan,
                SUM(jasa_medis) as total_pengeluaran,
                status_tindakan
            FROM
                log_tindakan 
            GROUP BY
                bulan, 
                tahun,
                status_tindakan
            ORDER BY
                YEAR(created_at),
                MONTH(created_at) DESC"
            );

            return DataTables::of($listDataBulanan)
                ->addColumn(
                    'periode',
                    function ($listDataBulanan) {
                        return Carbon::create(date('Y-m-d', strtotime(Carbon::createFromDate($listDataBulanan->tahun, $listDataBulanan->bulan))))->locale('id')->isoFormat('MMMM YYYY');
                    }
                )
                ->addColumn(
                    'action',
                    function ($listDataBulanan) {
                        return '<a href="' . url("rekapKeuanganHarian/" . $listDataBulanan->bulan . '/' . $listDataBulanan->tahun) . '" class="btn btn-xs btn-round btn-success">
                        <i class="la flaticon-search-2"></i>
                    </a>';
                    }
                )
                ->addColumn(
                    'total_pendapatan',
                    function ($listDataBulanan) {
                        return 'Rp' . number_format($listDataBulanan->total_pendapatan);
                    }
                )
                ->addColumn(
                    'total_pengeluaran',
                    function ($listDataBulanan) {
                        return 'Rp' . number_format($listDataBulanan->total_pengeluaran);
                    }
                )
                ->addColumn(
                    'status',
                    function ($listDataBulanan) {
                        return '';
                    }
                )
                ->rawColumns(['periode', 'action', 'total_pengeluaran', 'total_pendapatan'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('pages.laporan_keuangan.rekap_keuangan_bulan');
    }

    /**
     * Get data detail per periode
     * 
     * @param $request menerima data
     * 
     * @return view
     */
    public function getDataPerPeriode(Request $request)
    {
        $listDataHarian = DB::select(
            "SELECT 
                DAY(created_at) as tanggal,
                MONTH(created_at) as bulan, 
                YEAR(created_at) as tahun, 
                SUM(tarif_pembulatan) as total_pendapatan, 
                SUM(jasa_medis) as total_pengeluaran,
                status_tindakan
            FROM 
                log_tindakan 
            WHERE 
                MONTH(created_at) = $request->bulan 
                AND 
                YEAR(created_at) = $request->tahun 
            GROUP BY 
                tanggal, 
                bulan, 
                tahun,
                status_tindakan
            ORDER BY
                DAY(created_at),
                MONTH(created_at),
                YEAR(created_at) DESC"
        );

        return DataTables::of($listDataHarian)
            ->addColumn(
                'tanggal',
                function ($listDataHarian) {
                    return Carbon::create(date('Y-m-d', strtotime(Carbon::createFromDate($listDataHarian->tahun, $listDataHarian->bulan, $listDataHarian->tanggal))))->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'total_pendapatan',
                function ($listDataHarian) {
                    return 'Rp' . number_format($listDataHarian->total_pendapatan);
                }
            )
            ->addColumn(
                'total_pengeluaran',
                function ($listDataHarian) {
                    return 'Rp' . number_format($listDataHarian->total_pengeluaran);
                }
            )
            ->rawColumns(['tanggal', 'total_pengeluaran', 'total_pendapatan'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * Halaman detail per periode
     * 
     * @param $bulan menerima data bulan
     * @param $tahun menerima data tahun
     * 
     * @return view
     */
    public function dataPerPeriode($bulan, $tahun)
    {
        $periode = Carbon::create(date('Y-m-d', strtotime(Carbon::createFromDate($tahun, $bulan))))->locale('id')->isoFormat('MMMM YYYY');
        return view('pages.laporan_keuangan.rekap_keuangan_harian', compact('bulan', 'tahun', 'periode'));
    }
}
