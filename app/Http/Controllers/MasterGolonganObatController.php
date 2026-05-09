<?php

namespace App\Http\Controllers;

use App\MasterGolonganObat;
use App\MasterObat;
use Illuminate\Http\Request;
use DataTables;
use Validator;

class MasterGolonganObatController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.obat.data_golongan');
    }

    public function data(Request $request)
    {
        $dataMasterGolonganObat = MasterGolonganObat::get();
        return Datatables::of($dataMasterGolonganObat)
            ->addColumn(
                'status_text',
                function ($data) {
                    return $data->status === 'aktif' ? 'Aktif' : 'Non Aktif';
                }
            )
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'           . $data->id            . '" 
                                    data-kode="'         . $data->kode_golongan . '"
                                    data-nama="'         . $data->nama_golongan . '"
                                    data-status="'       . $data->status        . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'           . $data->id            . '" 
                                    data-nama="'         . $data->nama_golongan . '"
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
            'kode_golongan' => 'required|unique:master_golongan_obat',
            'nama_golongan' => 'required',
            'status'        => 'required|in:aktif,nonaktif',
        );

        $validator = Validator::make($request->all(), $validasi);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Simpan data gagal. ' . implode(', ', $validator->errors()->all()),
            ]);
        }

        $resultCreate = MasterGolonganObat::create([
            'kode_golongan' => $request->kode_golongan,
            'nama_golongan' => $request->nama_golongan,
            'status'        => $request->status,
        ]);

        if ($resultCreate) {
            $response = array(
                'status'  => true,
                'message' => 'Simpan data sukses.'
            );
        } else {
            $response = array(
                'status'  => false,
                'message' => 'Simpan data gagal.'
            );
        }
        return response()->json($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'            => 'required',
                'kode_golongan' => 'required',
                'nama_golongan' => 'required',
                'status'        => 'required|in:aktif,nonaktif',
            ]
        );

        $checkKode = MasterGolonganObat::where('kode_golongan', '=', $request->kode_golongan)->count();
        $checkKodeID = MasterGolonganObat::where('kode_golongan', '=', $request->kode_golongan)
            ->where('id', '=', $request->id)->count();

        if ($checkKode == 0 || $checkKodeID == 1) {
            $resultUpdate = MasterGolonganObat::where('id', '=', $request->id)
                ->update([
                    'kode_golongan' => $request->kode_golongan,
                    'nama_golongan' => $request->nama_golongan,
                    'status'        => $request->status,
                ]);

            if ($resultUpdate) {
                $response = array(
                    'status'  => true,
                    'message' => 'Update data sukses.'
                );
            } else {
                $response = array(
                    'status'  => false,
                    'message' => 'Update data gagal.'
                );
            }
        } else {
            $response = array(
                'status'  => false,
                'message' => 'Update data gagal. Kode golongan telah ada!'
            );
        }

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $this->validate(
            $request,
            [
                'id' => 'required'
            ]
        );

        $resultCheck = MasterObat::where('golongan_id', $request->id)->count();

        if ($resultCheck == 0) {
            $resultDelete = MasterGolonganObat::findOrFail($request->id)->delete();
            if ($resultDelete) {
                $response = array(
                    'status'  => true,
                    'message' => 'Hapus data sukses.'
                );
            } else {
                $response = array(
                    'status'  => false,
                    'message' => 'Hapus data gagal.'
                );
            }
        } else {
            $response = array(
                'status'  => false,
                'message' => 'Data yang sudah terelasi dengan Master Obat tidak dapat dihapus.'
            );
        }
        return response()->json($response);
    }
}
