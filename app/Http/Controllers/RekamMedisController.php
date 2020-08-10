<?php

namespace App\Http\Controllers;

use App\LogOdontogram;
use App\LogPendaftaran;
use App\Pasien;
use App\PasienPekerjaan;
use App\PasienPendidikan;
use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\Facades\DataTables;

class RekamMedisController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $pasien     = DB::select("SELECT id, nomor_rm, nama, alamat, tanggal_lahir, alergi, kelamin, CAST((DATEDIFF(CURDATE(), tanggal_lahir)/365) as int) as usia FROM pasien WHERE deleted_at is Null;");
            return DataTables::of($pasien)
                ->addColumn(
                    'action',
                    function ($pasien) {
                        $button = "<div class='btn-group'>";
                        $button .= '<a href="' . url('/admin/rekammedis', $pasien->id) . '" class="btn btn-success btn-xs"><i class="la flaticon-search-2"></i></a>';
                        $button .= '<a href="' . url('/admin/pasien/' . $pasien->id . '/edit') . '" class="btn btn-warning btn-xs"><i class="icon-note"></i></a>';
                        $button .= "</div>";
                        return $button;
                    }
                )
                ->addColumn(
                    'usia',
                    function ($pasien) {
                        return $pasien->usia;
                    }
                )
                ->addIndexColumn()
                ->rawColumns(['action', 'usia'])
                ->make(true);
        }
        return view('pages.rekammedis.list_rekammedis');
    }

    public function show($id)
    {
        $pasien = Pasien::find($id);
        $pendidikan = PasienPendidikan::find($pasien->pendidikan_id);
        $pekerjaan = PasienPekerjaan::find($pasien->pekerjaan_id);
        return view('pages.rekammedis.rekammedis_show', compact('pasien', 'pendidikan', 'pekerjaan'));
    }

    public function dataRekamMedis(Request $request)
    {
        $dataPendaftaranPasien = LogPendaftaran::with('pasien')->with('master_instalasi')->where('pasien_id', $request->id);
        return Datatables::of($dataPendaftaranPasien)
            ->addColumn(
                'instalasi',
                function ($dataPendaftaranPasien) {
                    $getRiwayatPasienList   = $dataPendaftaranPasien->riwayat_pasien;
                    $resultList             = '<b><u>' . $dataPendaftaranPasien->master_instalasi->nama . '</u></b><br>';
                    foreach ($getRiwayatPasienList as $riwayatPasienList) {
                        if ($riwayatPasienList->log_type != 'Pendaftaran') {
                            if ($riwayatPasienList->log_type == 'Oral Screening') {
                                $getOralScreening    = $dataPendaftaranPasien->log_oralscreening->all();

                                foreach ($getOralScreening as $screening) {
                                    if ($screening->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    }
                                }
                            }

                            if ($riwayatPasienList->log_type == 'Spesialis') {
                                $getSpesialis       = $dataPendaftaranPasien->log_spesialis->all();

                                foreach ($getSpesialis as $spesialis) {
                                    if ($spesialis->status == "Ready") {

                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    }
                                }
                            }

                            if ($riwayatPasienList->log_type == 'Radiologi') {
                                $getRadiologi       = $dataPendaftaranPasien->log_radiologi->all();

                                foreach ($getRadiologi as $radiologi) {
                                    if ($radiologi->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    }
                                }
                            }

                            if ($riwayatPasienList->log_type == 'Rawat Inap') {
                                $getRawatInap       = $dataPendaftaranPasien->log_rawatinap->all();

                                foreach ($getRawatInap as $rawatInap) {
                                    if ($rawatInap->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    }
                                }
                            }

                            if ($riwayatPasienList->log_type == 'IGD') {
                                $getIgd             = $dataPendaftaranPasien->log_igd->all();

                                foreach ($getIgd as $igd) {
                                    if ($igd->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    }
                                }
                            }
                        }
                    }
                    return $resultList;
                }
            )
            ->addColumn(
                'action',
                function ($dataPendaftaranPasien) {
                    return  '<a href="' . url('pendaftaran/' . $dataPendaftaranPasien->id) . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }

    public function dataRiwayatOdontogram(Request $request)
    {
        $dataPendaftaranPasien = LogOdontogram::with('odontogram_detail')->where('pasien_id', $request->id);
        return Datatables::of($dataPendaftaranPasien)
            ->addColumn(
                'instalasi',
                function ($dataPendaftaranPasien) {
                    $getRiwayatPasienList   = $dataPendaftaranPasien->odontogram_detail;
                    $resultList             = '<b><u>' . $dataPendaftaranPasien->odontogram_detail . '</u></b><br>';
                    foreach ($getRiwayatPasienList as $riwayatPasienList) {
                        return $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';

                        if ($riwayatPasienList->log_type != 'Pendaftaran') {
                            if ($riwayatPasienList->log_type == 'Oral Screening') {
                                $getOralScreening    = $dataPendaftaranPasien->log_oralscreening->all();

                                foreach ($getOralScreening as $screening) {
                                    if ($screening->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    }
                                }
                            }

                            if ($riwayatPasienList->log_type == 'Spesialis') {
                                $getSpesialis       = $dataPendaftaranPasien->log_spesialis->all();

                                foreach ($getSpesialis as $spesialis) {
                                    if ($spesialis->status == "Ready") {

                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    }
                                }
                            }

                            if ($riwayatPasienList->log_type == 'Radiologi') {
                                $getRadiologi       = $dataPendaftaranPasien->log_radiologi->all();

                                foreach ($getRadiologi as $radiologi) {
                                    if ($radiologi->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    }
                                }
                            }

                            if ($riwayatPasienList->log_type == 'Rawat Inap') {
                                $getRawatInap       = $dataPendaftaranPasien->log_rawatinap->all();

                                foreach ($getRawatInap as $rawatInap) {
                                    if ($rawatInap->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    }
                                }
                            }

                            if ($riwayatPasienList->log_type == 'IGD') {
                                $getIgd             = $dataPendaftaranPasien->log_igd->all();

                                foreach ($getIgd as $igd) {
                                    if ($igd->status == "Ready") {
                                        $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    } else {
                                        $resultList .= '<i class="far fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->log_type . '<br>';
                                    }
                                }
                            }
                        }
                    }

                    return $resultList;
                }
            )
            ->addColumn(
                'action',
                function ($dataPendaftaranPasien) {
                    return  '<a href="' . url('pendaftaran/' . $dataPendaftaranPasien->id) . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }
}
