<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

use App\MasterObat;
use App\MasterObatSupplier;
use App\MasterObatKategori;
use App\MasterObatSatuan;

class MasterObatController extends Controller
{
    public function index()
    {
        $supplierList   = MasterObatSupplier::get();
        $satuanList     = MasterObatSatuan::get();
        $kategoriList     = MasterObatKategori::get();
        return view('pages.obat.data_obat', compact('supplierList', 'kategoriList', 'satuanList'));
    }

    public function create(Request $request)
    {
        $this->validate(
            $request, 
            [
                'kategori_id'   => 'required',
                'satuan_id'     => 'required',
                'supplier_id'   => 'required',
                'nama_obat'     => 'required',
                'harga_jual'    => 'required'
            ]
        );
        
        $resultCreate = MasterObat::create(
            [
                'kategori_id'   => $request->kategori_id,
                'satuan_id'     => $request->satuan_id,
                'supplier_id'   => $request->supplier_id,
                'nama_obat'     => $request->nama_obat,
                'harga_jual'    => $request->harga_jual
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
                'id'            => 'required',
                'kategori_id'   => 'required',
                'satuan_id'     => 'required',
                'supplier_id'   => 'required',
                'nama_obat'     => 'required',
                'harga_jual'    => 'required'
            ]
        );
        
        $resultUpdate = MasterObat::where('id', '=', $request->id)
            ->update(
                [
                    'kategori_id'   => $request->kategori_id,
                    'satuan_id'     => $request->satuan_id,
                    'supplier_id'   => $request->supplier_id,
                    'nama_obat'     => $request->nama_obat,
                    'harga_jual'    => $request->harga_jual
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

        $resultDelete = MasterObat::where('id', '=', $request->id)->delete();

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
        $dataMasterObat = MasterObat::with('master_obat_supplier:id,nama_supplier')
                            ->with('master_obat_satuan:id,nama_satuan')
                            ->with('master_obat_kategori:id,nama_kategori')
                            ->get();
        return Datatables::of($dataMasterObat)
            ->addColumn(
                'action', 
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'       . $data->id                        . '" 
                                    data-nama="'     . $data->nama_obat                 . '"
                                    data-harga="'    . $data->harga_jual                . '"
                                    data-satuan="'   . $data->master_obat_satuan->id    . '"
                                    data-kategori="' . $data->master_obat_kategori->id  . '"
                                    data-supplier="' . $data->master_obat_supplier->id  . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'      . $data->id               . '" 
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function listDataObat(Request $request)
    {
        $query = $request->q;
        $result = MasterObat::select(DB::raw("nama_obat as text, id"))
            ->where('nama_obat', 'like', "%$query%")
            ->orderby('nama_obat', 'asc')
            ->get()->toarray();
        
        return response()->json($result);
    }

    public function select2(Request $request)
    {
        $data = MasterObat::select('id', 'nama_obat as text', 'satuan_id', 'harga_jual')
            ->where(DB::raw('UPPER(nama_obat)'), 'like', '%' . strtoupper($request->q) . '%')
            ->with('master_obat_satuan')
            ->orderBy('nama_obat', 'asc')
            ->limit($request->page)
            ->get();
        return response()->json(
            array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $data
            )
        );
    }
}
