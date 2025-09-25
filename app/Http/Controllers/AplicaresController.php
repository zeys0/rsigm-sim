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
        $aplicaresService = new AplicaresService();

        // Data Kelas
        $getDataKelas = $aplicaresService->getData();
        // dd($getDataKelas);
        $data['kelas'] = (object) $getDataKelas;
        $data['kelas'] = json_decode(json_encode($data['kelas']), true);
        usort($data['kelas'], function($a, $b) {
            return strcmp($a['kodekelas'], $b['kodekelas']);
        });

        // Data Kamar
        $getData = $aplicaresService->getDatatt();
        $data['kamar'] = (object) $getData->response;
        $data['kamar'] = json_decode(json_encode($data['kamar']), true);
        usort($data['kamar'], function($a, $b) {
            return strcmp($a['kodekelas'], $b['kodekelas']);
        });

        return view('pages.aplicares.ketersediaankamar', $data);
    }

    public function getDatatt()
    {
        $aplicaresService = new AplicaresService();
        $dataTt = $aplicaresService->getDatatt();
        dd($dataTt);
    }

    public function data(Request $request)
    {
        $aplicaresService = new AplicaresService();
        $dataTt = $aplicaresService->getDatatt();
        // dd($dataTt);
        if ($request->ajax()) {
            // $dataketersediaantt = DB::select(
            //     "SELECT bpjs_ketersediaantt.kode_kelas, bpjs_ketersediaantt.nama_kelas, bpjs_ketersediaantt.kode_ruang as koderuang,
            // bpjs_ketersediaantt.nama_ruang as namaruang, bpjs_ketersediaantt.kapasitas, bpjs_ketersediaantt.tersedia,
            // bpjs_ketersediaantt.tersedia_l, bpjs_ketersediaantt.tersedia_p, bpjs_ketersediaantt.tersedia_lp,bpjs_ketersediaantt.`updated_at` AS updatee
            //  FROM bpjs_ketersediaantt"
            // );
            $dataketersediaantt = collect($dataTt);
            dd($dataketersediaantt);

            return Datatables::of($dataketersediaantt)
                ->addColumn(
                    'action',
                    function ($data) {
                        // return '<div class="btn-group">
                        //         <button id="btn-ubah" class="btn btn-xs btn-warning"
                        //             data-kode_kelas="'     . $data['kodekelas']                       . '"
                        //             data-nama_kelas="'     . $data->namakelas                       . '"
                        //             data-koderuang="'      . $data->koderuang                     . '"
                        //             data-namaruang="'     . $data->namaruang                        . '"
                        //             data-kapasitas="' . $data->kapasitas . '"
                        //             data-tersedia="' . $data->tersedia . '"
                        //             data-tersedia_l="' . $data->tersediapria . '"
                        //             data-tersedia_p="' . $data->tersediawanita . '"
                        //             data-tersedia_lp="' . $data->tersediapriawanita . '"

                        //             ><i class="icon-note"></i>
                        //         </button>
                        //         <button id="btn-hapus" class="btn btn-xs btn-danger"
                        //             data-kode_kelas="'     . $data->kodekelas                       . '"
                        //             data-nama_kelas="'     . $data->namakelas                       . '"
                        //             data-koderuang="'      . $data->koderuang                     . '"
                        //             data-namaruang="'     . $data->namaruang                        . '"
                        //             data-kapasitas="' . $data->kapasitas . '"
                        //             data-tersedia="' . $data->tersedia . '"
                        //             data-tersedia_l="' . $data->tersediapria . '"
                        //             data-tersedia_p="' . $data->tersediawanita . '"
                        //             data-tersedia_lp="' . $data->tersediapriawanita . '"
                        //         ><i class="icon-trash"></i>
                        //         </button>

                        //     </div>';
                        return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-kode_kelas="' . $data['kodekelas'] . '"
                                    ><i class="icon-note"></i>
                                </button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-kode_kelas="' . $data['kodekelas'] . '"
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
        $kelas = explode(' - ', $request->kelas);
        $kode_kelas = $kelas[0];
        $nama_kelas = $kelas[1];

        $data = [
            'kodekelas' => $kode_kelas,
            'namakelas' => $nama_kelas,
            'koderuang' => $request->kode_ruang,
            'namaruang' => $request->nama_ruang,
            'kapasitas' => $request->kapasitas,
            'tersedia' => $request->tersedia,
            'tersediapria' => $request->tersedia_l,
            'tersediawanita' => $request->tersedia_p,
            'tersediapriawanita' => $request->tersedia_lp,
        ];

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
        $updateAplicares = new AplicaresService();
        $kelas = explode(' - ', $request->kelas);
        $kode_kelas = $kelas[0];
        $nama_kelas = $kelas[1];

        $data = [
            'kodekelas' => $kode_kelas,
            'namakelas' => $nama_kelas,
            'koderuang' => $request->kode_ruang,
            'namaruang' => $request->nama_ruang,
            'kapasitas' => $request->kapasitas,
            'tersedia' => $request->tersedia,
            'tersediapria' => $request->tersedia_l,
            'tersediawanita' => $request->tersedia_p,
            'tersediapriawanita' => $request->tersedia_lp,
        ];

        $updateApi = $updateAplicares->updateAplicares($data);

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

        $data = [
            'kodekelas' => $request->kodekelas,
            'koderuang' => $request->koderuang,
        ];
        $obj1 = $createAplicares->deleteAplicares($data);

        if ($obj1 = 1) {
            $response   = array(
                'status'    => true,
                'message'   => 'Hapus data sukses.',
                'code' => $obj1,
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Hapus data gagal.',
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
