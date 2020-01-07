<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterTindakan;
use DataTable;
use Yajra\DataTables\Facades\DataTables;

class TindakanRawatinapController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.tindakan.rawatinap.tindakan_rawatinap');
    }

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $tindakan = MasterTindakan::where('type', 'Rawat Inap')->where('deleted_at', null)->latest();
            return DataTables::of($tindakan)
                ->addColumn('action', function ($tindakan) {
                    $button = '<div class="btn-group">
                                    <button class="btn btn-warning btn-xs btn-edit"
                                        data-id="'          . $tindakan->id         . '" 
                                        data-tindakan="'    . $tindakan->tindakan   . '" 
                                        data-harga="'       . $tindakan->harga      . '">
                                    <i class="icon-note"></i></button>
                                    <button class="btn btn-xs btn-danger btn-delete" 
                                        data-id="'          . $tindakan->id         . '" 
                                        data-token="'       . csrf_token()          . '">
                                    <i class="icon-trash"></i></button>
                                </div>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $this->validate(
            $request,
            [
                'tindakan' => 'required',
                'harga' => 'required'
            ]
        );

        $store = MasterTindakan::create(
            [
                "type" => 'Rawat Inap',
                "tindakan" => $request->tindakan,
                "harga" => $request->harga,
            ]
        );

        if ($store) {
            $response = [
                'status' => true,
                'message' => 'Tambah data sukses'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Tambah data gagal'
            ];
        }

        return response()->json($response);
    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

        $this->validate(
            $request,
            [
                'tindakan' => 'required',
                'harga' => 'required'
            ]
        );

        $update = MasterTindakan::where('id', '=', $request->id)
            ->update([
                "type" => 'Rawat Inap',
                "tindakan" => $request->tindakan,
                "harga" => $request->harga,
            ]);


        if ($update) {
            $response = [
                'status' => true,
                'message' => 'Update data sukses'
            ];
        } else {
            $response = [
                'status' => false,
                'message' => 'Update data gagal'
            ];
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request)
    {
        $tindakan = MasterTindakan::find($request->id);
        $delete = $tindakan->delete();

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
}
