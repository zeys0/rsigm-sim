<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\CustomHelpers;
use App\MasterDokterEksternal;
use DataTables;
use DB;

class DokterEksternalController extends Controller
{
    public function index()
    {
        return view('pages.dokter_eksternal.data_dokter_eksternal');
    }

    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'nama' => 'required',
                'alamat' => 'required',
                'telepon' => 'required|numeric',
            ]
        );

        $resultCreate = MasterDokterEksternal::create(
            [
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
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
                'alamat' => 'required',
                'telepon' => 'required|numeric',
            ]
        );

        $resultUpdate = MasterDokterEksternal::where('id', '=', $request->id)->update(
            [
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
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
        $resultDelete = MasterDokterEksternal::where('id', '=', $id)->delete();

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
        $dataMasterDokterEksternal = MasterDokterEksternal::get();

        return Datatables::of($dataMasterDokterEksternal)->addColumn(
            'action',
            function ($data) {
                return '<div class="btn-group">
                            <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                data-id="'       . $data->id           . '" 
                                data-nama="'     . $data->nama   . '"
                                data-alamat="' . $data->alamat  . '"
                                data-telepon="' . $data->telepon   . '"
                                ><i class="icon-note"></i></button>
                            <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                data-id="'      . $data->id               . '" 
                                ><i class="icon-trash"></i></button>
                        </div>';
            }
        )
        ->addIndexColumn()
        ->rawColumns(['action'])
        ->make(true);
    }
}