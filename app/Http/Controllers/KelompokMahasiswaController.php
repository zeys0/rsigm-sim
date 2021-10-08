<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\KelompokMahasiswa; 
use DataTables; 
use DB; 

class KelompokMahasiswaController extends Controller
{

    public function index()
    {
        return view('pages.mahasiswa.data_kelompok_mahasiswa');
    }

    public function create(Request $request)
    {
        $this->validate(
            $request,
            [
                'nama_kelompok_mahasiswa'   => 'required' 
            ]
        );

        $resultCreate = KelompokMahasiswa::create(
            [
                'nama_kelompok_mahasiswa' => $request->nama_kelompok_mahasiswa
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
                'id'                        => 'required',
                'nama_kelompok_mahasiswa'   => 'required',
            ]
        );
        
        $resultUpdate = KelompokMahasiswa::where('id', '=', $request->id)
            ->update(
                [
                    'nama_kelompok_mahasiswa'   => $request->nama_kelompok_mahasiswa,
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

    public function delete(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'        => 'required'
            ]
        );
        
        $resultCheck = DB::select(
            "SELECT * FROM users 
            WHERE kelompok_mahasiswa_id=$request->id AND deleted_at IS NULL;"
        );

        if (count($resultCheck)==0) {
            $resultDelete = KelompokMahasiswa::where('id', '=', $request->id)->delete();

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
        $dataPasienPekerjaan = KelompokMahasiswa::get();
        return Datatables::of($dataPasienPekerjaan)
            ->addColumn(
                'action', 
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'          . $data->id                     . '" 
                                    data-kelompok="'    . $data->nama_kelompok_mahasiswa. '"
                                    ><i class="icon-note"></i>
                                </button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'          . $data->id                     . '" 
                                    data-kelompok="'    . $data->nama_kelompok_mahasiswa. '"
                                    ><i class="icon-trash"></i>
                                </button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function dataDetail(Request $request)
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
