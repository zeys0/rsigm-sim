<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Karyawan;
use Datatables;
use Validator;

class KaryawanController extends Controller
{

    public function index(Request $request)
    {
        return view('pages.karyawan.data_karyawan');
    }

    public function create(Request $request)
    {
        $validasi = array(
            'nomor_induk'       => 'required|unique:karyawan',
            'nama'              => 'required',
            'tipe'              => 'required',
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
                'nomor_induk'   => $request->nomor_induk,
                'nama'          => $request->nama,
                'tipe'          => $request->tipe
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
            ]
        );

        $checkNomor = Karyawan::where('nomor_induk', '=', $request->nomor_induk)->count();
        $checkId    = Karyawan::where('id', '=', $request->id)->where('nomor_induk', '=', $request->nomor_induk)->count();
        if ($checkNomor == 0) {
            $resultUpdate = Karyawan::where('id', '=', $request->id)
                ->update(
                    [
                        'nama'          => $request->nama,
                        'nomor_induk'   => $request->nomor_induk,
                        'tipe'          => $request->tipe
                    ]
                );
        } else if ($checkId == 1) {
            $resultUpdate = Karyawan::where('id', '=', $request->id)
                ->update(
                    [
                        'nama'          => $request->nama,
                        'tipe'          => $request->tipe
                    ]
                );
        }

        if (!isset($resultUpdate)) {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal, Nomor Induk telah digunakan!'
            );
        } else {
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
        $dataKaryawan = Karyawan::get();
        return Datatables::of($dataKaryawan)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'              . $data->id      . '"
                                    data-nomor_induk="'     . $data->nomor_induk    . '"
                                    data-nama="'            . $data->nama    . '"
                                    data-tipe="'            . $data->tipe    . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-id="'              . $data->id      . '"
                                    data-nomor_induk="'     . $data->nomor_induk    . '"
                                    data-nama="'            . $data->nama    . '"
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
        $dokter = Karyawan::select('id', 'nama')->where('tipe', '=', 'Dokter')->where('nama', 'like', '%' . $request->q . '%')->get()->toArray();
        $data[] = [
            'id' => 'semua',
            'text' => '-- Tampil semua -- '
        ];
        foreach ($dokter as $dataDokter) {
            $data[] = [
                'id' => $dataDokter['id'],
                'text' => $dataDokter['nama'],
            ];
        }
        return response()->json($data);
    }
}
