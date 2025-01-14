<?php

namespace App\Http\Controllers;

use App\Services\MasterAgamaService;
use Illuminate\Http\Request;
use DataTables;

class MasterAgamaController extends Controller
{
    public function index()
    {
        return view('pages.agama.index_agama');
    }

    public function store(Request $request, MasterAgamaService $masterAgamaService)
    {
        try {
            $this->validate(
                $request,
                [
                    'agama'            => 'required',
                ]
            );

            $store = $masterAgamaService->store($request);

            if ($store) {
                $response   = array(
                    'status'    => true,
                    'message'   => 'Tambah data sukses.'
                );
            } else {
                throw new \Exception('Gagal menyimpan data.');
            }

            return response()->json($response);
        } catch(\Exception $e){
            $response = [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
        return response()->json($response);
    }

    public function update(Request $request, MasterAgamaService $masterAgamaService)
    {
        try {
            $this->validate(
                $request,
                [
                    'agama'            => 'required',
                ]
            );

            $store = $masterAgamaService->update($request);

            if ($store) {
                $response   = array(
                    'status'    => true,
                    'message'   => 'Update data sukses.'
                );
            } else {
                throw new \Exception('Update data gagal.');
            }
        } catch(\Exception $e){
            $response = [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
        return response()->json($response);
    }

    public function delete(Request $request, MasterAgamaService $masterAgamaService)
    {
        try {
            $this->validate(
                $request,
                [
                    'id'            => 'required',
                ]
            );

            $delete = $masterAgamaService->delete($request);

            if ($delete) {
                $response   = array(
                    'status'    => true,
                    'message'   => 'Hapus data sukses.'
                );
            } else {
                throw new \Exception('Menghapus data gagal.');
            }
        } catch (\Exception $e) {
            $response = [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
        return response()->json($response);
    }

    public function data(Request $request, MasterAgamaService $masterAgamaService)
    {
        if ($request->ajax()) {
            $dataAgama = $masterAgamaService->getAll();
            return Datatables::of($dataAgama)
                ->addColumn(
                    'action',
                    function ($data) {
                        return '<div class="btn-group">
                                    <button id="btn-ubah" class="btn btn-xs btn-warning"
                                        data-id="'      . $data->id               . '"
                                        data-agama="'    . $data->agama    . '"
                                        ><i class="icon-note"></i></button>
                                    <button id="btn-hapus" class="btn btn-xs btn-danger"
                                        data-id="'    . $data->id               . '"
                                        data-agama="'    . $data->agama   . '"
                                        ><i class="icon-trash"></i></button>
                                </div>';
                    }
                )
                ->addIndexColumn()
                ->make(true);
        }
    }

}
