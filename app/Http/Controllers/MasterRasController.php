<?php

namespace App\Http\Controllers;

use App\Services\MasterRasService;
use Illuminate\Http\Request;
use DataTables;

class MasterRasController extends Controller
{
    public function index()
    {
        return view('pages.ras.index_ras');
    }

    public function store(Request $request, MasterRasService $masterRasService)
    {
        $store = $masterRasService->store($request);

        if ($store) {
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

    public function update(Request $request, MasterRasService $masterRasService)
    {
        $store = $masterRasService->update($request);

        if ($store) {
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

    public function delete(Request $request, MasterRasService $masterRasService)
    {
        $store = $masterRasService->delete($request);

        if ($store) {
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

    public function data(Request $request, MasterRasService $masterRasService)
    {
        if ($request->ajax()) {
            $dataRas = $masterRasService->getAll();
            return Datatables::of($dataRas)
                ->addColumn(
                    'action', 
                    function ($data) {
                        return '<div class="btn-group">
                                    <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                        data-id="'      . $data->id               . '" 
                                        data-ras="'    . $data->ras    . '"
                                        ><i class="icon-note"></i></button>
                                    <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                        data-id="'    . $data->id               . '" 
                                        data-ras="'    . $data->ras   . '"
                                        ><i class="icon-trash"></i></button>
                                </div>';
                    }
                )
                ->addIndexColumn()
                ->make(true);
        }
    }

}
