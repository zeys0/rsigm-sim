<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PasienPendidikan; 
use DataTables;
use DB; 

class PasienPendidikanController extends Controller
{
    
    public function index(Request $request)
    {
        return view('pages.pendidikan.data_pendidikan');
    }

    public function store(Request $request)
    {
            $this->validate(
                $request,
                [
                    'pendidikan' =>  'required' 
                ]
            );

            $resultCreate = PasienPendidikan::create(
                [
                    'pendidikan' => $request->pendidikan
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

    public function update(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'        => 'required',
                'pendidikan'      => 'required',
            ]
        );
        
        $resultUpdate = PasienPendidikan::where('id', '=', $request->id)
            ->update(
                [
                    'pendidikan'     => $request->pendidikan,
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
            WHERE pendidikan_id=$request->id AND deleted_at IS NULL;"
        );

        if (count($resultCheck)==0) {
            $resultDelete = PasienPendidikan::where('id', '=', $request->id)->delete();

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
                'message'   => 'Data yang sudah terelasi dengan Master Pendidikan tidak dapat dihapus.'
            );
        }
        return response()->json($response);
    }

    public function data(Request $request)
    {
        $dataPasienPendidikan = PasienPendidikan::get();
        return Datatables::of($dataPasienPendidikan)
            ->addColumn(
                'action', 
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'      . $data->id               . '" 
                                    data-pendidikan="'    . $data->pendidikan    . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'    . $data->id               . '" 
                                    data-pendidikan="'    . $data->pendidikan   . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
