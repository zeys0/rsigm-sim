<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterObatSupplier;
use DataTables;
use DB;

class MasterObatSupplierController extends Controller
{
    public function index()
    {
        return view('pages.obat.data_supplier');
    }

    public function create(Request $request)
    {
        $this->validate(
            $request, 
            [
                'nama'      => 'required',
                'npwp'      => 'required|unique',
                'alamat'    => 'required',
                'telepon'   => 'required',
                'email'     => 'required|email|unique'
            ]
        );
        
        $resultCreate = MasterObatSupplier::create(
            [
                'nama_supplier'     => $request->nama,
                'npwp_supplier'     => $request->npwp,
                'alamat_supplier'   => $request->alamat,
                'telepon_supplier'  => $request->telepon,
                'email_supplier'    => $request->email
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
                'nama'      => 'required',
                'npwp'      => 'required',
                'alamat'    => 'required',
                'telepon'   => 'required',
                'email'     => 'required|email'
            ]
        );
        
        $resultUpdate = MasterObatSupplier::where('id', '=', $request->id)
            ->update(
                [
                    'nama_supplier'     => $request->nama,
                    'npwp_supplier'     => $request->npwp,
                    'alamat_supplier'   => $request->alamat,
                    'telepon_supplier'  => $request->telepon,
                    'email_supplier'    => $request->email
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

    public function delete(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'        => 'required'
            ]
        );
        
        $resultCheck = DB::select(
            "SELECT * FROM master_obat 
            WHERE supplier_id=$request->id AND deleted_at IS NULL;"
        );

        if (count($resultCheck)==0) {
            $resultDelete = MasterObatSupplier::where('id', '=', $request->id)->delete();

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
                'message'   => 'Data yang sudah terelasi dengan Master Obat tidak dapat dihapus.'
            );
        }
        return response()->json($response);
    }

    public function data(Request $request)
    {
        $dataMasterObatSupplier = MasterObatSupplier::get();
        return Datatables::of($dataMasterObatSupplier)
            ->addColumn(
                'action', 
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'      . $data->id               . '" 
                                    data-nama="'    . $data->nama_supplier    . '"
                                    data-npwp="'    . $data->npwp_supplier    . '"
                                    data-alamat="'  . $data->alamat_supplier  . '" 
                                    data-telepon="' . $data->telepon_supplier . '" 
                                    data-email="'   . $data->email_supplier   . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'    . $data->id               . '" 
                                    data-nama="'    . $data->nama_supplier    . '"
                                    data-npwp="'    . $data->npwp_supplier    . '"
                                    data-alamat="'  . $data->alamat_supplier  . '" 
                                    data-telepon="' . $data->telepon_supplier . '" 
                                    data-email="'   . $data->email_supplier   . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
