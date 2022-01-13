<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

use App\PasienJenis;

class PasienJenisController extends Controller
{
    public function index()
    {
        return view('pages.pasien.data_pasien_jenis');
    }

    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'nama_pasien_jenis' =>  'required'
            ]
        );

        $resultCreate = PasienJenis::create(
            [
                'nama_pasien_jenis'         => $request->nama_pasien_jenis,
                'keterangan_pasien_jenis'   => $request->keterangan_pasien_jenis,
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

    public function edit($id)
    {
        if (request()->ajax()) {
            $data = PasienJenis::findOrFail($id);
            return response()->json(['result' => $data]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate(
            $request,
            [
                'id'                => 'required',
                'nama_pasien_jenis' => 'required'
            ]
        );

        $resultUpdate = PasienJenis::where('id', '=', $request->id)
            ->update(
                [
                    'nama_pasien_jenis'         => $request->nama_pasien_jenis,
                    'keterangan_pasien_jenis'   => $request->keterangan_pasien_jenis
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

    public function destroy(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'    => 'required'
            ]
        );

        $resultCheck = DB::select(
            "SELECT * FROM pasien
            WHERE pasien_jenis_id=$request->id AND deleted_at IS NULL;"
        );

        if (count($resultCheck)==0) {
            $resultDelete = PasienJenis::where('id', '=', $request->id)->delete();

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
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Data yang sudah terelasi dengan Master Pasien tidak dapat dihapus.'
            );
        }
        return response()->json($response);

    }

    public function data(Request $request)
    {
        $dataPasienJenis = PasienJenis::get();
        return Datatables::of($dataPasienJenis)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'          . $data->id                     . '"
                                    data-nama="'        . $data->nama_pasien_jenis      . '"
                                    data-keterangan="'  . $data->keterangan_pasien_jenis. '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-id="'          . $data->id                     . '"
                                    data-nama="'        . $data->nama_pasien_jenis      . '"
                                    data-keterangan="'  . $data->keterangan_pasien_jenis. '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
