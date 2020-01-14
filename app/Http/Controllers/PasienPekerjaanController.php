<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PasienPekerjaan; 
use DataTables; 
use DB; 

class PasienPekerjaanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.pekerjaan.data_pekerjaan');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     * 
     * @param $request 
     * 
     * @param\Illuminate\Http\Request$request test
     * 
     * @return\Illuminate\Http\Response
     * 
     * @return response json 
     */
    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'pekerjaan' =>  'required' 
            ]
        );

        $resultCreate = PasienPekerjaan::create(
            [
                'pekerjaan' => $request->pekerjaan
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
     * @param int $id get nilai data id
     * 
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * 
     * @param int $id menemukan select
     * 
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (request()->ajax()) {
             $data = PasienPekerjaan::findOrFail($id);
             return response()->json(['result' => $data]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request parameter request
     * @param int                      $id 
     * 
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate(
            $request,
            [
                'id'        => 'required',
                'pekerjaan'      => 'required',
            ]
        );
        
        $resultUpdate = PasienPekerjaan::where('id', '=', $request->id)
            ->update(
                [
                    'pekerjaan'     => $request->pekerjaan,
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
     * @param int $request get request from ajax
     * 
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
            "SELECT * FROM pasien 
            WHERE pekerjaan_id=$request->id AND deleted_at IS NULL;"
        );

        if (count($resultCheck)==0) {
            $resultDelete = PasienPekerjaan::where('id', '=', $request->id)->delete();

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
                'message'   => 'Data yang sudah terelasi dengan Master Pekerjaan tidak dapat dihapus.'
            );
        }
        return response()->json($response);
        
    }
    
    public function data(Request $request)
    {
        $dataPasienPekerjaan = PasienPekerjaan::get();
        return Datatables::of($dataPasienPekerjaan)
            ->addColumn(
                'action', 
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'      . $data->id               . '" 
                                    data-pekerjaan="'    . $data->pekerjaan    . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'    . $data->id               . '" 
                                    data-pekerjaan="'    . $data->pekerjaan    . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
