<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterRutePemberian;
use App\MasterObat;
use DataTables;
use Validator;


class MasterRutePemberianController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.obat.data_rute_pemberian'); 
    } 

    public function data(Request $request)
    {
        $dataMasterRutePemberian = MasterRutePemberian::get();
        return Datatables::of($dataMasterRutePemberian)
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
                                    data-kode="'         . htmlspecialchars($data->kode_rute, ENT_QUOTES) . '"
                                    data-nama="'         . htmlspecialchars($data->nama_rute, ENT_QUOTES) . '"
                                    data-status="'       . $data->status        . '"
                                    data-deskripsi="'    . htmlspecialchars($data->deskripsi, ENT_QUOTES) . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'           . $data->id            . '" 
                                    data-nama="'         . htmlspecialchars($data->nama_rute, ENT_QUOTES) . '"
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
            'kode_rute' => 'required|unique:master_rute_pemberian',
            'nama_rute' => 'required',
            'deskripsi' => 'nullable',
            'status'    => 'required|in:aktif,nonaktif',
        );

        $validator = Validator::make($request->all(), $validasi);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Simpan data gagal. ' . implode(', ', $validator->errors()->all()),
            ]);
        }

        $resultCreate = MasterRutePemberian::create([
            'kode_rute' => $request->kode_rute,
            'nama_rute' => $request->nama_rute,
            'deskripsi' => $request->deskripsi,
            'status'    => $request->status,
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
                'kode_rute' => 'required',
                'nama_rute' => 'required',
                'deskripsi' => 'nullable',
                'status'        => 'required|in:aktif,nonaktif',
            ]
        );

        $checkKode = MasterRutePemberian::where('kode_rute', '=', $request->kode_rute)->count();
        $checkKodeID = MasterRutePemberian::where('kode_rute', '=', $request->kode_rute)
            ->where('id', '=', $request->id)->count();

        if ($checkKode == 0 || $checkKodeID == 1) {
            $resultUpdate = MasterRutePemberian::where('id', '=', $request->id)
                ->update([
                    'kode_rute' => $request->kode_rute,
                    'nama_rute' => $request->nama_rute,
                    'deskripsi' => $request->deskripsi,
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

        $resultCheck = MasterObat::where('rute_id', $request->id)->count();

        if ($resultCheck == 0) {
            $resultDelete = MasterRutePemberian::findOrFail($request->id)->delete();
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
    
