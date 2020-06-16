<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\CustomHelpers;
use App\MasterBahan;
use DataTables;
use DB;

class MasterBahanController extends Controller
{
    public function index() 
    {
        
        return view('pages.bahan.data_bahan');
    }

    public function store(Request $request)
    {
        $this->validate(
            $request, 
            [
                'kode_bahan'   => 'required',
                'nama_bahan'     => 'required',
                'harga_beli'   => 'required',
                'harga_pokok'     => 'required',
                'harga_jual'    => 'required',
            ]
        );
        
        $resultCreate = MasterBahan::create(
            [
                'kode_bahan'   => $request->kode_bahan,
                'nama_bahan'   => $request->nama_bahan,
                'harga_beli'   => CustomHelpers::parseNumber($request->harga_beli),
                'harga_pokok'  => CustomHelpers::parseNumber($request->harga_pokok),
                'harga_jual'   => CustomHelpers::parseNumber($request->harga_jual) 
            ]
        );

        if ($resultCreate) {
            $response   = array(
                'status'    => true,
                'message'   => 'Simpan data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Simpan data gagal.'
            );
        }

        return response()->json($response);
    }

    public function update(Request $request)
    {
        $this->validate(
            $request, 
            [
                'id'           => 'requierd',
                'kode_bahan'   => 'required',
                'nama_bahan'     => 'required',
                'harga_beli'   => 'required',
                'harga_pokok'     => 'required',
                'harga_jual'    => 'required',
            ]
        );
        
        $resultUpdate = MasterBahan::where('id', '=', $request->id)
            ->update(
                [
                    'kode_bahan'   => $request->kode_bahan,
                    'nama_bahan'   => $request->nama_bahan,
                    'harga_beli'   => CustomHelpers::parseNumber($request->harga_beli),
                    'harga_pokok'  => CustomHelpers::parseNumber($request->harga_pokok),
                    'harga_jual'   => CustomHelpers::parseNumber($request->harga_jual)
                ]
            );

        if ($resultUpdate) {
            $response   = array(
                'status'    => true,
                'message'   => 'Update data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal.'
            );
        }
        return response()->json($response);
    }

    public function destroy(Request $request, $id)
    {
        
        $resultDelete = MasterBahan::where('id', '=', $id)->delete();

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
        $dataMasterBahan = MasterBahan::get();
                            
        return Datatables::of($dataMasterBahan)
            ->addColumn(
                'action', 
                function ($data) {

                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'       . $data->id           . '" 
                                    data-kode_bahan="'     . $data->kode_bahan   . '"
                                    data-nama_bahan="'    . $data->nama_bahan   . '"
                                    data-harga_beli="'   . $data->harga_beli   . '"
                                    data-harga_pokok="' . $data->harga_pokok  . '"
                                    data-harga_jual="' . $data->harga_jual   . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'      . $data->id               . '" 
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

}
