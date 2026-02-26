<?php

namespace App\Http\Controllers;

use App\LogTindakan;
use Illuminate\Http\Request;
use App\MasterTindakan;
use App\MasterSpesialisTindakan;
use App\MasterTarif;
use App\RiwayatPasien;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use App\Helpers\CustomHelpers;
use App\LogTindakanDental;
use App\Repositories\LogTindakanRepository;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class TindakanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return View
     */
    public function umum()
    {
        $title = "Tindakan Umum";
        $subtitle = "Menambah tindakan umum";
        $type = "IGD";
        return view(
            'pages.tindakan.umum.tindakan_umum',
            compact('title', 'subtitle', 'type')
        );
    }

    public function gizi()
    {
        $title      = "Tindakan Gizi";
        $subtitle   = "Menambah tindakan gizi";
        $type       = "Gizi";
        return view('pages.tindakan.umum.tindakan_umum', compact('title', 'subtitle', 'type'));
    }

    public function rawatInap()
    {
        $title      = "Tindakan Rawat Inap";
        $subtitle   = "Menambah tindakan rawat inap";
        $type       = "Rawat Inap";
        return view('pages.tindakan.umum.tindakan_umum', compact('title', 'subtitle', 'type'));
    }

    public function teknikRadiologi()
    {
        $title      = "Teknik Radiologi";
        $subtitle   = "Mengelola Teknik Radiologi";
        $type       = "Radiologi";
        return view('pages.tindakan.umum.tindakan_umum', compact('title', 'subtitle', 'type'));
    }

    public function lab()
    {
        $title = "Tindakan Lab";
        $subtitle = "Menampilkan tindakan lab";

        return view('pages.tindakan.lab', compact('title', 'subtitle'));
    }

    public function labData()
    {
        $data = MasterTindakan::where('tindakan_lab', 1)->where('deleted_at', null)->get();

        return DataTables::of($data)
            ->addColumn(
                'anastesi',
                function ($tindakan) {
                    if ($tindakan->anastesi == 0) {
                        return "Tidak";
                    } else {
                        return "Ya";
                    }
                }
            )
            ->addColumn(
                'dsc_cost',
                function ($tindakan) {
                    $getHargaList   = $tindakan->masterTarif;
                    $resultList = '';
                    foreach ($getHargaList as $harga) {
                        $resultList .= '<div class="d-flex justify-content-between" style="border-bottom: solid 1px #dcd6d6;">
                        <div class="p-1">' . $harga->jenisTarif->nama_tarif_jenis . '</div>
                        <div class="p-1">' . number_format($harga->dsc_cost, 0, ",", ".") . '</div></div>';
                    }

                    return $resultList;
                }
            )
            ->addColumn(
                'lab_cost',
                function ($tindakan) {
                    $getHargaList   = $tindakan->masterTarif;
                    $resultList = '';
                    foreach ($getHargaList as $harga) {
                        $resultList .= '<div class="d-flex justify-content-between" style="border-bottom: solid 1px #dcd6d6;">
                        <div class="p-1">' . $harga->jenisTarif->nama_tarif_jenis . '</div>
                        <div class="p-1">' . number_format($harga->lab_cost, 0, ",", ".") . '</div></div>';
                    }

                    return $resultList;
                }
            )
            ->addColumn(
                'total_cost',
                function ($tindakan) {
                    $getHargaList   = $tindakan->masterTarif;
                    $resultList = '';
                    foreach ($getHargaList as $harga) {
                        $resultList .= '<div class="d-flex justify-content-between" style="border-bottom: solid 1px #dcd6d6;">
                        <div class="p-1">' . $harga->jenisTarif->nama_tarif_jenis . '</div>
                        <div class="p-1">' . number_format($harga->total_cost, 0, ",", ".") . '</div></div>';
                    }

                    return $resultList;
                }
            )
            ->addColumn(
                'harga',
                function ($tindakan) {
                    $getHargaList   = $tindakan->masterTarif;
                    $resultList = '';
                    foreach ($getHargaList as $harga) {

                        $resultList .= '<div
                        style="
                            margin: 8px 0 13px;
                            display: flex;
                            align-items: center;
                            border-bottom: solid 1px #dcd6d6;
                            "
                        >
                        <div style="flex: 1 1 0; display: flex; align-items: center; justify-content: center">
                            <div>
                                <h4>' . $harga->jenisTarif->nama_tarif_jenis . '</h4>
                            </div>
                        </div>

                        <div style="flex: 1 1 0;">
                            <div class="d-flex justify-content-between" style="border-bottom: solid 1px #dcd6d6;">
                                <div class="p-1">DSC Cost :</div>
                                <div class="p-1">Rp. ' . number_format($harga->lab_cost, 0, ",", ".") . '</div>
                            </div>
                            <div class="d-flex justify-content-between" style="border-bottom: solid 1px #dcd6d6;">
                                <div class="p-1">Lab Dental Cost :</div>
                                <div class="p-1">Rp. ' . number_format($harga->lab_cost, 0, ",", ".") . '</div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <div class="p-1">Total Cost :</div>
                                <div class="p-1">Rp. ' . number_format($harga->total_cost, 0, ",", ".") . '</div>
                            </div>
                        </div>

                        </div>';
                    }

                    return $resultList;
                }
            )
            ->rawColumns(['dsc_cost', 'lab_cost', 'total_cost', 'harga'])
            ->addIndexColumn()
            ->make(true);
    }

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $tindakan = MasterTindakan::where('type', $request->type)
                ->where('deleted_at', null)
                ->orderBy('id', 'desc')
                ->get();
            return DataTables::of($tindakan)
                ->addColumn(
                    'list_harga',
                    function ($tindakan) {
                        $getHargaList   = $tindakan->masterTarif;
                        $resultList = '';
                        foreach ($getHargaList as $harga) {
                            $resultList .= '<div class="d-flex justify-content-between" style="border-bottom: solid 1px #dcd6d6;">
                            <div class="p-1">' . $harga->jenisTarif->nama_tarif_jenis . '</div>
                            <div class="p-1">' . number_format($harga->tarif_pembulatan, 0, ",", ".") . '</div></div>';
                        }

                        return $resultList;
                    }
                )
                ->addColumn(
                    'anastesi',
                    function ($tindakan) {
                        if ($tindakan->anastesi == 0) {
                            return "Tidak";
                        } else {
                            return "Ya";
                        }
                    }
                )
                ->addColumn(
                    'action',
                    function ($tindakan) {
                        $button = '<div class="btn-group">
                                        <button class="btn btn-warning btn-xs" id="btn-edit" data-id="' . $tindakan->id . '">
                                            <i class="icon-note"></i>
                                        </button>
                                        <button class="btn btn-xs btn-danger" id="btn-hapus" data-id="' . $tindakan->id . '">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </div>';
                        return $button;
                    }
                )
                ->rawColumns(['action', 'list_harga'])
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function dataTarif(Request $request)
    {
        if ($request->ajax()) {
            $tarif = MasterTarif::with('jenisTarif:id,nama_tarif_jenis')
                ->where('tindakan_id', $request->tindakan_id)->get();
            // $tarif = MasterTarif::where('tindakan_id', $request->tindakan_id)->latest();
            return DataTables::of($tarif)
                ->addColumn(
                    'action',
                    function ($tarif) {
                        $button = '<div class="btn-group">
                                    <button class="btn btn-warning btn-xs btn-ubah"
                                        data-id="'          . $tarif->id         . '"
                                        data-tarif-id="'    . $tarif->jenisTarif->id         . '"
                                        data-fixed="'       . $tarif->fixed_cost   . '"
                                        data-variable="'    . $tarif->variable_cost   . '"
                                        data-dsc-cost="'    . $tarif->dsc_cost   . '"
                                        data-lab-cost="'    . $tarif->lab_cost   . '"
                                        data-total="'    . $tarif->total_cost   . '"
                                        data-laba="'        . $tarif->laba   . '"
                                        data-harga="'       . $tarif->harga_jual   . '"
                                        data-medis="'       . $tarif->jasa_medis   . '"
                                        data-jasmed-dokter-bedah="'       . $tarif->jasmed_dokter_bedah   . '"
                                        data-jasmed-dokter-anastesi="'       . $tarif->jasmed_dokter_anastesi   . '"
                                        data-jasmed-perawat-anastesi="'       . $tarif->jasmed_perawat_anastesi   . '"
                                        data-tarif="'       . $tarif->tarif   . '"
                                        data-tarif-pembulatan="'       . $tarif->tarif_pembulatan   . '">
                                    <i class="icon-note"></i></button>
                                    <button class="btn btn-xs btn-danger btn-hapus"
                                        data-id="'          . $tarif->id         . '"
                                        data-token="'       . csrf_token()          . '">
                                    <i class="icon-trash"></i></button>
                                </div>';
                        return $button;
                    }
                )
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function create(Request $request)
    {
        $this->validate(
            $request,
            [
                'tindakan'      => 'required',
                'anastesi'      => 'required',
                'kode_tindakan' => 'required',
                'tindakan_lab'  => 'required'
            ]
        );

        $checkKode = MasterTindakan::where('kode_tindakan', '=', $request->kode)->where('deleted_at', '=', null)->count();

        if ($checkKode == 0) {
            DB::beginTransaction();
            try {
                $tindakanCreated = MasterTindakan::create(
                    [
                        "type"          => $request->type,
                        "tindakan"      => $request->tindakan,
                        "kode_tindakan" => $request->kode_tindakan,
                        "anastesi"      => $request->anastesi,
                        "tindakan_lab"  => $request->tindakan_lab
                    ]
                );

                $tarifId                = $request->tarif_id;
                $jenisTarifId           = $request->jenis_tarif_id;
                $fixedCost              = $request->fixed_cost;
                $DscCost                = $request->dsc_cost;
                $totalCost              = $request->total_cost;
                $laba                   = $request->laba;
                $hargaJual              = $request->harga_jual;
                $labCost                = $request->lab_cost;
                $jasaMedis              = $request->jasa_medis;
                $jasmedDokterAnastesi   = $request->jasmed_dokter_anastesi;
                $jasmedDokterBedah      = $request->jasmed_dokter_bedah;
                $jasmedPerawatAnastesi  = $request->jasmed_perawat_anastesi;
                $tarif                  = $request->tarif;
                $tarifPembulatan        = $request->tarif_pembulatan;
                $hapusTarif             = $request->hapus_tarif;

                for ($countJenisTarif = 0; $countJenisTarif < count($tarifId); $countJenisTarif++) {
                    if ($hapusTarif[$countJenisTarif]=="Hapus") {
                        MasterTarif::where("id", $tarifId[$countJenisTarif])->delete();
                    } else {
                        MasterTarif::updateOrCreate(
                            [
                                "id" => $tarifId[$countJenisTarif]
                            ],
                            [
                                "tindakan_id"               => $tindakanCreated->id,
                                "tarif_jenis_id"            => $jenisTarifId[$countJenisTarif],
                                "fixed_cost"                => CustomHelpers::parseNumber($fixedCost[$countJenisTarif]),
                                "dsc_cost"                  => CustomHelpers::parseNumber($DscCost[$countJenisTarif]),
                                "lab_cost"                  => CustomHelpers::parseNumber($labCost[$countJenisTarif]),
                                "total_cost"                => CustomHelpers::parseNumber($totalCost[$countJenisTarif]),
                                "laba"                      => CustomHelpers::parseNumber($laba[$countJenisTarif]),
                                "harga_jual"                => CustomHelpers::parseNumber($hargaJual[$countJenisTarif]),
                                "jasa_medis"                => CustomHelpers::parseNumber($jasaMedis[$countJenisTarif]),
                                "jasmed_dokter_bedah"       => CustomHelpers::parseNumber($jasmedDokterBedah[$countJenisTarif]),
                                "jasmed_dokter_anastesi"    => CustomHelpers::parseNumber($jasmedDokterAnastesi[$countJenisTarif]),
                                "jasmed_perawat_anastesi"   => CustomHelpers::parseNumber($jasmedPerawatAnastesi[$countJenisTarif]),
                                "tarif"                     => CustomHelpers::parseNumber($tarif[$countJenisTarif]),
                                "tarif_pembulatan"          => CustomHelpers::parseNumber($tarifPembulatan[$countJenisTarif])
                            ]
                        );
                    }
                }

                DB::commit();
                $this->forgetCache();
                $response   = array(
                    'status'        => true,
                    'message'       => 'Tambah data sukses',
                    'data'          => $tindakanCreated
                );
            } catch (\Exception $e) {
                DB::rollback();
                $response   =  array(
                    'status'        => false,
                    'message'       => 'Tambah data gagal.',
                );
            }
        }

        if ($checkKode != 0) {
            $response   = array(
                'status'    => false,
                'message'   => 'Tambah data gagal. Kode tindakan telah ada!'
            );
        }
        return response()->json($response);
    }

    public function update(Request $request)
    {

        $this->validate(
            $request,
            [
                'id'            => 'required',
                'tindakan'      => 'required',
                'anastesi'      => 'required',
                'kode_tindakan' => 'required',
                'tindakan_lab'  => 'required'
            ]
        );

        $checkKode      = MasterTindakan::where('kode_tindakan', '=', $request->kode)->count();
        $checkKodeID    = MasterTindakan::where('kode_tindakan', '=', $request->kode)->where('id', '=', $request->id)->count();

        if ($checkKode == 0 or $checkKodeID == 1) {
            DB::beginTransaction();
            try {
                MasterTindakan::where('id', $request->id)
                    ->update(
                        [
                            "tindakan"      => $request->tindakan,
                            "kode_tindakan" => $request->kode_tindakan,
                            "anastesi"      => $request->anastesi,
                            "tindakan_lab"  => $request->tindakan_lab
                        ]
                    );

                $tarifId                = $request->tarif_id;
                $jenisTarifId           = $request->jenis_tarif_id;
                $fixedCost              = $request->fixed_cost;
                $DscCost                = $request->dsc_cost;
                $totalCost              = $request->total_cost;
                $laba                   = $request->laba;
                $hargaJual              = $request->harga_jual;
                $labCost                = $request->lab_cost;
                $jasaMedis              = $request->jasa_medis;
                $jasmedDokterAnastesi   = $request->jasmed_dokter_anastesi;
                $jasmedDokterBedah      = $request->jasmed_dokter_bedah;
                $jasmedPerawatAnastesi  = $request->jasmed_perawat_anastesi;
                $tarif                  = $request->tarif;
                $tarifPembulatan        = $request->tarif_pembulatan;
                $hapusTarif             = $request->hapus_tarif;

                for ($countJenisTarif = 0; $countJenisTarif < count($tarifId); $countJenisTarif++) {
                    if ($hapusTarif[$countJenisTarif]=="Hapus") {
                        MasterTarif::where("id", $tarifId[$countJenisTarif])->delete();
                    } else {
                        MasterTarif::updateOrCreate(
                            [
                                "id" => $tarifId[$countJenisTarif]
                            ],
                            [
                                "tindakan_id"               => $request->id,
                                "tarif_jenis_id"            => $jenisTarifId[$countJenisTarif],
                                "fixed_cost"                => CustomHelpers::parseNumber($fixedCost[$countJenisTarif]),
                                "dsc_cost"                  => CustomHelpers::parseNumber($DscCost[$countJenisTarif]),
                                "lab_cost"                  => CustomHelpers::parseNumber($labCost[$countJenisTarif]),
                                "total_cost"                => CustomHelpers::parseNumber($totalCost[$countJenisTarif]),
                                "laba"                      => CustomHelpers::parseNumber($laba[$countJenisTarif]),
                                "harga_jual"                => CustomHelpers::parseNumber($hargaJual[$countJenisTarif]),
                                "jasa_medis"                => CustomHelpers::parseNumber($jasaMedis[$countJenisTarif]),
                                "jasmed_dokter_bedah"       => CustomHelpers::parseNumber($jasmedDokterBedah[$countJenisTarif]),
                                "jasmed_dokter_anastesi"    => CustomHelpers::parseNumber($jasmedDokterAnastesi[$countJenisTarif]),
                                "jasmed_perawat_anastesi"   => CustomHelpers::parseNumber($jasmedPerawatAnastesi[$countJenisTarif]),
                                "tarif"                     => CustomHelpers::parseNumber($tarif[$countJenisTarif]),
                                "tarif_pembulatan"          => CustomHelpers::parseNumber($tarifPembulatan[$countJenisTarif])
                            ]
                        );
                    }
                }

                DB::commit();
                $this->forgetCache();
                $response   = array(
                    'status'        => true,
                    'message'       => 'Update data sukses',
                );
            } catch (\Exception $e) {
                DB::rollback();
                $response   =  array(
                    'status'        => false,
                    'message'       => 'Update data gagal.',
                    'error'         => $e->getMessage()
                );
            }
        }

        if ($checkKode != 0 and $checkKodeID != 1) {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal. Kode tindakan telah ada!'
            );
        }
        return response()->json($response);
    }

    public function delete(Request $request)
    {
        $tindakan = MasterTindakan::find($request->id);
        $delete = $tindakan->delete();
        $deleteTindakanSpesialis = MasterSpesialisTindakan::where('master_tindakan_id', $request->id)->forceDelete(); //menghapus tindakan pada spesialis

        if ($delete) {
            $response = [
                'status' => true,
                'message' => 'Hapus data sukses'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Hapus data gagal'
            ];
        }
        $this->forgetCache();
        return response()->json($response);
    }

    public function hapus(Request $request)
    {
        $tarif = MasterTarif::find($request->id);
        $delete = $tarif->delete();

        if ($delete) {
            $response = [
                'status' => true,
                'message' => 'Hapus data sukses'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Hapus data gagal'
            ];
        }
        $this->forgetCache();
        return response()->json($response);
    }

    public function getTindakanByID(Request $request)
    {
        $data = LogTindakan::where('id', '=', $request->id)->first();
        if ($data) {
            $response = [
                'status' => true,
                'message' => 'Request data sukses.',
                'data' => $data
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Request data gagal.',
                'data' => ''
            ];
        }
        return response()->json($response);
    }

    public function updateDiskonLogTindakanByID(Request $request)
    {
        try {
            $updateResult = LogTindakan::where('id', '=', $request->log_tindakan_id);
            $data = $updateResult->first();
            $pph = (($data->jasa_medis - CustomHelpers::parseNumber($request->diskon_jasa_medis_rp))) / 2 * 0.05;
            $result = $updateResult->update(
                [
                    'diskon_laba_pr' => CustomHelpers::parseNumber($request->diskon_rsigm_pr),
                    'diskon_laba_rp' => CustomHelpers::parseNumber($request->diskon_rsigm_rp),
                    'diskon_jasa_medis_pr' => CustomHelpers::parseNumber($request->diskon_jasa_medis_pr),
                    'diskon_jasa_medis_rp' => CustomHelpers::parseNumber($request->diskon_jasa_medis_rp),
                    'pph_rp' => $pph,
                    'tarif' => CustomHelpers::parseNumber($request->tarif_akhir),
                    'tarif_pembulatan' => CustomHelpers::parseNumber($request->tarif_pembulatan),
                    'jumlah' => CustomHelpers::parseNumber($request->jumlah),
                    'total_tarif' => CustomHelpers::parseNumber($request->total_tarif)
                ]
            );

            $diskon_pr = CustomHelpers::parseNumber($request->diskon_jasa_medis_pr);

            // update jasa medis pada log_tindakan_karyawan
            DB::statement("UPDATE
                log_tindakan_karyawan ltk
                SET
                ltk.jasa_medis_pr = $diskon_pr,
                ltk.jasa_medis_rp = round(ltk.total_jasa_medis * $diskon_pr / 100)
                WHERE
                ltk.log_tindakan_id = $request->log_tindakan_id
                AND ltk.deleted_at IS NULL;");

            // update pph pada log_tindakan_karyawan
            DB::statement("UPDATE
                log_tindakan_karyawan ltk
                SET
                ltk.pph_rp = (ltk.total_jasa_medis - ltk.jasa_medis_rp) / 2 * 0.05
                WHERE
                ltk.log_tindakan_id = $request->log_tindakan_id
                AND ltk.deleted_at IS NULL;");

            // simpan data total cost
            $total_cost = LogTindakan::where('log_type', '=', $data->log_type)
                ->where('log_id', '=', $data->log_id)
                ->where('log_pendaftaran_id', '=', $data->log_pendaftaran_id)
                ->sum('total_tarif');
            RiwayatPasien::where('log_pendaftaran_id', '=', $data->log_pendaftaran_id)
                ->where('log_type', '=', $data->log_type)
                ->where('log_id', '=',  $data->log_id)
                ->update(
                    [
                        'total_cost' => $total_cost
                    ]
                );

            if ($result) {
                $response = [
                    'status' => true,
                    'message' => 'Request data sukses.',
                    'data' => $updateResult
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Update data gagal.',
                    'data' => ''
                ];
            }
        } catch (\Exception $e) {
            $response   =  array(
                'status' => false,
                'message' => $e->getMessage()
            );
        }
        return response()->json($response);
    }

    public function deleteLogTindakan(Request $request, LogTindakanRepository $logTindakanRepository)
    {
        $deleteLogTindakan = $logTindakanRepository->deleteLogTindakan($request->id, $request->log_pendaftaran_id);

        if ($deleteLogTindakan) {
            $response = [
                'status' => true,
                'message' => 'Tindakan berhasil dihapus',
                'note' => '',
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Tindakan gagal dihapus',
                'note' => '',
            ];
        }

        return response()->json($response);
    }

    public function dataDetail($id)
    {
        $dataDetail = MasterTindakan::where('id', $id)
            ->with(['masterTarif', 'masterTarif.jenisTarif'])
            ->first();
        return response()->json($dataDetail);
    }

    public function dataTarifDetail($id)
    {
        $dataDetail = MasterTarif::where('id', $id)
            ->with(['jenisTarif'])
            ->first();
        return response()->json($dataDetail);
    }

    public function insertTindakanLabDental(Request $request)
    {
        $rules = [
            'select_tindakan_lab_dental'=> 'required',
            'log_pendaftaran_id'        => 'required',
            'rekam_medis_id'            => 'required',
            'pasien_id'                 => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => $validator->errors()
                    ]
                );
        }
        $infoTindakan = MasterTarif::where('id', $request->select_tindakan_lab_dental)->first();

        $LogTindakanCreated = LogTindakan::create(
            [
                'log_type'          => 'Lab Dental',
                'log_table'         => 'log_rekam_medis',
                'log_pendaftaran_id'=> $request->log_pendaftaran_id,
                'log_id'            => $request->rekam_medis_id,
                'pasien_id'         => $request->pasien_id,
                'keterangan'        => '',
                'tindakan_id'       => $infoTindakan->tindakan_id,
                'tarif_jenis_id'    => $infoTindakan->tarif_jenis_id,
                'kode_tindakan'     => $infoTindakan->masterTindakan->kode_tindakan,
                'nama_tindakan'     => $infoTindakan->masterTindakan->tindakan,
                'nama_tarif_jenis'  => $infoTindakan->jenisTarif->nama_tarif_jenis,
                'fixed_cost'        => 0, // $infoTindakan->fixed_cost,
                'variable_cost'     => 0, // $infoTindakan->variable_cost ,
                'total_cost'        => 0, // $infoTindakan->total_cost,
                'laba'              => 0, // $infoTindakan->laba,
                'harga_jual'        => 0, // $infoTindakan->harga_jual,
                'jasa_medis'        => 0, // $infoTindakan->jasa_medis,
                'pph_pr'            => 0, // 0.05,
                'pph_rp'            => 0, // $pph,
                'tarif'             => $infoTindakan->lab_cost, // $infoTindakan->tarif,
                'tarif_pembulatan'  => $infoTindakan->lab_cost, // $infoTindakan->tarif_pembulatan,
                'jumlah'            => 1, // $request->jumlah,
                'total_tarif'       => $infoTindakan->lab_cost, // $request->biaya_tindakan,
                'user_id'           => Auth::user()->id,
                'dsc_cost'          => 0, // $infoTindakan->dsc_cost,
                'lab_cost'          => $infoTindakan->lab_cost,
                'anestesi'          => $infoTindakan->masterTindakan->anastesi,
                'tindakan_lab'      => $infoTindakan->masterTindakan->tindakan_lab
            ]
        )->id;
        $this->forgetCache();
        $response = [
            'status'    => true,
            'message'   => 'Request data sukses.',
            'data'      => $LogTindakanCreated
        ];
        return response()->json($response);
    }

    public function insertTindakanTambahanLabDental(Request $request)
    {
        $rules = [
            'id_tindakan'               => 'required',
            'nama_tindakan_tambahan'    => 'required',
            'biaya_tindakan_tambahan'   => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => $validator->errors()
                    ]
                );
        }
        $idTindakan = $request->id_tindakan;

        DB::statement("DELETE FROM log_tindakan_dental WHERE log_tindakan_id=$idTindakan");
        for ($countTindakanTambahan=0; $countTindakanTambahan < count($request->nama_tindakan_tambahan); $countTindakanTambahan++) {
            LogTindakanDental::create(
                [
                    'log_tindakan_id'   => $idTindakan,
                    // 'tindakan_id'       => $tindakan,
                    'nama_tindakan'     => $request->nama_tindakan_tambahan[$countTindakanTambahan],
                    // 'tarif_jenis_id'    => $infoTindakan['tarif_jenis_id'],
                    // 'nama_tarif_jenis'  => $infoTindakan['jenis_tarif']['nama_tarif_jenis'],
                    // 'kode_tindakan'     => $infoTindakan['master_tindakan']['kode_tindakan'],
                    'fixed_cost'        => $request->biaya_tindakan_tambahan[$countTindakanTambahan],
                    // 'variable_cost'     => $infoTindakan['variable_cost'],
                    'total_cost'        => $request->biaya_tindakan_tambahan[$countTindakanTambahan],
                    // 'laba'              => $infoTindakan['laba'],
                    'harga_jual'        => $request->biaya_tindakan_tambahan[$countTindakanTambahan],
                    // 'jasa_medis'        => $infoTindakan['jasa_medis'],
                    // 'pph_pr'            => 0.05,
                    // 'pph_rp'            => $pph,
                    'jumlah'            => 1,
                    'tarif'             => $request->biaya_tindakan_tambahan[$countTindakanTambahan],
                    'tarif_pembulatan'  => $request->biaya_tindakan_tambahan[$countTindakanTambahan],
                    'total_tarif'       => $request->biaya_tindakan_tambahan[$countTindakanTambahan]
                ]
            );
        }

        // if ($result) {
            $response = [
                'status' => true,
                'message' => 'Request data sukses.',
                // 'data' => $updateResult
            ];
        //     } else {
        //         $response = [
        //             'status' => false,
        //             'message' => 'Update data gagal.',
        //             'data' => ''
        //         ];
        //     }
        // } catch (\Exception $e) {
        //     $response   =  array(
        //         'status' => false,
        //         'message' => $e->getMessage()
        //     );
        // }
        $this->forgetCache();
        return response()->json($response);
    }

    public function getTindakanLabDental(Request $request)
    {
        $rules = [
            'id_tindakan'   => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => $validator->errors()
                    ]
                );
        }

        $getData = LogTindakanDental::where('log_tindakan_id', $request->id_tindakan)->get();
        $response = [
            'status'    => true,
            'message'   => 'Request data sukses.',
            'data'      => $getData
        ];
        return response()->json($response);
    }

    public function getTarifByID(Request $request)
    {
        $rules = [
            'id'   => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => $validator->errors()
                    ]
                );
        }

        $getData = MasterTarif::where('id', $request->id)->first();
        $response = [
            'status'    => true,
            'message'   => 'Request data sukses.',
            'data'      => $getData
        ];
        return response()->json($response);
    }

    public function select2(Request $request)
    {
        $data = [];
        $dataTindakan = MasterTindakan::select('id', 'kode_tindakan', 'tindakan', 'simbol_odontogram')
            ->where('kode_tindakan', 'like', "%$request->q%")
            ->orWhere('tindakan', 'like', "%$request->q%")
            ->offset(0)
            ->limit($request->page)
            ->orderBy('kode_tindakan', 'asc')
            ->get()->toArray();
        foreach ($dataTindakan as $item) {
            $data[] = [
                'id' => $item['id'],
                'text' => $item['kode_tindakan'] . ' - ' . $item['tindakan'],
                'tindakan' => $item['tindakan'],
                'kode_tindakan' => $item['kode_tindakan'],
                'simbol_odontogram' => $item['simbol_odontogram'],
            ];
        }
        return response()->json($data);
    }

    public function forgetCache()
    {
        cache()->forget('master_tindakan_1');
        cache()->forget('master_tindakan_2');
        cache()->forget('master_tindakan_other');
    }
}
