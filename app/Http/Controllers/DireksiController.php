<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

use App\LogTindakan;
use App\SettingApproval;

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
                                    data-id="'      . $data->id               . '" 
                                    data-tingkat="'    . $data->tingkat    . '"
                                    data-idkaryawan = "'. $data->karyawan_id.'"
                                    data-jabatan = "'.$data->jabatan.'"
                                    data-namakaryawan = "'.$data->nama_karyawan.'"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'      . $data->id               . '" 
                                    data-tingkat="'    . $data->tingkat    . '"
                                    data-idkaryawan = "'. $data->karyawan_id.'"
                                    data-jabatan = "'.$data->jabatan.'"
                                    ><i class="icon-trash"></i></button>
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
                    'keterangan'  => 'Keterangan', 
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
}
