<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use DB;

use App\Pasien;
use App\LogPendaftaran;
use App\RiwayatPasien;
use App\LogPeriode;
use App\SettingApproval;
use App\LogTindakan;
use App\LogPeriodeApproval;
use App\LaporanKeuangan;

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
            WHERE cast(created_at as date) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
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

    public function sepuluhPenyakitBesar(Request $request)
    {
        $tanggalAwal = date("Y-m-d", strtotime($request->tanggal_awal));
        $tanggalAkhir = date("Y-m-d", strtotime($request->tanggal_akhir));
        $listPenyakit = DB::select(
            "SELECT count(a.diagnosa_id) as jumlah, c.diagnosa as diagnosa, c.kode_diagnosa as kode FROM log_odontogram_detail a
            INNER JOIN log_odontogram b ON a.log_odontogram_id = b.id
            RIGHT JOIN master_diagnosa c ON a.diagnosa_id = c.id
            WHERE b.keterangan = 'Odontogram'
            AND cast(b.created_at as date) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
            GROUP BY diagnosa, kode ORDER BY jumlah DESC
            LIMIT 10;"
        );
        return response()->json($listPenyakit);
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
                    WHERE cast(created_at as date) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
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
        $this->_createLaporanPeriodeSebelumnya();

        $today              = Carbon::now();
        $bulanSebelumnya    = $today->subMonth()->month;
        $tahun              = $today->subMonth()->year;
        $periodeSebelumnya  = Carbon::createFromDate($tahun, $bulanSebelumnya)->locale('id')->isoFormat('MMMM YYYY');
        $isOverdue          = ($today->day > 4) ? true : false;

        $checkPeriode       = LogPeriode::whereYear('periode', '=', $tahun)->whereMonth('periode', '=', $bulanSebelumnya)->count();
        $checkStatus        = DB::select(
            "SELECT
                CASE
                    WHEN NOT EXISTS (
                        SELECT a.status_approve
                        FROM log_periode_approval a
                        JOIN log_periode b ON a.log_periode_id = b.id
                        WHERE MONTH(b.periode) = $bulanSebelumnya
                            AND YEAR(b.periode) = $tahun
                            AND a.status_approve = 'Belum disetujui')
                    THEN true
                ELSE false
            END as result"
        );

        if ($checkPeriode) {
            $showNotification = true;
            if ($checkStatus[0]->result) {
                $notifMsg = "Laporan Keuangan Bulan $periodeSebelumnya Telah Disetujui";
                $notifClr = "success";
            } else {
                $notifMsg = "Laporan Keuangan Bulan $periodeSebelumnya Belum Disetujui";
                $notifClr = ($isOverdue) ? "danger" : "warning";
            }
            $notifLnk = url('dashboard_direksi/approve/' . $bulanSebelumnya . '/' . $tahun);
            $notifBtn = "Lihat Detail Laporan Keuangan";
        } else {
            $showNotification = true;
            $notifMsg = "Laporan Keuangan Bulan $periodeSebelumnya Belum Dibuat";
            $notifClr = "danger";
            $notifLnk = url('dashboard_direksi');
            $notifBtn = "Buat Laporan Keuangan Bulan $periodeSebelumnya";
        }

        return view('dashboard_direksi', compact('today', 'showNotification', 'notifMsg', 'notifClr', 'notifLnk', 'notifBtn'));
    }

    /**
     * Fungsi untuk membuat laporan di periode tertentu
     *
     * @param $request menerima data request
     *
     * @return mixed
     */
    private function _createLaporanPeriodeSebelumnya()
    {
        $current = Carbon::now();
        $bulan = $current->subMonth()->month;
        $tahun = $current->subMonth()->year;

        $periode = Carbon::createFromDate($tahun, $bulan)->locale('id')->isoFormat('MMMM YYYY');
        $periodeDate = Carbon::createFromDate($tahun, $bulan);
        $listDataApproval = SettingApproval::where('deleted_at', '=', null)->get();
        $listDataTindakan = LogTindakan::whereMonth('created_at', '=', $bulan)->whereYear('created_at', '=', $tahun)->where('deleted_at', '=', null)->get();

        if (LogPeriode::whereDate('periode', '=', $periodeDate)->first() != null) {
            return false;
        }

        if ($listDataApproval->isNotEmpty() && $listDataTindakan->isNotEmpty()) {
            try {
                DB::beginTransaction();
                $logPeriode = LogPeriode::create(
                    [
                        'periode' => $periodeDate,
                        'status' => ''
                    ]
                );
                foreach ($listDataApproval as $dataApproval) {
                    LogPeriodeApproval::create(
                        [
                            'log_periode_id' => $logPeriode->id,
                            'jabatan' => $dataApproval->jabatan,
                            'tingkat' => $dataApproval->tingkat,
                            'karyawan_id' => $dataApproval->karyawan_id,
                            'keterangan' => $dataApproval->keterangan,
                            'status_approve' => 'Belum disetujui'
                        ]
                    );
                }
                foreach ($listDataTindakan as $dataTindakan) {
                    LaporanKeuangan::create(
                        [
                            'log_periode_id' => $logPeriode->id,
                            'log_pendaftaran_id' => $dataTindakan->log_pendaftaran_id ?? 0,
                            'log_type' => $dataTindakan->log_type,
                            'log_table' => $dataTindakan->log_table,
                            'log_id' => $dataTindakan->log_id,
                            'pasien_id' => $dataTindakan->pasien_id,
                            'tindakan_id' => $dataTindakan->tindakan_id,
                            'kode_tindakan' => $dataTindakan->kode_tindakan,
                            'nama_tindakan' => $dataTindakan->nama_tindakan,
                            'tarif_jenis_id' => $dataTindakan->tarif_jenis_id,
                            'nama_tarif_jenis' => $dataTindakan->nama_tarif_jenis,
                            'keterangan' => $dataTindakan->keterangan,
                            'fixed_cost' => $dataTindakan->fixed_cost,
                            'variable_cost' => $dataTindakan->variable_cost,
                            'total_cost' => $dataTindakan->total_cost,
                            'laba' => $dataTindakan->laba,
                            'harga_jual' => $dataTindakan->harga_jual,
                            'jasa_medis' => $dataTindakan->jasa_medis,
                            'tarif' => $dataTindakan->tarif,
                            'tarif_pembulatan' => $dataTindakan->tarif_pembulatan,
                            'user_id' => $dataTindakan->user_id,
                            'status_tindakan' => $dataTindakan->status_tindakan ?? '',
                            'created_at' => $dataTindakan->created_at,
                            'updated_at' => $dataTindakan->updated_at,
                        ]
                    );
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }
        } else {
            return false;
        }

        return true;
    }

}
