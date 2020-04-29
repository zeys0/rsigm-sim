<?php

namespace App\Http\Controllers;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('pages.mahasiswa.data_mahasiswa'); 
    }

    public function data(Request $request)
    {
        $dataMahasiswa = User::where('users_groups_id', '2')->get();
        return Datatables::of($dataMahasiswa)
            ->addColumn(
                'action', 
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'                  .$data->id                       . '" 
                                    data-nama-mahasiswa="'      .$data->name                     . '" 
                                    data-nomor-mahasiswa="'     .$data->username                        . '"
                                    data-email-mahasiswa="'     .$data->email                     . '"
                                    ><i class="icon-note"></i>
                                </button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id=            "'      .$data->id                           . '" 
                                    data-nama-mahasiswa="'      .$data->name                         . '" 
                                    data-nomor-mahasiswa="'     .$data->username                            . '"
                                    data-email-mahasiswa="'     .$data->email                         . '"
                                    ><i class="icon-trash"></i>
                                </button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function update(Request $request)
    {
        $check = array(
            [
                'nama_mahasiswa'      => 'required', 
                'nomor_mahasiswa'     => 'required|unique:users,username',
                'email_mahasiswa'      => 'required|unique:users,email',
            ]
        );

        $validator = Validator::make($request->all(), $check);

        if ($validator->fails()) {
            return response()
            ->json(
                [
                    'status' => false,
                    'message'   => 'Email atau NIM sudah terdaftar!'
                ]
            );
        }

        $resultUpdate = User::where('id', '=', $request->id)
        ->update(
            [
                'name'      => $request->nama_mahasiswa,
                'email'     => $request->email_mahasiswa,
                'username'  => $request->nomor_mahasiswa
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

    public function create(Request $request)
    {
        $check = array(
            [
                'nama_mahasiswa'      => 'required', 
                'nomor_mahasiswa'     => 'required|unique:users,username',
                'email_mahasiswa'      => 'required|unique:users,email',
            ]
        );

        $validator = Validator::make($request->all(), $check);

        if ($validator->fails()) {
            return response()
            ->json(
                [
                    'status' => false,
                    'message'   => 'Email atau NIM sudah terdaftar!'
                ]
            );
        }

        $resultUpdate = User::create(
            [
                'name'      => $request->nama_mahasiswa,
                'email'     => $request->email_mahasiswa,
                'username'  => $request->nomor_mahasiswa, 
                'users_groups_id' => '2',
                'password'  => bcrypt($request->nomor_mahasiswa),
            ]
        );

        if ($resultUpdate) {
            $response   = array(
                'status'    => true,
                'message'   => 'Tambah data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Tambah data gagal.'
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

        $resultDelete = user::where('id', $request->id)->delete();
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
        return response()->json($response);
    }
}
