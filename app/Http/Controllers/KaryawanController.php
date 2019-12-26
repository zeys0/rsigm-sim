<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Karyawan;
use Image;
use DB;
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
                ->addColumn('edit_url', function ($data) {
                    return route('karyawan.edit', $data->id);
                })
                ->addColumn('delete_url', function ($data) {
                    return route('karyawan.destroy', $data->id);
                })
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
        $roles_array = Role::all()->pluck('name', 'id');
        $roles = [];
        foreach ($roles_array as $key => $value) {
            $roles[$key] = $value;
        }
        $tipe_karyawan = ['Karyawan', 'Dokter'];

        return view('pages.karyawan.create')->with(compact('roles', 'tipe_karyawan'));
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
            'nomor_induk' => 'required|numeric',
            'nama' => 'required',
            'tipe' => 'required',
        ]);

        $karyawan_data = $request->all();

        //Buat Karyawan
        $karyawan = Karyawan::create($karyawan_data);

        return redirect()
            ->back()
            ->withSuccess('SELAMAT!! Anda berhasil menambah karyawan.');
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
        $karyawan = Karyawan::find($id);
        $tipe_karyawan = ['Karyawan', 'Dokter'];

        return view('pages.karyawan.edit', compact('karyawan', 'tipe_karyawan'));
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
            'nomor_induk' => 'required|numeric',
            'nama' => 'required',
            'tipe' => 'required',
        ]);

        $karyawan_data = $request->all();

        $karyawan = Karyawan::findOrFail($id);
        $karyawan->update($karyawan_data);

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
        Karyawan::destroy($id);

        return redirect()->back();
    }
}
