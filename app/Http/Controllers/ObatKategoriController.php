<?php

namespace App\Http\Controllers;

use App\MasterObatKategori;
use Illuminate\Http\Request;
use DataTables;
use DB;

class ObatKategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = MasterObatKategori::get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action',
                    function ($data) {
                        $button = '<button type="button" name="edit" id="' . $data->id . '" class="edit btn btn-success btn-sm"><i class="fa fa-pencil-alt"></i></button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="delete" id="' . $data->id . '" class="delete btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>';
                        return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('pages.obat_kategori.index');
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
                'nama_kategori'      => 'required',
            ]
        );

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
     * Display the specified resource.
     *
     * @param  \App\MasterObatKategori  $masterObatKategori
     * @return \Illuminate\Http\Response
     */
    public function show(MasterObatKategori $masterObatKategori)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\MasterObatKategori  $masterObatKategori
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (request()->ajax()) {
            $data = MasterObatKategori::findOrFail($id);
            return response()->json(['result' => $data]);
        }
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
        $validasi = array(
            'nama_kategori' => 'required',
        );
        $error = Validator::make($request->all(), $validasi);
        if ($error->fails()) {
            return response()->json(['errors' => $error->errors()->all()]);
        }
        $form_data = array(
            'nama_kategori' => $request->nama_kategori
        );
        MasterObatKategori::whereId($request->hidden_id)->update($form_data);
        return response()->json(['success' => 'Data berhasil diupdate!']);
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

        $resultCheck = DB::select(
            "SELECT * FROM master_obat 
            WHERE kategori_id=$request->id AND deleted_at IS NULL;"
        );

        if (count($resultCheck)==0) {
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
