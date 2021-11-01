<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\MasterRekanan;
use Yajra\DataTables\Facades\DataTables;

class RekananDentalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.rekanan_dental.data_rekanan');
    }

    /**
     * FUngsi untuk get data rekanan
     *
     * @param $request menerima data request
     *
     * @return datatables
     */
    public function data(Request $request)
    {
        if ($request->ajax()) {
            $dataRekanan = MasterRekanan::all();
            return DataTables::of($dataRekanan)
                ->addColumn(
                    'action',
                    function ($data) {
                        return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'        . $data->id                   . '"
                                    data-nama="'      . $data->nama                 . '"
                                    data-alamat="'    . $data->alamat               . '"
                                    data-email="'     . $data->email                . '"
                                    data-telepon="'   . $data->telepon              . '"
                                    data-status="'    . $data->status               . '"
                                    ><i class="icon-note"></i>
                                </button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-id="'        . $data->id                   . '"
                                    data-nama="'      . $data->nama                 . '"
                                    data-alamat="'    . $data->alamat               . '"
                                    data-email="'     . $data->email                . '"
                                    data-telepon="'   . $data->telepon              . '"
                                    data-status="'    . $data->status               . '"
                                    ><i class="icon-trash"></i>
                                </button>
                            </div>';
                    }
                )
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
    public function store(Request $request)
    {
        $resultValidation = Validator::make(
            $request->all(),
            [
                'nama'      => 'required',
                'alamat'    => 'required',
                'email'     => 'required',
                'telepon'   => 'required',
            ]
        );
        if ($resultValidation->fails()) {
            $response   = array(
                'status'    => false,
                'message'   => 'Pastikan semua form terisi.',
                'note'      => $resultValidation->errors()
            );
        } else {
            $resultCreate = MasterRekanan::create(
                [
                    'nama'      => $request->nama,
                    'alamat'    => $request->alamat,
                    'email'     => $request->email,
                    'telepon'   => $request->telepon,
                    'status'    => $request->status,
                ]
            );

            if ($resultCreate) {
                $response = array(
                    'status'    => true,
                    'message'   => 'Simpan data sukses.'
                );
            } else {
                $response = array(
                    'status'    => false,
                    'message'   => 'Simpan data gagal.'
                );
            }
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
        $validasi = Validator::make($request->all(),
            [
                'nama'      => 'required',
                'alamat'    => 'required',
                'email'     => 'required',
                'telepon'   => 'required',
            ]
        );

        if ($validasi->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'=> 'Pastikan semua form terisi!'
                    ]
                );
        }

        $resultUpdate = MasterRekanan::where('id', '=', $request->id)
            ->update(
                [
                    'nama'      => $request->nama,
                    'alamat'    => $request->alamat,
                    'email'     => $request->email,
                    'telepon'   => $request->telepon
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'        => 'required'
            ]
        );

        $resultDelete = MasterRekanan::where('id', $request->id)->delete();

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
}
