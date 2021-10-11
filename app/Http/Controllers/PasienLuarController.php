<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\CustomHelpers;
use App\Pasien;
use DataTables;
use DB;

class PasienLuarController extends Controller
{
    public function index()
    {
        return view('pages.pasien_luar.data_pasien_luar');
    }

    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'nama' => 'required',
                'kelamin' => 'required',
                'tanggal_lahir' => 'required',
                'alamat' => 'required',
                'telepon' => 'required|numeric',
                'ktp' => 'required|unique:pasien,ktp'
            ]
        );

        $resultCreate = Pasien::create(
            [
                'nama' => $request->nama,
                'kelamin' => $request->kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'telp' => $request->telepon,
                'ktp' => $request->ktp,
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

    public function update(Request $request)
    {
        $this->validate(
            $request,
            [
                'id' => 'required',
                'nama' => 'required',
                'kelamin' => 'required',
                'tanggal_lahir' => 'required',
                'alamat' => 'required',
                'telepon' => 'required|numeric',
                'ktp' => 'required|unique:pasien,ktp,' . $request->id . ',id'
            ]
        );

        $resultUpdate = Pasien::find($request->id)->update(
            [
                'nama' => $request->nama,
                'kelamin' => $request->kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'telp' => $request->telepon,
                'ktp' => $request->ktp,
            ]
        );

        if ($resultUpdate) {
            $response = array(
                'status' => true,
                'message' => 'Update data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal.'
            );
        }

        return response()->json($response);
    }

    public function delete(Request $request, $id)
    {
        $resultDelete = Pasien::find($id)->delete();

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

    public function data(Request $request)
    {
        $dataPasien = Pasien::where('pasien_type', '=', 'pasien_luar');

        return Datatables::of($dataPasien)->addColumn(
            'action',
            function ($data) {
                return '<div class="btn-group">
                            <a href="' . url('/admin/pasienLuar', $data->id) . '" class="btn btn-success btn-xs"><i class="la flaticon-search-2"></i></a>
                            <button id="btn-ubah" class="btn btn-xs btn-warning"
                                data-id="'       . $data->id           . '"
                                data-nama="'     . $data->nama   . '"
                                data-kelamin="'    . $data->kelamin   . '"
                                data-tanggal_lahir="'   . $data->tanggal_lahir   . '"
                                data-alamat="' . $data->alamat  . '"
                                data-telepon="' . $data->telp   . '"
                                data-ktp="' . $data->ktp   . '"
                                ><i class="icon-note"></i></button>
                        </div>';
            }
        )
        ->addIndexColumn()
        ->rawColumns(['action'])
        ->make(true);
    }

    public function detail($id)
    {
        $data = Pasien::where('id', $id)->first();

        return view('pages.pasien_luar.detail_pasien_luar', compact('data'));
    }
}
