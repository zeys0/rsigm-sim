<?php

namespace App\Http\Controllers;

use App\MasterObatSatuan;
use Illuminate\Http\Request;
use DataTables;
use DB;

class MasterObatSatuanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.obat.obat_satuan');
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
                                    data-id="'      . $data->id               . '" 
                                    data-nama="'    . $data->nama_satuan    . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'    . $data->id               . '" 
                                    data-nama="'    . $data->nama_satuan    . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate(
            $request, 
            [
                'nama_satuan'      => 'required|unique:master_obat_satuan',
            ]
        );

        $resultCreate = MasterObatSatuan::create(
            [
                'nama_satuan'     => $request->nama_satuan,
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
     * Display the specified resource.
     *
     * @param  \App\MasterObatSatuan  $masterObatSatuan
     * @return \Illuminate\Http\Response
     */
    public function show(MasterObatSatuan $masterObatSatuan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\MasterObatSatuan  $masterObatSatuan
     * @return \Illuminate\Http\Response
     */
    public function edit(MasterObatSatuan $masterObatSatuan)
    {
        //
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
                'id'        => 'required',
                'nama_satuan'      => 'required|unique:master_obat_satuan',
            ]
        );
        
        $resultUpdate = MasterObatSatuan::where('id', '=', $request->id)
            ->update(
                [
                    'nama_satuan'     => $request->nama_satuan,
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

        $resultCheck = DB::select(
            "SELECT * FROM master_obat 
            WHERE satuan_id=$request->id AND deleted_at IS NULL;"
        );

        if (count($resultCheck)==0) {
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
