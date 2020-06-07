<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Pasien;
use App\LogPendaftaran;
use App\RiwayatPasien;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function headerCount(Request $request)
    {
        $pengunjung = LogPendaftaran::where(DB::raw('LEFT(datetime,10)'), '=', date('Y-m-d'))->count();
        $pengunjung7day = DB::select(
            'SELECT LEFT(datetime,10) AS tanggal, COUNT(id) AS qty
            FROM log_pendaftaran 
            GROUP BY LEFT(datetime,10) 
            ORDER BY LEFT(datetime,10) DESC 
            LIMIT 7;'
        );

        $pasien = Pasien::count();
        $pasien7day = DB::select(
            'SELECT LEFT(created_at,10) AS tanggal, COUNT(id) AS qty
            FROM pasien 
            GROUP BY LEFT(created_at,10) 
            ORDER BY LEFT(created_at,10) DESC 
            LIMIT 7;'
        );

        $layanan = RiwayatPasien::where(DB::raw('LEFT(datetime,10)'), '=', date('Y-m-d'))->count();
        $layanan7day = DB::select(
            'SELECT LEFT(datetime,10) AS tanggal, COUNT(id) AS qty
            FROM riwayat_pasien 
            GROUP BY LEFT(datetime,10) 
            ORDER BY LEFT(datetime,10) DESC 
            LIMIT 7;'
        );

        $result = array(
            'countPengunjung' => $pengunjung,
            'last7Pengunjung' => $pengunjung7day,
            'countPasien' => $pasien,
            'last7Pasien' => $pasien7day,
            'countLayanan' => $layanan,
            'last7Layanan' => $layanan7day,
        );

        return response()->json($result);
    }

    public function pengunjungHarian(Request $request)
    {
        $tanggalAwal = date("Y-m-d", strtotime($request->tanggal_awal));
        $tanggalAkhir = date("Y-m-d", strtotime($request->tanggal_akhir));
        $kunjungan = DB::select(
            "SELECT COUNT(*) as jumlah, LEFT(created_at,10) AS tanggal FROM log_pendaftaran 
            WHERE created_at BETWEEN '$tanggalAwal' AND '$tanggalAkhir' 
            GROUP BY LEFT(created_at,10)  
            ORDER BY LEFT(created_at,10);"
        );

        $result = array(
            'tanggalAwal'  => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'kunjungan'    => $kunjungan
        );
        return response()->json($result);
    }

    public function indexDashboardDireksi()
    {
        // notification
        $day = Carbon::now()->day;
        $month = Carbon::now()->month;
        $year = Carbon::now()->year;
        $typeApproval = ($day < 5) ? 'due' : 'overdue';
        $checkStatusPembayaran = DB::select(
            "SELECT
                MONTH(created_at) as bulan,
                YEAR(created_at) as tahun,
                status_tindakan
            FROM
                log_tindakan
            WHERE
                MONTH(created_at) = $month AND
                YEAR(created_at) = $year
            GROUP BY
                MONTH(created_at),
                YEAR(created_at),
                status_tindakan"
        );

        if (count($checkStatusPembayaran) == 1 && $checkStatusPembayaran[0]->status_tindakan == 'Dibayarkan') {
            $showNotification = false;
        } else {
            $showNotification = true;
        }

        return view('dashboard_direksi', compact('day', 'month', 'year', 'typeApproval', 'showNotification'));
    }

    public function indexSettingApproval() 
    {
        return view('pages.laporan_keuangan.setting_approval_keuangan');
    }
}
