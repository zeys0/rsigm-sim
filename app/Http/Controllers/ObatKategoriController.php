<?php

namespace App\Http\Controllers;

use App\MasterObatKategori;
use App\MasterObat;
use Illuminate\Http\Request;
use DataTables;
use Validator;

class ObatKategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('pages.obat.data_kategori');
    }

    public function data(Request $request)
    {
        $dataMasterObatKategori = MasterObatKategori::get();
        return Datatables::of($dataMasterObatKategori)
            ->addColumn(
                'action', 
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'      . $data->id               . '" 
                                    data-nama="'    . $data->nama_kategori    . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'    . $data->id               . '" 
                                    data-nama="'    . $data->nama_kategori    . '"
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
            'nama_kategori'      => 'required|unique:master_obat_kategori',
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

        $resultCreate = MasterObatKategori::create(
            [
                'nama_kategori'     => $request->nama_kategori,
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
     * @param  \App\MasterObatKategori  $masterObatKategori
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'        => 'required',
                'nama_kategori'      => 'required',
            ]
        );
        
        $checkNama = MasterObatKategori::where('nama_kategori', '=', $request->nama_kategori)->count();
        $checkNamaID = MasterObatKategori::where('nama_kategori', '=', $request->nama_kategori)->where('id', '=', $request->id)->count();

        if ($checkNama == 0) {
            $resultUpdate = MasterObatKategori::where('id', '=', $request->id)
                ->update(
                    [
                        'nama_kategori'     => $request->nama_kategori,
                    ]
                );
        } else if ($checkNamaID == 1) {
            $resultUpdate = MasterObatKategori::where('id', '=', $request->id)
                ->update(
                    [
                        'nama_kategori'     => $request->nama_kategori,
                    ]
                );
        }
        
        if (!isset($resultUpdate)) {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal. Nama kategori telah ada!'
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
     * @param  \App\MasterObatKategori  $masterObatKategori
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

        $resultCheck = MasterObat::where('kategori_id', $request->id)->count();

        if ($resultCheck==0) {
            $resultDelete = MasterObatKategori::findOrFail($request->id)->delete();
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
