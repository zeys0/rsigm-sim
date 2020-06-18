<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use DB;

use App\Pasien;
use App\LogPendaftaran;
use App\RiwayatPasien;
use App\LogPeriode;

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

    public function grafikPendapatanPengeluaran(Request $request) 
    {
        $result = array();  
        if (strlen($request->periode) == 7) {
            $status = 'bulanan';
            $tanggalAwal = explode('-', $request->periode, 2);
            $tanggalAwal = $tanggalAwal[1]."-".$tanggalAwal[0];
            $periode = Carbon::create(date('Y-m-d', strtotime($tanggalAwal)))->locale('id')->isoFormat('MMMM YYYY');
            $tanggalAwal = date('Y-m-01', strtotime($tanggalAwal));
            $tanggalAkhir = date('Y-m-t', strtotime($tanggalAwal));
            $pendapatan = DB::select(
                "SELECT REPLACE(SUM(tarif_pembulatan), ',', '') as pendapatan, 
                    LEFT(created_at,10) as tanggal FROM log_tindakan 
                    WHERE created_at BETWEEN '$tanggalAwal' AND '$tanggalAkhir' 
                    GROUP BY LEFT(created_at,10)  
                    ORDER BY LEFT(created_at,10); "
            );
            $pengeluaran = DB::select(
                "SELECT REPLACE(SUM(jasa_medis), ',', '') as pengeluaran, 
                    LEFT(created_at,10) as tanggal FROM log_tindakan 
                    WHERE created_at BETWEEN '$tanggalAwal' AND '$tanggalAkhir' 
                    GROUP BY LEFT(created_at,10)  
                    ORDER BY LEFT(created_at,10);"
            ); 
            $result = array(
                'pendapatan'   => $pendapatan,
                'pengeluaran'  => $pengeluaran,
                'tanggalAwal'  => $tanggalAwal, 
                'tanggalAkhir' => $tanggalAkhir,
                'status'       => $status,
                'periode'      => $periode
            );
        } elseif (strlen($request->periode) == 4) {
            $status = "tahunan";
            $pendapatan = DB::select(
                "SELECT SUM(tarif_pembulatan) as pendapatan,
                MONTH(created_at) as bulan
                FROM log_tindakan
                WHERE YEAR(created_at) = $request->periode 
                GROUP BY MONTH(created_at) ORDER BY MONTH(created_at); "
            );
            $pengeluaran = DB::select(
                "SELECT SUM(jasa_medis) as pengeluaran,
                MONTH(created_at) as bulan
                FROM log_tindakan
                WHERE YEAR(created_at) = '$request->periode' 
                GROUP BY MONTH(created_at) ORDER BY MONTH(created_at);"
            );
            $result = array(
                'pendapatan'   => $pendapatan,
                'pengeluaran'  => $pengeluaran,
                'status'       => $status,
                'periode'      => $request->periode
            );
        }
        return response()->json($result);
    }

    public function indexDashboardDireksi()
    {
        // notification
        $day = Carbon::now()->day;
        $currentmonth = Carbon::now();
        $month = $currentmonth->subMonth()->month;
        $year = $currentmonth->subMonth()->year;
        $typeApproval = ($day < 5) ? 'due' : 'overdue';
        $checkPeriode = LogPeriode::whereMonth('periode', '=', $month)->whereYear('periode', '=', $year)->count();
        $checkStatusPembayaran = DB::select(
            "SELECT 
                CASE
                    WHEN NOT EXISTS (
                        SELECT a.status_approve 
                        FROM log_periode_approval a 
                        JOIN log_periode b ON a.log_periode_id = b.id 
                        WHERE MONTH(b.periode) = $month
                            AND YEAR(b.periode) = $year
                            AND a.status_approve = 'Belum disetujui') 
                    THEN true
                    ELSE false
                END as result"
        );

        if ($checkPeriode == 1) {
            if ($checkStatusPembayaran[0]->result) {
                $showNotification = false;
            } else {
                $showNotification = true;
            }
        } else {
            $showNotification = false;
        }

        return view('dashboard_direksi', compact('day', 'month', 'year', 'typeApproval', 'showNotification'));
    }
    
}
