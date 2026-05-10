<?php

namespace App\Http\Controllers;

use App\MasterObatSatuan;
use App\MasterObat;
use Illuminate\Http\Request;
use DataTables;
use Validator;

class MasterObatSatuanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.obat.data_satuan');
    }

    public function data(Request $request)
    {
        $dataMasterObatSatuan = MasterObatSatuan::get();
        return Datatables::of($dataMasterObatSatuan)
            ->addColumn(
                'action', 
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'          . $data->id          . '" 
                                    data-nama="'        . $data->nama_satuan . '"
                                    data-kode="'        . $data->kode_satuan . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'          . $data->id          . '" 
                                    data-nama="'        . $data->nama_satuan . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validasi = array(
            'nama_satuan'      => 'required|unique:master_obat_satuan',
            'kode_satuan'      => 'nullable|string|max:50',
        );

        $validator = Validator::make($request->all(), $validasi);

        if ($validator->fails()) {
            return response()
            ->json(
                [
                    'status' => false,
                    'message'   => 'Simpan data gagal.'
                ]
            );
        }

        $resultCreate = MasterObatSatuan::create(
            [
                'nama_satuan'     => $request->nama_satuan,
                'kode_satuan'     => $request->kode_satuan,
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

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\MasterObatSatuan  $masterObatSatuan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MasterObatSatuan $masterObatSatuan)
    {
        $this->validate(
            $request,
            [
                'id'           => 'required',
                'nama_satuan'  => 'required',
                'kode_satuan'  => 'nullable|string|max:50',
            ]
        );
        
        $checkNama = MasterObatSatuan::where('nama_satuan', '=', $request->nama_satuan)->count();
        $checkNamaID = MasterObatSatuan::where('nama_satuan', '=', $request->nama_satuan)->where('id', '=', $request->id)->count();

        if ($checkNama == 0) {
            $resultUpdate = MasterObatSatuan::where('id', '=', $request->id)
                ->update(
                    [
                        'nama_satuan'     => $request->nama_satuan,
                        'kode_satuan'     => $request->kode_satuan,
                    ]
                );
        } else if ($checkNamaID == 1) {
            $resultUpdate = MasterObatSatuan::where('id', '=', $request->id)
                ->update(
                    [
                        'nama_satuan'     => $request->nama_satuan,
                        'kode_satuan'     => $request->kode_satuan,
                    ]
                );
        }

        if (!isset($resultUpdate)) {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal. Nama satuan telah ada!'
            );
        } else {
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
        }
        return response()->json($response);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\MasterObatSatuan  $masterObatSatuan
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

        $resultCheck = MasterObat::where('satuan_id', $request->id)->count();

        if ($resultCheck==0) {
            $resultDelete = MasterObatSatuan::findOrFail($request->id)->delete();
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
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Data yang sudah terelasi dengan Master Obat tidak dapat dihapus.'
            );
        }
        return response()->json($response);
    }
}