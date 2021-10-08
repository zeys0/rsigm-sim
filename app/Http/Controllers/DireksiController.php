<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\LogTindakan;
use App\SettingApproval;
use App\LogPeriode;
use App\LogPeriodeApproval;
use App\LaporanKeuangan;

class DireksiController extends Controller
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

        $detailLaporan = DB::select(
            "SELECT
            CASE
                WHEN lk.log_type = 'Spesialis' THEN (SELECT md.nama FROM log_spesialis sp  JOIN master_unit mu ON sp.unit_id = mu.id LEFT JOIN master_departemen md ON mu.departemen_id = md.id  WHERE sp.id = lk.log_id)
                WHEN lk.log_type = 'Rawat Inap' THEN 'Rawat Inap'
                WHEN lk.log_type = 'IGD' THEN 'IGD'
                ELSE 'Not found'
            END as nama_unit,
            SUM(lk.tarif_pembulatan) as pendapatan
            FROM laporan_keuangan lk
            WHERE
                YEAR(lk.created_at) = $year AND
                MONTH(lk.created_at) = $month
            GROUP BY nama_unit"
        );

        $tanggalAwal = Carbon::createFromDate($year, $month)->firstOfMonth()->format('Y-m-d');
        $tanggalAkhir = Carbon::createFromDate($year, $month)->lastOfMonth()->format('Y-m-d');

        $dataApproval = LogPeriode::whereMonth('periode', '=', $month)->whereYear('periode', '=', $year)->has('approval')->where('deleted_at', '=', null)->first();
        return view('pages.laporan_keuangan.approval_keuangan', compact('month', 'year', 'rekapBulanan', 'dataApproval', 'detailLaporan', 'tanggalAwal', 'tanggalAkhir'));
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
        $approve = LogPeriodeApproval::where('id', '=', $request->idapproval)
                ->where('karyawan_id', '=', Auth()->user()->id)
                ->update(
                    [
                        'status_approve' => 'Disetujui'
                    ]
                );
        if ($approve) {
            $response = [
                'status' => true,
                'message' => 'Berhasil menyetujui laporan'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Gagal menyetujui laporan'
            ];
        }

        return response()->json($response);

    }

    public function indexSettingApproval() 
    {
        return view('pages.laporan_keuangan.setting_approval_keuangan');
    }

    public function dataSettingApproval()
    {
        $dataSettingApproval = SettingApproval::get();
        return Datatables::of($dataSettingApproval)
            ->addColumn(
                'action', 
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'              . $data->id             . '" 
                                    data-tingkat="'         . $data->tingkat        . '"
                                    data-idkaryawan = "'    . $data->karyawan_id    . '"
                                    data-jabatan = "'       . $data->jabatan        . '"
                                    data-namakaryawan = "'  . $data->nama_karyawan  . '"
                                    ><i class="icon-note"></i>
                                </button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'              . $data->id             . '" 
                                    data-tingkat="'         . $data->tingkat        . '"
                                    data-idkaryawan = "'    . $data->karyawan_id    . '"
                                    data-jabatan = "'       . $data->jabatan        . '"
                                    ><i class="icon-trash"></i>
                                </button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
    
    public function storeSettingApproval(Request $request)
    {
            $this->validate(
                $request,
                [
                    'karyawan_id' =>  'required',
                    'jabatan'  => 'required', 
                    'tingkat'  =>  'required'
                ]
            );
            $resultCreate = SettingApproval::create(
                [ 
                    'karyawan_id' => $request->karyawan_id,
                    'jabatan'     => $request->jabatan,
                    'tingkat'     => $request->tingkat,
                    'keterangan'  => '', 
                    'updated_by'   => Auth::user()->id,

                ]
            );
            
            if ($resultCreate) {
                $response   = array(
                    'status'    => true,
                    'message'   => 'Simpan data sukses.'
                );
            } else {
                $response   = array(
                    'status'    => false,
                    'message'   => 'Simpan data gagal.'
                );
            }
            return response()->json($response);
    }

    public function updateSettingApproval(Request $request)
    {
        $this->validate(
            $request,
            [
                'karyawan_id' =>  'required',
                'jabatan'  => 'required', 
                'tingkat'  =>  'required'
            ]
        );
        
        $resultUpdate = SettingApproval::where('id', '=', $request->id)
            ->update(
                [
                    'karyawan_id' => $request->karyawan_id,
                    'jabatan'     => $request->jabatan,
                    'tingkat'     => $request->tingkat,
                    'updated_by'   => Auth::user()->id,
                ]
            );

        if ($resultUpdate) {
            $response   = array(
                'status'    => true,
                'message'   => 'Update data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal.'
            );
        }
        return response()->json($response);
    }

    public function destroySettingApproval(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'        => 'required'
            ]
        );

        $resultDelete = SettingApproval::where('id', '=', $request->id)->delete();

        if ($resultDelete) {
                $response   = array(
                    'status'    => true,
                    'message'   => 'Hapus data sukses.'
                );
        } else {

            $response   = array(
                'status'    => false,
                'message'   => 'Hapus data gagal.'
            );
        }
        return response()->json($response);
    }

    /**
     * Fungsi untuk membuat laporan di periode tertentu
     * 
     * @param $request menerima data request
     * 
     * @return mixed
     */
    public function createLaporanPerPeriode(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $periode = Carbon::createFromDate($tahun, $bulan)->locale('id')->isoFormat('MMMM YYYY');
        $periodeDate = Carbon::createFromDate($tahun, $bulan);
        $listDataApproval = SettingApproval::where('deleted_at', '=', null)->get();
        $listDataTindakan = LogTindakan::whereMonth('created_at', '=', $bulan)->whereYear('created_at', '=', $tahun)->where('deleted_at', '=', null)->get();

        if (LogPeriode::whereDate('periode', '=', $periodeDate)->first() != null) {
            $response = [
                'status' => false,
                'message' => 'Laporan sudah pernah dibuat'
            ];
            return response()->json($response);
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
                $response = [
                    'status' => true,
                    'message' => 'Laporan berhasil dibuat dan bisa di approve'
                ];
            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
                $response = [
                    'status' => false,
                    'message' => 'Laporan gagal dibuat'
                ];
            }
        } else {
            $response = [
                'status' => false,
                'message' => 'Data periode '. $periode .' belum tersedia'
            ];
        }

        return response()->json($response);
    }
}
