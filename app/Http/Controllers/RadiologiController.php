<?php

namespace App\Http\Controllers;

use App\Http\Responses\RadiologiFormResponse;
use App\RadiologiImage;
use App\Repositories\LogRadiologiRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Services\DatatableService;
use App\Services\RadiologiService;
use App\Services\PendaftaranService;
use Illuminate\Http\Request;
use App\MasterTindakan;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Responses\SelectOptionResponse;
use App\LogRadiologi;
use App\MasterTarif;
use App\Repositories\LogTindakanRepository;
use Illuminate\Support\Facades\DB;
use Validator;

class RadiologiController extends Controller
{
    public function index()
    {
        return view('pages.radiologi.antrian_radiologi');
    }

    public function report()
    {
        $teknikRadiologiList = MasterTindakan::where('type', '=', 'Radiologi')->get();
        return view('pages.radiologi.report_radiologi', compact('teknikRadiologiList'));
    }

    public function listAntrian(Request $request, DatatableService $datatableService, LogRadiologiRepository $logRadiologiRepository)
    {
        if ($request->status_finalisasi == "All") {
            $data = $logRadiologiRepository->getByDate();
        } else {
            $data = $logRadiologiRepository->getByDateWithStatus($request->status_finalisasi);
        }

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function list(Request $request, DatatableService $datatableService, LogRadiologiRepository $logRadiologiRepository)
    {
        if ($request->status_finalisasi == "All" && $request->jenis_pemeriksaan == "semua") {
            $data = $logRadiologiRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir);
        } else if ($request->status_finalisasi == "All") {
            $data = $logRadiologiRepository->getInRangeWithStatusPemeriksaan($request->tanggal_awal, $request->tanggal_akhir, $request->jenis_pemeriksaan);
        }


        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function show($id, LogRadiologiRepository $logRadiologiRepository, RiwayatPasienRepository $riwayatPasienRepository)
    {
        $radiologi = $logRadiologiRepository->get($id);
        $radiologi_image = $logRadiologiRepository->getImage($id);

        return new RadiologiFormResponse(
            $radiologi,
            $radiologi_image,
            $riwayatPasienRepository->get('Radiologi', $id)
        );
    }

    /**
     * Update Baru Upload Gambar.
     *
     * @param \Illuminate\Http\Request      $request          request
     * @param App\Services\RadiologiService $radiologiService Get Radiologi Service
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, RadiologiService $radiologiService)
    {
        $rules = [
            'dokter_interpretasi'  => 'required',
        ];
        $rulesMessage = [
            'dokter_interpretasi.required' => 'Dokter Interpretasi tidak boleh kosong',
        ];

        if ($request->hasFile('radiologi_image')) {
            $rules = array_merge(
                $rules, [
                    'radiologi_image.*'  => 'mimes:jpeg,jpg,png,doc,docx,pdf,zip,rar|max:8192',
                ]
            );

            $rulesMessage = array_merge(
                $rulesMessage, [
                    'radiologi_image.*.mimes' => 'Hanya file gambar, dokumen, zip, rar, dan pdf yang diperbolehkan',
                    'radiologi_image.*.max' => 'Ukuran maksimum file adalah 8MB',
                ]
            );
        };

        $validator = Validator::make(
            $request->all(), $rules, $rulesMessage
        );

        if ($validator->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => $validator->messages()->first()
                    ]
                );
        }

        $radiologiService->update($request);

        $response = array(
            'status' => true,
            'message' => 'Update data sukses.',
            'note' => '',
        );

        return response()->json($response);
    }

    public function deleteImage(Request $request)
    {
        $resultDelete = RadiologiImage::where('id', '=', $request->id)->delete();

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

    public function teknikRadiologiIndex(Request $request)
    {

        if ($request->ajax()) {

            $dataTeknikRadiologi = MasterTindakan::where([
                    ['deleted_at', '=', null],
                    ['type', '=', 'Radiologi']
                ])->get();

            return Datatables::of($dataTeknikRadiologi)
                ->addColumn(
                    'action',
                    function ($dataTeknikRadiologi) {
                        $button = '<div class="btn-group">
                                        <button class="btn btn-warning btn-xs btn-edit"
                                            data-id="'          . $dataTeknikRadiologi->id      . '"
                                            data-kode_tindakan="'        . $dataTeknikRadiologi->kode_tindakan    . '"
                                            data-tindakan="'        . $dataTeknikRadiologi->tindakan    . '"
                                            data-harga="'       . $dataTeknikRadiologi->harga   . '"
                                            data-tipe="'        . $dataTeknikRadiologi->tipe    . '">
                                        <i class="icon-note"></i></button>
                                        <button class="btn btn-xs btn-danger btn-delete"
                                            data-id="'          . $dataTeknikRadiologi->id         . '"
                                            data-token="'       . csrf_token()          . '">
                                        <i class="icon-trash"></i></button>
                                    </div>';
                        return $button;
                    }
                )
                ->addColumn(
                    'list_harga',
                    function ($dataTeknikRadiologi) {
                        $getHargaList   = $dataTeknikRadiologi->masterTarif;
                        $resultList = '';
                        foreach ($getHargaList as $harga) {
                            $resultList .= '<div class="d-flex justify-content-between" style="border-bottom: solid 1px #dcd6d6;">
                            <div class="p-1">' . $harga->jenisTarif->nama_tarif_jenis . '</div>
                            <div class="p-1">' . number_format($harga->tarif_pembulatan, 0, ",", ".") . '</div></div>';
                        }

                        return $resultList;
                    }
                )
                ->rawColumns(['action', 'list_harga'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('pages.radiologi.teknikRadiologi');
    }

    public function teknikRadiologiStore(Request $request)
    {
        try {
            DB::beginTransaction();
            $checkKode = MasterTindakan::where('kode_tindakan', '=', $request->kode)->where('deleted_at', '=', null)->count();

            if ($checkKode == 0) {
                $storeTeknikRadiologi = MasterTindakan::create(
                    [
                        'kode_tindakan' => $request->kode,
                        'tindakan' => $request->tindakan,
                        'type' => 'Radiologi',
                        'tipe' => $request->tipe,
                    ]
                );

                if ($request->jenis_tarif != "pilih") {
                    MasterTarif::create(
                        [
                            "tindakan_id" => $storeTeknikRadiologi->id,
                            "tarif_jenis_id" => $request->jenis_tarif,
                            "fixed_cost" => $request->fixed,
                            "variable_cost" => $request->variable,
                            "total_cost" => $request->total,
                            "laba" => $request->laba,
                            "harga_jual" => $request->harga,
                            "jasa_medis" => $request->medis,
                            "tarif" => $request->tarif,
                            "tarif_pembulatan" => $request->pembulatan
                        ]
                    );
                    MasterTindakan::where('id', $storeTeknikRadiologi->id)->update(
                        [
                            'harga' => $request->pembulatan
                        ]
                    );
                }


                DB::commit();
                if ($storeTeknikRadiologi) {
                    $response = [
                        'status' => true,
                        'message' => 'Data berhasil ditambahkan'
                    ];
                } else {
                    $response = [
                        'status' => false,
                        'message' => 'Data gagal ditambahkan'
                    ];
                }
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Kode sudah tersedia'
                ];
            }
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
            $response = [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }

        return response()->json($response);
    }

    public function teknikRadiologiUpdate(Request $request)
    {
        try {
            DB::beginTransaction();
            $checkKode = MasterTindakan::where('kode_tindakan', '=', $request->kode)
                ->where('id', '<>', $request->id)->count();

            if ($checkKode == 0) {
                $updateTeknikRadiologi = MasterTindakan::find($request->id)->update(
                    [
                        'kode_tindakan' => $request->kode,
                        'tindakan' => $request->tindakan,
                        'type' => 'Radiologi',
                        'tipe' => $request->tipe,
                    ]
                );

                if ($request->jenis_tarif != "pilih") {
                    MasterTarif::updateOrCreate(
                        [
                            "id" => $request->tarif_id
                        ],
                        [
                            "tindakan_id" => $request->id,
                            "tarif_jenis_id" => $request->jenis_tarif,
                            "fixed_cost" => $request->fixed,
                            "variable_cost" => $request->variable,
                            "total_cost" => $request->total,
                            "laba" => $request->laba,
                            "harga_jual" => $request->harga,
                            "jasa_medis" => $request->medis,
                            "tarif" => $request->tarif,
                            "tarif_pembulatan" => $request->pembulatan
                        ]
                    );
                    $totalHarga = MasterTarif::where('tindakan_id', '=', $request->id)->sum('tarif_pembulatan');
                    MasterTindakan::where('id', $request->id)->update(
                        [
                            'harga' => $totalHarga
                        ]
                    );
                }

                DB::commit();

                if ($updateTeknikRadiologi) {
                    $response = [
                        'status' => true,
                        'message' => 'Data berhasil disimpan'
                    ];
                } else {
                    $response = [
                        'status' => false,
                        'message' => 'Data gagal disimpan'
                    ];
                }
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Kode sudah tersedia'
                ];
            }
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
            $response = [
                'status' => false,
                'message' => $e->getMessage()
            ];

        }

        return response()->json($response);
    }

    public function teknikRadiologiDelete(Request $request)
    {
        try {
            $checkLink = LogRadiologi::where('teknik_radiologi_id', '=', $request->id)->count();

            if ($checkLink == 0) {
                DB::beginTransaction();
                $deleteTeknikRadiologi = MasterTindakan::find($request->id)->delete();
                MasterTarif::where('tindakan_id', '=', $request->id)->delete();
                DB::commit();

                if ($deleteTeknikRadiologi) {
                    $response = [
                        'status' => true,
                        'message' => 'Data berhasil dihapus'
                    ];
                } else {
                    $response = [
                        'status' => false,
                        'message' => 'Data gagal dihapus'
                    ];
                }
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Data tidak bisa dihapus. Masih digunakan pada log radiologi'
                ];
            }
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => true,
                'message' => $e->getMessage()
            ];
        }

        return response()->json($response);
    }

    public function getDataTarif(Request $request)
    {
        if ($request->ajax()) {
            $tarif = MasterTarif::with('jenisTarif:id,nama_tarif_jenis')
                ->where('tindakan_id', $request->tindakan_id)->get();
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
                                        data-total="'    . $tarif->total_cost   . '"
                                        data-laba="'        . $tarif->laba   . '"
                                        data-harga="'       . $tarif->harga_jual   . '"
                                        data-medis="'       . $tarif->jasa_medis   . '"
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

    public function hapusTarif(Request $request)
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

        return response()->json($response);
    }

    public function getList(Request $request)
    {
        $searchNama = strtoupper($request->q);
        $searchJenisTarif = $request->tarif_jenis_id;
        $searchLimit = $request->page;
        $sintaxQuery = "SELECT a.id, a.kode_tindakan, a.tindakan AS `text`, b.tarif_pembulatan,c.nama_tarif_jenis
        FROM master_tindakan a
            LEFT JOIN (master_tarif b
            INNER JOIN master_tarif_jenis c ON b.tarif_jenis_id=c.id)
            ON a.id=b.tindakan_id AND b.tarif_jenis_id=$searchJenisTarif
        WHERE a.`type`='Radiologi' AND UPPER(a.tindakan) LIKE '%$searchNama%' AND
            a.deleted_at is null
        ORDER BY a.tindakan
        LIMIT $searchLimit;";
        $data = DB::select($sintaxQuery);

        $result = new SelectOptionResponse($data);
        return $result->toResponse($request);
    }

    public function insertTindakan(Request $request, LogTindakanRepository $logTindakanRepository)
    {
        $masterTarif = MasterTarif::where('tindakan_id', '=', $request->tindakan_radiologi_id)
            ->where('tarif_jenis_id', '=', $request->jenis_tarif_id)
            ->with('masterTindakan')->with('jenisTarif')->first();

        //menyamakan request pada logTindakanRepository

        $tindakanInfo = $request->all();
        unset($tindakanInfo['_token']);
        unset($tindakanInfo['_method']);
        $addInfo = array(
            'informasi_biaya_tindakan' => json_encode($masterTarif),
            'biaya_tindakan' => $request->jumlah * $masterTarif->tarif_pembulatan,
            'tindakan_id' => $request->tindakan_radiologi_id,
            'keterangan_tindakan' => ''
        );

        $tindakanInfo = array_merge($tindakanInfo, $addInfo);
        $tindakanInfo = json_decode(json_encode($tindakanInfo), FALSE);

        $insertTindakan = $logTindakanRepository->simpanTindakan($tindakanInfo, 'Radiologi', 'log_radiologi', $request->log_id);
        if ($insertTindakan) {
            $response = [
                'status' => true,
                'message' => 'Simpan data sukses',
                'notes' => ''
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Simpan data gagal',
                'notes' => ''
            ];
        }

        return response()->json($response);
    }

    public function deleteTindakan(Request $request, RadiologiService $radiologiService)
    {
        $delete = $radiologiService->deleteTindakan($request->id, $request->pendaftaran_id);

        if ($delete) {
            $response = [
                'status' => true,
                'message' => 'Hapus data sukses',
                'notes' => ''
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Hapus data gagal',
                'notes' => ''
            ];
        }

        return response()->json($response);
    }

    public function getDetailTarif(Request $request, RadiologiService $radiologiService)
    {
        $data = $radiologiService->getDetailTarif($request->id);

        return response()->json($data);
    }
}
