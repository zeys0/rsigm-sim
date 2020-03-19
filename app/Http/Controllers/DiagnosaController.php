<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterDiagnosa;
use Datatables;
use Validator;

class DiagnosaController extends Controller
{

    public function index(Request $request)
    {
        return view('pages.diagnosa.data_diagnosa');
    }

    public function create(Request $request)
    {
        $validasi = array(
            'diagnosa'  => 'required|unique:master_diagnosa',
            'kode_diagnosa' => 'required|unique:master_diagnosa,kode_diagnosa,NULL,id,deleted_at,NULL',
        );

        $validator = Validator::make($request->all(), $validasi);

        if ($validator->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => 'Diagnosa atau Kode diagnosa Sudah digunakan.'
                    ]
                );
        }

        $resultCreate = MasterDiagnosa::create(
            [
                'kode_diagnosa'     => $request->kode_diagnosa,
                'log_type'          => 'odontogram',
                'diagnosa'          => $request->diagnosa,
                'master_unit_id'    => 0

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
                'kode_diagnosa' => 'required',
                'diagnosa'  => 'required',
            ]
        );

        $checkDiagnosa = MasterDiagnosa::where('diagnosa', '=', $request->diagnosa)->count();
        $checkId       = MasterDiagnosa::where('id', '=', $request->id)->where('diagnosa', '=', $request->diagnosa)->count();

        if ($checkId == 1) {
            $resultUpdate = MasterDiagnosa::where('id', '=', $request->id)
                ->update(
                    [
                        'kode_diagnosa' => $request->kode_diagnosa,
                        'diagnosa'  => $request->diagnosa,
                    ]
                );
        } else if ($checkDiagnosa == 0) {
            $resultUpdate = MasterDiagnosa::where('id', '=', $request->id)
                ->update(
                    [
                        'kode_diagnosa' => $request->kode_diagnosa,
                        'diagnosa'  => $request->diagnosa,
                    ]
                );
        } 


        if (!isset($resultUpdate)) {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal, Diagnosa sudah ada!'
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
                'id'    => 'required'
            ]
        );

        $resultDelete = MasterDiagnosa::where('id', '=', $request->id)->delete();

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
        $dataDiagnosa = MasterDiagnosa::get();
        return Datatables::of($dataDiagnosa)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'          . $data->id      . '"
                                    data-kode-diagnosa="'          . $data->kode_diagnosa      . '"
                                    data-diagnosa="'    . $data->diagnosa    . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-id="'          . $data->id      . '"
                                    data-kode-diagnosa="'          . $data->kode_diagnosa      . '"
                                    data-diagnosa="'    . $data->diagnosa    . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
