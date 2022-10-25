<?php

namespace App\Http\Controllers;

use App\KetersediaanTempatTidur;
use App\Services\AplicaresService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class AplicaresController extends Controller
{
    function __construct()
    {
    }
    public function index(Request $request)
    {
        $data['app'] = $this->app;
        return view('pages.aplicares.referensikamar');
    }
    public function indextt()
    {
        $data['app'] = $this->app;
        return view('pages.aplicares.ketersediaankamar');
    }
    public function data(Request $request)
    {
        $aplicaresService = new AplicaresService();
        $dataTt = $aplicaresService->getDatatt();
        if ($request->ajax()) {
            $dataketersediaantt = DB::select(
                "SELECT bpjs_ketersediaantt.kode_kelas, bpjs_ketersediaantt.nama_kelas, bpjs_ketersediaantt.kode_ruang as koderuang,
            bpjs_ketersediaantt.nama_ruang as namaruang, bpjs_ketersediaantt.kapasitas, bpjs_ketersediaantt.tersedia,
            bpjs_ketersediaantt.tersedia_l, bpjs_ketersediaantt.tersedia_p, bpjs_ketersediaantt.tersedia_lp,bpjs_ketersediaantt.`updated_at` AS updatee
             FROM bpjs_ketersediaantt"
            );

            return Datatables::of($dataketersediaantt)
                ->addColumn(
                    'action',
                    function ($data) {
                        return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-kode_kelas="'     . $data->kode_kelas                       . '"
                                    data-nama_kelas="'     . $data->nama_kelas                       . '"
                                    data-koderuang="'      . $data->koderuang                     . '"
                                    data-namaruang="'     . $data->namaruang                        . '"
                                    data-kapasitas="' . $data->kapasitas . '"
                                    data-tersedia="' . $data->tersedia . '"
                                    data-tersedia_l="' . $data->tersedia_l . '"
                                    data-tersedia_p="' . $data->tersedia_p . '"
                                    data-tersedia_lp="' . $data->tersedia_lp . '"

                                    ><i class="icon-note"></i>
                                </button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-kode_kelas="'     . $data->kode_kelas                       . '"
                                    data-nama_kelas="'     . $data->nama_kelas                       . '"
                                    data-koderuang="'      . $data->koderuang                     . '"
                                    data-namaruang="'     . $data->namaruang                        . '"
                                    data-kapasitas="' . $data->kapasitas . '"
                                    data-tersedia="' . $data->tersedia . '"
                                    data-tersedia_l="' . $data->tersedia_l . '"
                                    data-tersedia_p="' . $data->tersedia_p . '"
                                    data-tersedia_lp="' . $data->tersedia_lp . '"
                                ><i class="icon-trash"></i>
                                </button>

                            </div>';
                    }
                )
                ->addIndexColumn()
                ->rawColumns(['action', 'deposit'])
                ->make(true);

            }
    }

    public function create(Request $request)
    {
        $createAplicares = new AplicaresService();

        $data = [
        'kodekelas' =>              $request->kode_kelas,
        'namakelas' =>              $request->nama_kelas,
        'koderuang' =>              $request->kode_ruang,
        'namaruang' =>              $request->nama_ruang,
        'kapasitas' =>              $request->kapasitas,
        'tersedia' =>               $request->tersedia,
        'tersediapria' =>           $request->tersedia_l,
        'tersediawanita' =>         $request->tersedia_p,
        'tersediapriawanita' =>     $request->tersedia_lp,
        ];

        $cek = DB::select(
            "SELECT * FROM bpjs_ketersediaantt
            WHERE (kode_ruang='$request->kode_ruang' OR nama_ruang='$request->nama_ruang')AND deleted_at IS NULL;"
        );

        if (count($cek) > 0) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message' => 'nama ruang atau kode ruang sudah ada'
                    ]
                );
        }

        $resultCreate = KetersediaanTempatTidur::create(
            [
                'kode_kelas' =>     $request->kode_kelas,
               'nama_kelas' =>     $request->nama_kelas,
               'kode_ruang' =>     $request->kode_ruang,
               'nama_ruang' =>     $request->nama_ruang,
               'kapasitas' =>      $request->kapasitas,
                'tersedia' =>       $request->tersedia,
                'tersedia_l' =>     $request->tersedia_l,
                'tersedia_p' =>     $request->tersedia_p,
                'tersedia_lp' =>    $request->tersedia_lp,
            ]
        );


        $obj = $createAplicares->createAplicares($data);


        if ($obj = 1) {
            $response   = array(
                'status'    => true,
                'message'   => 'Tambah data sukses.',
                'code' => $obj,
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Tambah data gagal.',
                'code' => $obj['code'],
            );
        }
        return response()->json($response);
    }
    public function update(Request $request)
    {
        $data = [
            'kodekelas' => $request->kode_kelas,
            'namakelas' => $request->nama_kelas,
            'koderuang' => $request->kode_ruang,
            'namaruang' => $request->nama_ruang,
            'kapasitas' => $request->kapasitas,
            'tersedia' => $request->tersedia,
            'tersediapria' => $request->tersedia_l,
            'tersediawanita' => $request->tersedia_p,
            'tersediapriawanita' => $request->tersedia_lp,
        ];
        $updateAplicares = new AplicaresService();

        $validator = [
            'kode_kelas' => 'required',
            'nama_kelas' => 'required',
        ];
        $validasi = Validator::make($request->all(), $validator);
        if ($validasi->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message' => 'data harus benar tidak boleh sama dengan data sebelumnya',
                    ]
                );
        }

        $kr = $request->kode_ruang;
        $update = date('Y-m-d H-i-s');

        $updateApi = $updateAplicares->updateAplicares($data);


        $resultUpdate = DB::table('bpjs_ketersediaantt')
            ->where('kode_ruang', $request->kode_ruang)
            ->update([
                'kode_kelas' => $request->kode_kelas,
                'nama_kelas' => $request->nama_kelas,
                'kode_ruang' =>  $request->kode_ruang,
                'nama_ruang' => $request->nama_ruang,
                'kapasitas' => $request->kapasitas,
                'tersedia' => $request->tersedia,
                'tersedia_l' => $request->tersedia_l,
                'tersedia_p' => $request->tersedia_p,
                'tersedia_lp' => $request->tersedia_lp,
                'updated_at' => $update,
            ]);

            if($updateApi = 1){
                $response = array(
                    'status' => true,
                    'message' => 'update data sukses',
                );
            }else{
                $response   = array(
                    'status'    => false,
                    'message'   => 'Update data gagal.'
                );
            }

        return response()->json($response);
    }


    public function destroy(Request $request)
    {
        $createAplicares = new AplicaresService();
        $kr = $request->kode_ruang;
        $kodekelas = $request->kodekelas;
        $koderuang =  $request->kode_ruang;



        $data = [
            'kodekelas' => $kodekelas,
            'koderuang' => $koderuang,
        ];
        $obj1 = $createAplicares->deleteAplicares($data);

        $resultDelete = DB::table('bpjs_ketersediaantt')->where('kode_ruang', $kr)->delete();

        if ($obj1 = 1) {
            $response   = array(
                'status'    => true,
                'message'   => 'Tambah data sukses.',
                'code' => $obj1,
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Tambah data gagal.',
                'code' => $obj1['code'],
            );
        }

        return response()->json($response);
    }


    public function getData()
    {
        $aplicaresService = new AplicaresService;
        $data = $aplicaresService->getData();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn(
                'action',
                function ($raw) {
                },

            )
            ->addIndexColumn()
            ->make(true);
    }
}
