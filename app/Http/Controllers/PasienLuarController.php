<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\CustomHelpers;
use App\MasterPasienLuar;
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
                'ktp' => 'required|unique:master_pasien_luar,ktp'
            ]
        );

        $resultCreate = MasterPasienLuar::create(
            [
                'nama' => $request->nama,
                'kelamin' => $request->kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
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
                'ktp' => 'required|unique:master_pasien_luar,ktp,' . $request->id . ',id'
            ]
        );

        $resultUpdate = MasterPasienLuar::find($request->id)->update(
            [
                'nama' => $request->nama,
                'kelamin' => $request->kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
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
        $resultDelete = MasterPasienLuar::find($id)->delete();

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
        $dataMasterPasienLuar = MasterPasienLuar::query();

        return Datatables::of($dataMasterPasienLuar)->addColumn(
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
                                data-telepon="' . $data->telepon   . '"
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
        $data = MasterPasienLuar::where('id', $id)->first();

        return view('pages.pasien_luar.detail_pasien_luar', compact('data'));
    }
}
