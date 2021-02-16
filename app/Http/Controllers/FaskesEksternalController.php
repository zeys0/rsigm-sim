<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterFaskesEksternal;
use App\Http\Responses\SelectOptionResponse;
use DataTables;
use DB;

class FaskesEksternalController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.faskes_eksternal.data_faskes_eksternal');
    }

    public function data(Request $request)
    {
        $dataFaskesEksternal = MasterFaskesEksternal::query();
        return Datatables::of($dataFaskesEksternal)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'       . $data->id           . '" 
                                    data-nama="'     . $data->nama   . '"
                                    data-alamat="' . $data->alamat  . '"
                                    data-telepon="' . $data->telepon   . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'      . $data->id               . '" 
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'nama' => 'required',
                'alamat' => 'required',
                'telepon' => 'required|numeric',
            ]
        );

        $resultCreate = MasterFaskesEksternal::create(
            [
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
            ]
        );

        if ($resultCreate) {
            $response = array(
                'status' => true,
                'message' => 'Simpan data sukses.'
            );
        } else {
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.'
            );
        }

        return response()->json($response);
    }

    public function update(Request $request)
    {
        $this->validate(
            $request,
            [
                'id' => 'required',
                'nama' => 'required',
                'alamat' => 'required',
                'telepon' => 'required|numeric',
            ]
        );

        $resultUpdate = MasterFaskesEksternal::find($request->id)->update(
            [
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
            ]
        );

        if ($resultUpdate) {
            $response = array(
                'status' => true,
                'message' => 'Update data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal.'
            );
        }

        return response()->json($response);
    }

    public function delete(Request $request, $id)
    {
        $resultDelete = MasterFaskesEksternal::find($id)->delete();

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

    public function getList(Request $request)
    {
        $data = MasterFaskesEksternal::select('id', 'nama', 'nama as text')
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        $result = new SelectOptionResponse($data);
        return $result->toResponse($request);
    }
}
