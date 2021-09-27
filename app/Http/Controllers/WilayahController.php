<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\WilayahProvinsi;
use App\WilayahKota;
use App\WilayahKecamatan;
use App\WilayahKelurahan;
use App\Http\Responses\SelectOptionResponse;
use DB;

class WilayahController extends Controller
{
    public function selectProvinsi(Request $request)
    {
        $dataWilayahProvinsi = WilayahProvinsi::select('id', 'nama', 'nama as text')
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        return new SelectOptionResponse($dataWilayahProvinsi);
    }

    public function selectKota(Request $request)
    {
        $dataWilayahKota = WilayahKota::select('id', 'nama', 'provinsi_id', 'nama as text')
            ->with('wilayah_provinsi:id,nama')
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->where('provinsi_id', 'like', '%' . $request->provinsi_id . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        return new SelectOptionResponse($dataWilayahKota);
    }

    public function selectKecamatan(Request $request)
    {
        $dataWilayahKecamatan = WilayahKecamatan::select('id', 'nama', 'kota_id', 'nama as text')
            ->with('wilayah_kota')
            ->with('wilayah_kota.wilayah_provinsi')
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->where('kota_id', 'like', '%' . $request->kota_id . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        return new SelectOptionResponse($dataWilayahKecamatan);
    }

    public function selectKelurahan(Request $request)
    {
        $dataWilayahKelurahan = WilayahKelurahan::select('id', 'nama', 'kecamatan_id', 'nama as text')
            ->with('wilayah_kecamatan')
            ->with('wilayah_kecamatan.wilayah_kota')
            ->with('wilayah_kecamatan.wilayah_kota.wilayah_provinsi')
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->where('kecamatan_id', 'like', '%' . $request->kecamatan_id . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        return new SelectOptionResponse($dataWilayahKelurahan);
    }

    public function getAlamat(Request $request)
    {
        $kelurahan = WilayahKelurahan::find($request->id);
        $kecamatan = WilayahKecamatan::find($kelurahan->kecamatan_id);
        $kota = WilayahKota::find($kecamatan->kota_id);
        $provinsi = WilayahProvinsi::find($kota->provinsi_id);

        if ($kelurahan && $kecamatan && $kota && $provinsi) {
            $response = [
                'status' => true,
                'message' => 'Data ditemukan',
                'wilayah' => [
                    'provinsi' => $provinsi->nama,
                    'provinsi_id' => $provinsi->id,
                    'kota' => $kota->nama,
                    'kota_id' => $kota->id,
                    'kecamatan' => $kecamatan->nama,
                    'kecamatan_id' => $kecamatan->id,
                    'kelurahan' => $kelurahan->nama,
                    'kelurahan_id' => $kelurahan->id,
                ]
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ];
        }

        return response()->json($response);
    }

    // tambah data provinsi
    public function tambahProvinsi(Request $request){
        $id = WilayahProvinsi::orderBy('id', 'DESC')->first()->id + 1;
        $this->validate(
            $request,
            [
                'provinsi' => 'required',
            ]
        );
        $resultCreate = WilayahProvinsi::create(
            [
                'id'   => $id,
                'nama' => $request->provinsi,
            ]
        );

        if ($resultCreate) {
            $response = array(
                'status' => true,
                'message' => 'Simpan data sukses.'
            );
        } else {
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.'
            );
        }
        return response()->json($response);
    }

    // tambah data kota
    public function tambahKota(Request $request){
        $id = WilayahKota::orderBy('id', 'DESC')->where('id', 'like', $request->provinsiKota.'%')->first()->id+1;
        $this->validate(
            $request,
            [
                'provinsiKota' => 'required',
                'kota' => 'required',
            ]
        );

        $resultCreate = WilayahKota::create(
            [
                'id'   => $id,
                'provinsi_id' => $request->provinsiKota,
                'nama' => $request->kota,
            ]
        );

        if ($resultCreate) {
            $response = array(
                'status' => true,
                'message' => 'Simpan data sukses.'
            );
        } else {
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.'
            );
        }

        return response()->json($response);
    }

    // tambah data kecamatan
    public function tambahKecamatan(Request $request){
        $id = WilayahKecamatan::orderBy('id', 'DESC')->where('id', 'like', $request->kotaKecamatan.'%')->first()->id+1;
        $this->validate(
            $request,
            [
                'kotaKecamatan' => 'required',
                'kecamatan' => 'required',
            ]
        );

        // dd($id);
        $resultCreate = WilayahKecamatan::create(
            [
                'id'   => $id,
                'kota_id' => $request->kotaKecamatan,
                'nama' => $request->kecamatan,
            ]
        );

        if ($resultCreate) {
            $response = array(
                'status' => true,
                'message' => 'Simpan data sukses.'
            );
        } else {
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.'
            );
        }

        return response()->json($response);
    }

    // tambah data kelurahan
    public function tambahKelurahan(Request $request){
        $id = WilayahKelurahan::orderBy('id', 'DESC')->where('id', 'like', $request->kecamatanKelurahan.'%')->first()->id+1;
        $this->validate(
            $request,
            [
                'kecamatanKelurahan' => 'required',
                'kelurahan' => 'required',
            ]
        );

        // dd($id);
        $resultCreate = WilayahKelurahan::create(
            [
                'id'   => $id,
                'kecamatan_id' => $request->kecamatanKelurahan,
                'nama' => $request->kelurahan,
            ]
        );

        if ($resultCreate) {
            $response = array(
                'status' => true,
                'message' => 'Simpan data sukses.'
            );
        } else {
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.'
            );
        }

        return response()->json($response);
    }
}
