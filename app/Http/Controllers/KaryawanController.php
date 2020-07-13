<?php

namespace App\Http\Controllers;

use DB;
use Datatables;
use Validator;
use Illuminate\Http\Request;
use App\Http\Responses\SelectOptionResponse;

use App\Karyawan;
use App\MasterSpesialis;

class KaryawanController extends Controller
{

    public function index() 
    {
        $spesialis = MasterSpesialis::get();

        return view('pages.karyawan.data_karyawan', compact('spesialis'));
    }
 
    public function create(Request $request)
    {
        $validasi = array(
            'nomor_induk'       => 'required|unique:users,email',
            'nama'              => 'required',
            'tipe'              => 'required',
            'spesialis'         => 'required'
        );

        $validator = Validator::make($request->all(), $validasi);

        if ($validator->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => 'Simpan data gagal.'
                    ]
                );
        }

        $resultCreate = Karyawan::create(
            [
                'email'         => $request->nomor_induk,
                'username'      => $request->nomor_induk,
                'password'      => bcrypt($request->nomor_induk),
                'name'          => $request->nama,
                'tipe'          => $request->tipe,
                'spesialis_id'  => $request->spesialis ? $request->spesialis : null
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
                'id'                => 'required',
                'nomor_induk'       => 'required',
                'nama'              => 'required',
                'tipe'              => 'required', 
                'spesialis'         => 'required'
            ]
        );

        
        $checkAvailable = DB::select(
            "SELECT * 
            FROM users 
            WHERE username='$request->nomor_induk' AND id<>$request->id AND deleted_at=null;"
        );
        if (count($checkAvailable) == 0) {
            $resultUpdate = Karyawan::where('id', '=', $request->id)
                ->update(
                    [
                        'name'         => $request->nama,
                        'email'        => $request->nomor_induk,
                        'username'     => $request->nomor_induk,
                        'tipe'         => $request->tipe, 
                        'spesialis_id' => $request->spesialis ? $request->spesialis : null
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
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal, Nomor Induk telah digunakan!'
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

        $resultDelete = Karyawan::where('id', '=', $request->id)->delete();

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

    public function data(Request $request)
    {
        $dataKaryawan = Karyawan::where('users_groups_id', '<>', 2)->get();
        return Datatables::of($dataKaryawan)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'              . $data->id           . '"
                                    data-nomor_induk="'     . $data->username     . '"
                                    data-nama="'            . $data->name         . '"
                                    data-tipe="'            . $data->tipe         . '"
                                    data-spesialis="'       . $data->spesialis_id . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-id="'              . $data->id      . '"
                                    data-nomor_induk="'     . $data->username. '"
                                    data-nama="'            . $data->name    . '"
                                    data-tipe="'            . $data->tipe    . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function getDokter(Request $request)
    {
        $dokter = Karyawan::select('id', 'name')
            ->where('tipe', '=', 'Dokter')
            ->where('name', 'like', '%' . $request->q . '%')
            ->get()
            ->toArray();
        foreach ($dokter as $dataDokter) {
            $data[] = [
                'id' => $dataDokter['id'],
                'text' => $dataDokter['name'],
            ];
        }
        return response()->json($data);
    }

    public function getKaryawan(Request $request, int $offset = 0) 
    {
        $karyawanOption = Karyawan::select('id', 'tipe', 'name')
            ->where('tipe', '=', 'Karyawan')
            ->where(DB::raw('UPPER(name)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset($offset)
            ->limit($request->page)
            ->get();
        return new SelectOptionResponse($karyawanOption); 
    }
}
