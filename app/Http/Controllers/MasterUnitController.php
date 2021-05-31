<?php

namespace App\Http\Controllers; 
use App\MasterUnit; 
use App\MasterJenisTarif;
use DataTables;
use DB;
use Illuminate\Http\Request;

class MasterUnitController extends Controller
{
    public function index()
    {
        $tarifJenis = MasterJenisTarif::get();
        $masterUnit = MasterUnit::get();
        return view('pages.master_unit.data_master_unit', compact('tarifJenis', 'masterUnit'));
    }

    public function getUnit(Request $request)
    {
        $data = [];
        $MasterUnit = MasterUnit::with('master_departemen.master_instalasi')
            ->with('masterJenisTarif') 
            ->get()->toArray();
        foreach ($MasterUnit as $dataMasterUnit) {
            $data[] = [
                'id' => $dataMasterUnit['id'],
                'text' => $dataMasterUnit['unit'],
            ];
        }
        return response()->json($data);
    }

    public function data(Request $request)
    {
        $dataMasterUnit = MasterUnit::with('master_departemen.master_instalasi')
            ->with('masterJenisTarif') 
            ->get();
        return Datatables::of($dataMasterUnit)
            ->addColumn(
                'action', 
                function ($data) { 
                    return '<div class="btn-group">
                            <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                data-id="'                 . $data->id                        . '" 
                                data-jenistarifid="'       . $data->tarif_jenis_id            . '" 
                                data-unit="'               . $data->unit                      . '" 
                                data-deskripsi="'               . $data->deskripsi                 . '" 
                                ><i class="icon-note"></i></button>
                        </div>';
                }
            )
        ->addIndexColumn()
        ->make(true);

    }

    public function update(Request $request) 
    {
        $this->validate(
            $request,
            [
                'id'               => 'required',
                'unit'             => 'required',
                'deskripsi'        => 'required',
                'jenis_tarif_id'   => 'required',
            ]
        );
        
        $resultUpdate = MasterUnit::where('id', '=', $request->id)
            ->update(
                [
                    'unit'               => $request->unit,
                    'deskripsi'          => $request->deskripsi,
                    'tarif_jenis_id'     => $request->jenis_tarif_id,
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
}
