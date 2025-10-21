<?php

namespace App\Http\Controllers;

use App\Services\AplicaresService;
use Illuminate\Http\Request;

class AplicaresController extends Controller
{
    function __construct()
    {
        // code here
    }

    public function index(Request $request)
    {
        try {
            $data['app'] = $this->app;
            $aplicaresService = new AplicaresService();
            $getDataKelas = $aplicaresService->getReferensiKelasKamar();

            $data['kelas'] = (object) $getDataKelas;
            $data['kelas'] = json_decode(json_encode($data['kelas']), true);
            usort($data['kelas'], function($a, $b) {
                return strcmp($a['kodekelas'], $b['kodekelas']);
            });

            // Data Kamar
            $getData = $aplicaresService->getKetersediaanKamar();
            $data['kamar'] = (object) $getData->response;
            $data['kamar'] = json_decode(json_encode($data['kamar']), true);
            usort($data['kamar'], function($a, $b) {
                return strcmp($a['kodekelas'], $b['kodekelas']);
            });
        } catch (\Throwable $th) {
            $data = [
                'message' => $th->getMessage(),
                'code' => $th->getCode()
            ];
            return view('error', $data);
        }
        return view('pages.aplicares.ketersediaan_kamar', $data);
    }

    public function viewTable(Request $request)
    {
        try {
            $data['app'] = $this->app;
            $aplicaresService = new AplicaresService();
            // Data Kamar
            $getData = $aplicaresService->getKetersediaanKamar();
            $data['kamar'] = (object) $getData->response;
            $data['kamar'] = json_decode(json_encode($data['kamar']), true);
            usort($data['kamar'], function($a, $b) {
                return strcmp($a['kodekelas'], $b['kodekelas']);
            });
        } catch (\Throwable $th) {
            $data = [
                'message' => $th->getMessage(),
                'code' => $th->getCode()
            ];
            return view('error', $data);
        }
        return view('pages.aplicares.view_table_ketersediaan_kamar', $data);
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
}
