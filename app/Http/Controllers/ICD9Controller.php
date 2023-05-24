<?php

namespace App\Http\Controllers;

use App\MasterIcd9;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DataTables;

class ICD9Controller extends Controller
{
    public function index()
    {
        return view('pages.icd9.data_icd9');
    }

    private function _validateRequest(Request $request)
    {
        $validasi = [
            'kode_icd9'  => 'required|unique:master_icd9,kode_icd9,NULL,id,deleted_at,NULL',
            'nama_icd9' => 'required|unique:master_icd9,nama_icd9,NULL,id,deleted_at,NULL',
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
                'message' => 'Kode atau nama ICD9 sudah digunakan'
                ]
            );
        }

        $save = MasterIcd9::create(
            [
                'kode_icd9' => $request->kode_icd9,
                'nama_icd9' => $request->nama_icd9,
            ]
        );

        if ($save) {
            return response()->json(
                [
                    'status' => true,
                    'message' => 'Data ICD9 berhasil disimpan'
                ]
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Data ICD9 gagal disimpan'
                ]
            );
        }

    }

    public function update(Request $request)
    {
        $save = MasterIcd9::where('id', $request->id)->update(
            [
                'kode_icd9' => $request->kode_icd9,
                'nama_icd9' => $request->nama_icd9,
            ]
        );

        if ($save) {
            return response()->json(
                [
                    'status' => true,
                    'message' => 'Data ICD9 berhasil diperbaharui'
                ]
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Data ICD9 gagal diperbaharui'
                ]
            );
        }

    }

    public function delete(Request $request)
    {
        $delete = MasterIcd9::where('id', $request->id)->delete();

        if ($delete) {
            return response()->json(
                [
                    'status' => true,
                    'message' => 'Data ICD9 berhasil dihapus'
                ]
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Data ICD9 gagal dihapus'
                ]
            );
        }
    }

    public function data(Request $request)
    {
        $data = MasterIcd9::get();
        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'          . $data->id      . '"
                                    data-kode-icd9="'   . $data->kode_icd9      . '"
                                    data-nama-icd9="'   . $data->nama_icd9    . '"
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

    public function getIcd9Data(Request $request)
    {
        $data = [];
        $data = MasterIcd9::select('id', 'nama_icd9', 'kode_icd9')
            ->where('nama_icd9', 'like', "%$request->q%")
            ->orWhere('kode_icd9', 'like', "%$request->q%")
            ->offset(0)
            ->limit($request->page)
            ->orderBy('kode_icd9', 'asc')
            ->get()->toArray();
        foreach ($data as $item) {
            $data[] = [
                'id' => $item['id'] . '|' . $item['kode_icd9'] . '|' . $item['nama_icd9'],
                'text' => $item['kode_icd9'] . ' - ' . $item['nama_icd9'],
            ];
        }
        return response()->json($data);
    }
}
