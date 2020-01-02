<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Karyawan;
use Validator;
use Datatables;

class KaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Karyawan::latest()->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) {
                    $button = '<button type="button" name="edit" id="' . $data->id . '" class="edit btn btn-success btn-sm"><i class="fa fa-pencil-alt"></i></button>';
                    $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="delete" id="' . $data->id . '" class="delete btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        };

        return view('pages.karyawan.index');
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
            'nomor_induk' => 'required|numeric',
            'nama' => 'required',
            'tipe' => 'required',
        );

        $error = Validator::make($request->all(), $validasi);
        if ($error->fails()) {
            return response()->json(['errors' => $error->errors()->all()]);
        }

        $karyawan_data = $request->all();
        Karyawan::create($karyawan_data);

        return response()->json(['success' => 'Data berhasil ditambah!']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (request()->ajax()) {
            $data = Karyawan::findOrFail($id);
            return response()->json(['result' => $data]);
        }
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
        $validasi = array(
            'nomor_induk' => 'required|numeric',
            'nama' => 'required',
            'tipe' => 'required',
        );

        $error = Validator::make($request->all(), $validasi);
        if ($error->fails()) {
            return response()->json(['errors' => $error->errors()->all()]);
        }

        $karyawan_data = array(
            'nomor_induk'    =>  $request->nomor_induk,
            'nama'    =>  $request->nama,
            'tipe'    =>  $request->tipe,
        );

        Karyawan::whereId($request->hidden_id)->update($karyawan_data);
        return response()->json(['success' => 'Data berhasil diupdate!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Karyawan::findOrFail($id)->delete();

        return response()->json([
            'success' => 'Data berhasil dihapus!'
        ]);
    }
}
