<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DokterEksternalService;
use App\Http\Responses\SelectOptionResponse;
use DataTables;

class DokterEksternalController extends Controller
{
    public function index()
    {
        return view('pages.dokter_eksternal.data_dokter_eksternal');
    }

    public function store(Request $request, DokterEksternalService $dokterEksternalService)
    {
        $this->validate($request, [
            'nama'    => 'required',
            'alamat'  => 'required',
            'telepon' => 'required',
        ]);

        return response()->json($dokterEksternalService->store($request));
    }

    public function update(Request $request, $id, DokterEksternalService $dokterEksternalService)
    {
        $this->validate($request, [
            'nama'    => 'required',
            'alamat'  => 'required',
            'telepon' => 'required',
        ]);

        $request->merge(['id' => $id]);

        return response()->json($dokterEksternalService->update($request));
    }

    public function delete(Request $request, $id, DokterEksternalService $dokterEksternalService)
    {
        return response()->json($dokterEksternalService->delete((int) $id));
    }

    public function data(Request $request, DokterEksternalService $dokterEksternalService)
    {
        return Datatables::of($dokterEksternalService->query())->addColumn(
            'action',
            function ($data) {
                return '<div class="btn-group">
                            <button id="btn-ubah" class="btn btn-xs btn-warning"
                                data-id="'       . $data->id      . '"
                                data-nama="'     . $data->nama    . '"
                                data-alamat="'   . $data->alamat  . '"
                                data-telepon="'  . $data->telepon . '"
                                ><i class="icon-note"></i></button>
                            <button id="btn-hapus" class="btn btn-xs btn-danger"
                                data-id="' . $data->id . '"
                                ><i class="icon-trash"></i></button>
                        </div>';
            }
        )
        ->addIndexColumn()
        ->rawColumns(['action'])
        ->make(true);
    }

    public function getList(Request $request, DokterEksternalService $dokterEksternalService)
    {
        $data   = $dokterEksternalService->getList($request->q ?? '', (int) $request->page);
        $result = new SelectOptionResponse($data);

        return $result->toResponse($request);
    }
}
