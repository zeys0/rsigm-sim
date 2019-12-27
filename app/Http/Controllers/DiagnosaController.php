<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\MasterDiagnosa;
use Datatables;
use Validator;

class DiagnosaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = MasterDiagnosa::latest()->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('edit_url', function ($data) {
                    return route('diagnosa.edit', $data->id);
                })
                ->addColumn('delete_url', function ($data) {
                    return route('diagnosa.destroy', $data->id);
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('pages.diagnosa.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles_array = Role::all()->pluck('name', 'id');
        $roles = [];
        foreach ($roles_array as $key => $value) {
            $roles[$key] = $value;
        }

        return view('pages.diagnosa.create')->with(compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validasi = $request->validate([
            'log_type' => 'required',
            'diagnosa' => 'required',
            'master_unit_id' => 'required',
        ]);

        $diagnosa_data = $request->all();

        //Buat Diagnosa
        $Diagnosa = MasterDiagnosa::create($diagnosa_data);

        return redirect()
            ->back()
            ->withSuccess('SELAMAT!! Anda berhasil menambah Diagnosa.');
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
        $diagnosa = MasterDiagnosa::find($id);

        return view('pages.diagnosa.edit', compact('diagnosa'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validasi = $request->validate([
            'log_type' => 'required',
            'diagnosa' => 'required',
            'master_unit_id' => 'required',
        ]);

        $diagnosa_data = $request->all();

        $diagnosa = MasterDiagnosa::findOrFail($id);
        $diagnosa->update($diagnosa_data);

        return redirect()
            ->back()
            ->withSuccess('SELAMAT!! Data berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        MasterDiagnosa::find($id)->delete();

        return redirect()->back();
    }
}
