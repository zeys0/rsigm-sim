<?php

namespace App\Http\Controllers;

use App\Karyawan;
use App\LogOdontogram;
use App\LogPendaftaran;
use App\LogPendaftaranTemp;
use App\LogRekamMedis;
use App\LogSpesialis;
use App\MasterDokterEksternal;
use App\MasterInstalasi;
use App\MasterPasienLuar;
use App\MasterRas;
use App\MasterUnit;
use App\Pasien;
use App\PasienPekerjaan;
use App\PasienPendidikan;
use App\MasterTindakan;
use App\PasienTemp;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Spipu\Html2Pdf\Html2Pdf;
use Yajra\DataTables\Facades\DataTables;


class PasienController extends Controller
{

    public function index(Request $request)
    {
        $data['app'] = $this->app;
        return view('pages.pasien.list_pasien', $data);
    }

    public function dataListPasien(Request $request)
    {
        $pasien = DB::table('pasien')->select('id', 'nomor_rm', 'nama', 'alamat', 'tanggal_lahir', 'alergi', 'kelamin')
        ->selectRaw('ROUND(DATEDIFF(CURDATE(), tanggal_lahir) / 365) AS usia')
        ->where('deleted_at', '=', null)
        ->where('pasien_type', 'pasien')
        ->orderByDesc(DB::raw('RIGHT(nomor_rm,6)'));

        return DataTables::of($pasien)
            ->addColumn(
                'action',
                function ($pasien) {
                    $button = "<div class='btn-group'>";
                    $button .= '<a href="' . url('/admin/pasien', $pasien->id) . '" class="btn btn-success btn-xs"><i class="la flaticon-search-2"></i></a>';
                    $button .= '<a href="' . url('/admin/pasien/' . $pasien->id . '/edit') . '" class="btn btn-warning btn-xs"><i class="icon-note"></i></a>';
                    $button .= "</div>";
                    return $button;
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }

    public function show($id)
    {
        $pasien = Pasien::where('id', $id)->with(['ras', 'pasien_pendidikan', 'pasien_pekerjaan'])->first();

        return view('pages.pasien.showPasien', compact('pasien'));
    }

    public function edit($id)
    {
        $pasien = Pasien::find($id);
        $instalasi = MasterInstalasi::get();
        $unit = MasterUnit::where('deleted_at', '=', null)->get();
        $teknikRadiologiList = MasterTindakan::where('type', '=', 'Radiologi')->get();
        $pendidikanList = PasienPendidikan::get();
        $pekerjaanList = PasienPekerjaan::get();
        $rasList = MasterRas::get();

        return view('pages.pasien.editPasien', compact('instalasi', 'unit', 'teknikRadiologiList', 'pendidikanList', 'pekerjaanList', 'pasien', 'rasList'));
    }

    public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'pendidikan_id' => 'required',
            'pekerjaan_id' => 'required',
            'nama' => 'required',
            'alamat' => 'required',
            'agama' => 'required',
            'golongan_darah' => 'required',
            'tanggal_lahir' => 'required',
            'kelamin' => 'required',
            'status_pernikahan' => 'required',
            'telp' => 'required',
            'alergi' => 'required',
            'ras_id' => 'required'
        ]);

        if (!$validated) {
            return redirect('admin/pasien/' . $id . '/edit')->with('failed', 'Data Gagal disimpan. Pastikan semua data terisi dengan benar');
        }

        $pasien = Pasien::find($id);

        if ($request->kelurahan_id == null) {
            $kelurahan_id = $pasien->kelurahan_id;
        } else {
            $kelurahan_id = $request->kelurahan_id;
        }

        if ($request->kecamatan_id == null) {
            $kecamatan_id = $pasien->kecamatan_id;
        } else {
            $kecamatan_id = $request->kecamatan_id;
        }

        if ($request->kota_id == null) {
            $kota_id = $pasien->kota_id;
        } else {
            $kota_id = $request->kota_id;
        }

        if ($request->provinsi_id == null) {
            $provinsi_id = $pasien->provinsi_id;
        } else {
            $provinsi_id = $request->provinsi_id;
        }

        $pasien->pendidikan_id = $request->pendidikan_id;
        $pasien->pekerjaan_id = $request->pekerjaan_id;
        $pasien->nomor_rm = $pasien->nomor_rm;
        if ($request->ktp) {
            $pasien->ktp = $request->ktp;
        } else if ($request->sim) {
            $pasien->sim = $request->sim;
        } else if ($request->passport) {
            $pasien->passport = $request->passport;
        }
        $pasien->kelurahan_id = $kelurahan_id;
        $pasien->kelurahan_nama = $request->kelurahan_nama;
        $pasien->kecamatan_id = $kecamatan_id;
        $pasien->kecamatan_nama = $request->kecamatan_nama;
        $pasien->kota_id = $kota_id;
        $pasien->kota_nama = $request->kota_nama;
        $pasien->provinsi_id = $provinsi_id;
        $pasien->provinsi_nama = $request->provinsi_nama;
        $pasien->nama = $request->nama;
        $pasien->alamat = $request->alamat;
        $pasien->agama = $request->agama;
        $pasien->golongan_darah = $request->golongan_darah;
        $pasien->tanggal_lahir = date('Y-m-d', strtotime($request->tanggal_lahir));
        $pasien->kelamin = $request->kelamin;
        $pasien->status_pernikahan = $request->status_pernikahan;
        $pasien->telp = $request->telp;
        $pasien->pekerjaan = $request->pekerjaan;
        $pasien->alergi = $request->alergi ?? '-';
        $pasien->ras_id = $request->ras_id;
        $pasien->updated_at = now();
        $save = $pasien->save();

        if ($save) {
            return redirect('admin/pasien')->with('success', 'Data Berhasil disimpan');
        } else {
            return redirect('admin/pasien')->with('failed', 'Data Gagal disimpan');
        }
    }

    public function cetakLabel(Request $request, $id, $temp = null)
    {
        // QR Menggunakan nomor_pendaftaran dari log_pendaftaran terakhir (latest)
        if ($temp != null) {
            if ($temp == 'luar') {
                $data['data']       = Pasien::find($id);
                $nomor_pendaftaran  = LogPendaftaran::where('pasien_id', '=', $id)->where('pasien_type', 'pasien_luar')->orderBy('created_at', 'desc')->first();
            } else {
                $data['data']       = PasienTemp::find($id);
                $nomor_pendaftaran  = LogPendaftaranTemp::where('pasien_id', '=', $id)->orderBy('created_at', 'desc')->first();
            }
        } else {
            $data['data']       = Pasien::find($id);
            $nomor_pendaftaran  = LogPendaftaran::where('pasien_id', '=', $id)->where('pasien_type', 'pasien')->orderBy('created_at', 'desc')->first();
        }

        if ($data['data'] == null) {
            return redirect()->back();
        }
        if ($nomor_pendaftaran == null) {
            $data['data']->check_nomor_pendaftaran = false;
            $data['data']->nomor_pendaftaran = "Tidak terdaftar";
        } else {
            $data['data']->check_nomor_pendaftaran = true;
            $data['data']->nomor_pendaftaran = $nomor_pendaftaran->nomor_pendaftaran;
        }
        $data['dataDetail'] = json_decode($data['data']);
        $content        = view('pages.pasien.cetak_label', $data)->render();
        $html2pdf       = new Html2Pdf('L', array(50, 30), 'en',  false, 'UTF-8', array(4, 2, 0, 0));
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    public function cetakKartu($id, $temp = null)
    {
        if ($temp != null) {
            if ($temp == 'luar') {
                $data['data'] = Pasien::find($id);
            } else {
                $data['data'] = PasienTemp::find($id);
            }
        } else {
            $data['data'] = Pasien::find($id);
        }
        if ($data['data'] == null) {
            return redirect()->back();
        }
        $data['dataDetail'] = json_decode($data['data']);
        $content        = view('pages.pasien.cetak_kartu', $data)->render();
        $html2pdf       = new Html2Pdf('L', 'BUSINESS_CARD_ISO7810', 'en', false, 'UTF-8', array(4, 2, 4, 2));
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    public function updateAlergi(Request $request)
    {
        $pasien = Pasien::where('id', '=', $request->id)
            ->update(
                [
                    "alergi" => $request->alergi
                ]
            );

        if ($pasien) {
            return response()->json(
                [
                    'status' => true,
                    'message' => 'Data Berhasil Diubah'
                ]
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Data Gagal Diubah'
                ]
            );
        }
    }

    public function dataRiwayatPerawatan(Request $request)
    {
        $dataRiwayatPendaftaranPasien = LogRekamMedis::select('id', 'tanggal_mulai', 'tanggal_selesai', 'information')->where('pasien_id', $request->pasien_id)->get();

        return Datatables::of($dataRiwayatPendaftaranPasien)
            ->addColumn(
                'tanggal_mulai',
                function ($data) {
                    $tanggal_mulai = Carbon::parse($data->tanggal_mulai)->locale('id')->isoFormat('Do MMMM YYYY');
                    return $tanggal_mulai;
                }
            )
            ->addColumn(
                'tanggal_keluar',
                function ($data) {
                    if (isset($data->tanggal_selesai)) {
                        $tanggal_keluar = Carbon::parse($data->tanggal_selesai)->locale('id')->isoFormat('Do MMMM YYYY');

                        return $tanggal_keluar;
                    } else {
                        return '';
                    }
                }
            )
            ->addColumn(
                'diagnosa',
                function ($data) {
                    $information_json = json_decode($data->information, true);
                    if (isset($information_json['keluhan_utama'])) {
                        return $information_json['keluhan_utama'];
                    } else {
                        return '';
                    }
                }
            )
            ->addColumn(
                'dokter',
                function ($data) {
                    $information_json = json_decode($data->information, true);
                    if (isset($information_json['dokter_id'])) {
                        $dokter_id = $information_json['dokter_id'];
                        $dokter = Karyawan::select('name')->where('id', $dokter_id)->first();
                        return $dokter['name'];
                    } else {
                        return '';
                    }
                }
            )->addColumn(
                'action',
                function ($data) {
                    return  '<a href="' . url('/logRekamMedis/unit/detail/' . $data->id) . '" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }

    public function dataRiwayatPasien($id)
    {
        $dataPendaftaranPasien = LogPendaftaran::with('pasien')->with('master_instalasi')->where('pasien_id', $id);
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

    public function dataRiwayatPasienOndotogram($id)
    {
        $dataPendaftaranPasien = LogOdontogram::with('odontogram_detail')->where('pasien_id', $id);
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

    public function getPasien(Request $request)
    {
        $data = [];
        if ($request->unit_id) {
            $pasienListId = LogSpesialis::distinct()->where('unit_id', '=', $request->unit_id)->get('pasien_id');
            $pasien = Pasien::select('id', 'nama')->whereIn('id', $pasienListId)->where('nama', 'like', '%' . $request->q . '%')->get()->toArray();
        } else {
            $pasien = Pasien::select('id', 'nama')->where('nama', 'like', '%' . $request->q . '%')->get()->toArray();
        }
        foreach ($pasien as $dataPasien) {
            $data[] = [
                'id' => $dataPasien['id'],
                'text' => $dataPasien['nama'],
            ];
        }
        return response()->json($data);
    }

    public function cetakNoRM(Request $request, $id, $temp = null)
    {

        if ($temp != null) {
            $data['data']       = LogPendaftaranTemp::where('id', '=', $request->id)->with('pasienTemp.pasien_pekerjaan')->first();
        } else {
            $data['data']       = LogPendaftaran::where('id', '=', $request->id)->with('masterUnit')->first();
        }

        $content        = view('pages.pasien.cetak_no_rm', $data)->render();
        $html2pdf       = new Html2Pdf('P', array(80, 90), 'en',  false, 'UTF-8', array(4, 2, 4, 2));
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }
}
