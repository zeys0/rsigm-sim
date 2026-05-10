<?php

namespace App\Http\Controllers;

use App\MasterSediaan;
use App\MasterObat;
use Illuminate\Http\Request;
use DataTables;
use Validator;

class MasterSediaanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.obat.data_sediaan');
    }

    public function data(Request $request)
    {
        $dataMasterSediaan = MasterSediaan::query();

        return Datatables::of($dataMasterSediaan)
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
                                    data-kode="'         . htmlspecialchars($data->kode_sediaan) . '"
                                    data-nama="'         . htmlspecialchars($data->nama_sediaan) . '"
                                    data-deskripsi="'   . htmlspecialchars($data->deskripsi) . '"
                                    data-status="'       . htmlspecialchars($data->status)        . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'           . $data->id            . '" 
                                    data-nama="'         . htmlspecialchars($data->nama_sediaan) . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action'])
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
            'kode_sediaan' => 'required|unique:master_sediaan',
            'nama_sediaan' => 'required',
            'deskripsi'    => 'nullable',
            'status'        => 'required|in:aktif,nonaktif',
        );

        $validator = Validator::make($request->all(), $validasi);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Simpan data gagal. ' . implode(', ', $validator->errors()->all()),
            ]);
        }

        $resultCreate = MasterSediaan::create([
            'kode_sediaan' => $request->kode_sediaan,
            'nama_sediaan' => $request->nama_sediaan,
            'deskripsi'    => $request->deskripsi,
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
                'kode_sediaan' => 'required',
                'nama_sediaan' => 'required',
                'deskripsi'    => 'nullable',
                'status'        => 'required|in:aktif,nonaktif',
            ]
        );

        $checkKode = MasterSediaan::where('kode_sediaan', '=', $request->kode_sediaan)->count();
        $checkKodeID = MasterSediaan::where('kode_sediaan', '=', $request->kode_sediaan)
            ->where('id', '=', $request->id)->count();

        if ($checkKode == 0 || $checkKodeID == 1) {
            $resultUpdate = MasterSediaan::where('id', '=', $request->id)
                ->update([
                    'kode_sediaan' => $request->kode_sediaan,
                    'nama_sediaan' => $request->nama_sediaan,
                    'deskripsi'    => $request->deskripsi,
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
                'message' => 'Update data gagal. Kode pabrikan telah ada!'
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

        $resultCheck = MasterObat::where('sediaan_id', $request->id)->count();

        if ($resultCheck == 0) {
            $resultDelete = MasterSediaan::findOrFail($request->id)->delete();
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
