<?php

namespace App\Http\Controllers;

use App\MasterIcd10;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DataTables;

class ICD10Controller extends Controller
{
    public function index()
    {
        return view('pages.icd10.data_icd10');
    }

    private function _validateRequest(Request $request)
    {
        $validasi = [
            'kode_icd10'  => 'required|unique:master_icd10,kode_icd10,NULL,id,deleted_at,NULL',
            'nama_icd10' => 'required|unique:master_icd10,nama_icd10,NULL,id,deleted_at,NULL',
        ];

        $validator = Validator::make($request->all(), $validasi);

        return $validator->fails();
    }

    public function create(Request $request)
    {
        if ($this->_validateRequest($request)) {
            return response()->json(
                [
                'status' => false,
                'message' => 'Kode atau nama ICD10 sudah digunakan'
                ]
            );
        }

        $save = MasterIcd10::create(
            [
                'kode_icd10' => $request->kode_icd10,
                'nama_icd10' => $request->nama_icd10,
            ]
        );

        if ($save) {
            return response()->json(
                [
                    'status' => true,
                    'message' => 'Data ICD10 berhasil disimpan'
                ]
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Data ICD10 gagal disimpan'
                ]
            );
        }

    }

    public function update(Request $request)
    {
        $save = MasterIcd10::where('id', $request->id)->update(
            [
                'kode_icd10' => $request->kode_icd10,
                'nama_icd10' => $request->nama_icd10,
            ]
        );

        if ($save) {
            return response()->json(
                [
                    'status' => true,
                    'message' => 'Data ICD10 berhasil diperbaharui'
                ]
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Data ICD10 gagal diperbaharui'
                ]
            );
        }

    }

    public function delete(Request $request)
    {
        $delete = MasterIcd10::where('id', $request->id)->delete();

        if ($delete) {
            return response()->json(
                [
                    'status' => true,
                    'message' => 'Data ICD10 berhasil dihapus'
                ]
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Data ICD10 gagal dihapus'
                ]
            );
        }
    }

    public function data(Request $request)
    {
        $data = MasterIcd10::get();
        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'          . $data->id      . '"
                                    data-kode-icd10="'   . $data->kode_icd10      . '"
                                    data-nama-icd10="'   . $data->nama_icd10    . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-id="'          . $data->id      . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function getIcd10Data(Request $request)
    {
        $data = [];
        $data = MasterIcd10::select('id', 'nama_icd10', 'kode_icd10')
            ->where('nama_icd10', 'like', "%$request->q%")
            ->orWhere('kode_icd10', 'like', "%$request->q%")
            ->offset(0)
            ->limit($request->page)
            ->orderBy('kode_icd10', 'asc')
            ->get()->toArray();
        foreach ($data as $item) {
            $data[] = [
                'id' => $item['id'] . '|' . $item['kode_icd10'] . '|' . $item['nama_icd10'],
                'text' => $item['kode_icd10'] . ' - ' . $item['nama_icd10'],
            ];
        }
        return response()->json($data);
    }
}
