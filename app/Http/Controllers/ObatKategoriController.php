<?php

namespace App\Http\Controllers;

use App\MasterObatKategori;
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
        if ($request->ajax()) {
            $data = MasterObatKategori::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) {
                    $button = '<button type="button" name="edit" id="' . $data->id . '" class="edit btn btn-success btn-sm"><i class="fa fa-pencil-alt"></i></button>';
                    $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="delete" id="' . $data->id . '" class="delete btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('pages.obat_kategori.index');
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
        $validasi = array(
            'nama_kategori' => 'required',
        );

        $error = Validator::make($request->all(), $validasi);
        if ($error->fails()) {
            return response()->json(['errors' => $error->errors()->all()]);
        }

        $form_data = array(
            'nama_kategori' => $request->nama_kategori,
        );
        MasterObatKategori::create($form_data);
        return response()->json(['success' => 'Data berhasil ditambah!']);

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
    public function destroy($id)
    {
        MasterObatKategori::findOrFail($id)->delete();

        return response()->json([
            'success' => 'Data berhasil dihapus!'
        ]);

    }
}
