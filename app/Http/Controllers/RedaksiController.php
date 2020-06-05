<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SettingApproval;
use App\LogTindakan;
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
                (SUM(tarif_pembulatan) - SUM(jasa_medis)) as laba_kotor,
                status_tindakan
            FROM log_tindakan
            WHERE 
                MONTH(created_at) = $month AND
                YEAR(created_at) = $year
            GROUP BY
                MONTH(created_at),
                YEAR(created_at),
                status_tindakan"
        );

        $dataApproval = SettingApproval::where('deleted_at', '=', null)->get();
        return view('pages.laporan_keuangan.approval_keuangan', compact('month', 'year', 'rekapBulanan', 'dataApproval'));
    }

    /**
     * Update status tindakan
     * 
     * @param $request
     * 
     * @return json
     */
    public function updateStatusTindakan(Request $request)
    {
        $statusSaatIni = DB::select(
            "SELECT
                MONTH(created_at) as month,
                YEAR(created_at) as year,
                SUM(tarif_pembulatan) as total_pendapatan,
                SUM(jasa_medis) as total_pengeluaran,
                (SUM(tarif_pembulatan) - SUM(jasa_medis)) as laba_kotor,
                status_tindakan
            FROM log_tindakan
            WHERE 
                MONTH(created_at) = $request->month AND
                YEAR(created_at) = $request->year
            GROUP BY
                MONTH(created_at),
                YEAR(created_at),
                status_tindakan"
        );

        

        if ($request->tingkat == 1) {
            $statusTindakan = 'Disetujui Manager Keuangan';
        } else if ($request->tingkat == 2) {
            $statusTindakan = 'Disetujui Direksi';
            if ($statusSaatIni[0]->status_tindakan == $statusTindakan) {
                $response = [
                    'status' => false,
                    'message' => 'Sudah disetujui'
                ];
                return response()->json($response);
            } else if ($statusSaatIni[0]->status_tindakan != 'Disetujui Manager Keuangan') {
                $response = [
                    'status' => false,
                    'message' => 'Menunggu persetujuan'
                ];
                return response()->json($response);
            }

        } else if ($request->tingkat == 3) {
            $statusTindakan = 'Dibayarkan';
            if ($statusSaatIni[0]->status_tindakan == $statusTindakan) {
                $response = [
                    'status' => false,
                    'message' => 'Sudah disetujui'
                ];
                return response()->json($response);
            } else if ($statusSaatIni[0]->status_tindakan != 'Disetujui Direksi') {
                $response = [
                    'status' => false,
                    'message' => 'Menunggu persetujuan'
                ];
                return response()->json($response);
            }
        }

        $update = LogTindakan::whereMonth('created_at', $request->month)->whereYear('created_at', $request->year)->update(
            [
                'status_tindakan' => $statusTindakan
            ]
        );

        if ($update) {
            $response = [
                'status' => true,
                'message' => 'Berhasil approval data'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Gagal approval data'
            ];
        }

        return response()->json($response);

    }
}
