<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogTindakan;
use DB;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use App\LogPeriode;
use App\LogPeriodeApproval;
use App\LaporanKeuangan;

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
                    MONTH(a.periode) as bulan,
                    YEAR(a.periode) as tahun,
                    keuangan.pendapatan as total_pendapatan,
                    keuangan.pengeluaran as total_pengeluaran,
                    GROUP_CONCAT(DISTINCT d.name, ' ', (
                        CASE
                            WHEN c.status_approve = 'Disetujui' THEN '<i class=\"fas fa-check text-success\"></i>'
                            ELSE ''
                        END
                    ), ' ' ORDER BY c.tingkat ASC SEPARATOR '<br>') as status
                FROM
                    log_periode a
                INNER JOIN (
                    SELECT b.log_periode_id, SUM(b.tarif_pembulatan) as pendapatan, SUM(b.jasa_medis) as pengeluaran
                    FROM laporan_keuangan b
                    GROUP BY b.log_periode_id
                    ) as keuangan
                    ON keuangan.log_periode_id = a.id
                INNER JOIN log_periode_approval c
                    ON c.log_periode_id = a.id
                INNER JOIN users d
                    ON c.karyawan_id = d.id
                GROUP BY bulan, tahun, status, total_pendapatan,total_pengeluaran
                ORDER BY bulan, tahun DESC
               "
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
                        return number_format($listDataBulanan->total_pendapatan);
                    }
                )
                ->addColumn(
                    'total_pengeluaran',
                    function ($listDataBulanan) {
                        return number_format($listDataBulanan->total_pengeluaran);
                    }
                )
                ->addColumn(
                    'status',
                    function ($listDataBulanan) {
                        return $listDataBulanan->status;
                    }
                )
                ->rawColumns(['periode', 'action', 'total_pengeluaran', 'total_pendapatan', 'status'])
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
                keuangan.b_tanggal as tanggal,
                keuangan.b_bulan as bulan,
                keuangan.b_tahun as tahun,
                keuangan.pendapatan as total_pendapatan,
                keuangan.pengeluaran as total_pengeluaran,
                GROUP_CONCAT(DISTINCT d.name, ' ', (
                    CASE
                        WHEN c.status_approve = 'Disetujui' THEN '<i class=\"fas fa-check text-success\"></i>'
                        ELSE ''
                    END
                ), ' ' ORDER BY c.tingkat ASC SEPARATOR '<br>') as status
            FROM 
                log_periode a
            INNER JOIN (
                SELECT 
                    DAY(b.created_at) as b_tanggal,
                    MONTH(b.created_at) as b_bulan,
                    YEAR(b.created_at) as b_tahun,
                    b.log_periode_id, SUM(b.tarif_pembulatan) as pendapatan, SUM(b.jasa_medis) as pengeluaran
                FROM laporan_keuangan b
                WHERE
                    YEAR(b.created_at) = $request->tahun AND
                    MONTH(b.created_at) = $request->bulan
                GROUP BY b_tanggal, b_bulan, b_tahun, b.log_periode_id
                ) as keuangan
            ON
                keuangan.log_periode_id = a.id
            INNER JOIN 
                log_periode_approval c
            ON 
                c.log_periode_id = a.id
            INNER JOIN
                users d
            ON
                c.karyawan_id = d.id
            GROUP BY tanggal, bulan, tahun, status, total_pendapatan,total_pengeluaran
            ORDER BY bulan, tahun DESC"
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
                    return number_format($listDataHarian->total_pendapatan);
                }
            )
            ->addColumn(
                'total_pengeluaran',
                function ($listDataHarian) {
                    return number_format($listDataHarian->total_pengeluaran);
                }
            )
            ->addColumn(
                'status',
                function ($listDataHarian) {
                    return $listDataHarian->status;
                }
            )
            ->rawColumns(['tanggal', 'total_pengeluaran', 'total_pendapatan', 'status'])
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
