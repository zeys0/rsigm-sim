<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

use App\MasterObat;
use App\MasterObatSupplier;
use App\MasterObatKategori;
use App\MasterObatSatuan;
use App\MasterGolonganObat;   // [TAMBAH]
use App\MasterRutePemberian;  // [TAMBAH]
use App\MasterPabrikan;       // [TAMBAH]
use App\MasterSediaan;        // [TAMBAH]

class MasterObatController extends Controller
{
    public function index()
    {
        $supplierList   = MasterObatSupplier::get();
        $satuanList     = MasterObatSatuan::get();
        $kategoriList   = MasterObatKategori::get();
        $golonganList   = MasterGolonganObat::where('status', 'aktif')->get();  // [TAMBAH]
        $ruteList       = MasterRutePemberian::where('status', 'aktif')->get();  // [TAMBAH]
        $pabrikanList   = MasterPabrikan::where('status', 'aktif')->get();       // [TAMBAH]
        $sediaanList    = MasterSediaan::where('status', 'aktif')->get();        // [TAMBAH]
        return view('pages.obat.data_obat', compact('supplierList', 'kategoriList', 'satuanList', 'golonganList', 'ruteList', 'pabrikanList', 'sediaanList'));
    }

    public function create(Request $request)
    {
        $this->validate(
            $request, 
            [
                'kategori_id'   => 'required',
                'satuan_id'     => 'required',
                'supplier_id'   => 'required',
                'pabrikan_id'   => 'required',  // [TAMBAH]
                'golongan_id'   => 'required',  // [TAMBAH]
                'rute_id'       => 'required',  // [TAMBAH]
                'sediaan_id'    => 'required',  // [TAMBAH]
                'kode_kfa'      => 'required',  // [TAMBAH]
                'merek'         => 'required',  // [TAMBAH]
                'dosis'         => 'required',  // [TAMBAH]
                'nama_obat'     => 'required',
                'harga_jual'    => 'required'
            ]
        );
        
        $resultCreate = MasterObat::create(
            [
                'kategori_id'   => $request->kategori_id,
                'satuan_id'     => $request->satuan_id,
                'supplier_id'   => $request->supplier_id,
                'pabrikan_id'   => $request->pabrikan_id,  // [TAMBAH]
                'sediaan_id'    => $request->sediaan_id,   // [TAMBAH]
                'golongan_id'   => $request->golongan_id,  // [TAMBAH]
                'rute_id'       => $request->rute_id,      // [TAMBAH]
                'kode_kfa'      => $request->kode_kfa,     // [TAMBAH]
                'merek'         => $request->merek,        // [TAMBAH]
                'dosis'         => $request->dosis,        // [TAMBAH]
                'nama_obat'     => $request->nama_obat,
                'harga_jual'    => $request->harga_jual,
                'penjamin'      => json_encode($request->penjamin ?? []),  // [TAMBAH]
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
                'pabrikan_id'   => 'required',  // [TAMBAH]
                'sediaan_id'    => 'required',  // [TAMBAH]
                'golongan_id'   => 'required',  // [TAMBAH]
                'rute_id'       => 'required',  // [TAMBAH]
                'kode_kfa'      => 'required',  // [TAMBAH]
                'merek'         => 'required',  // [TAMBAH]
                'dosis'         => 'required',  // [TAMBAH]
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
                    'pabrikan_id'   => $request->pabrikan_id,  // [TAMBAH]
                    'sediaan_id'    => $request->sediaan_id,   // [TAMBAH]
                    'golongan_id'   => $request->golongan_id,  // [TAMBAH]
                    'rute_id'       => $request->rute_id,      // [TAMBAH]
                    'kode_kfa'      => $request->kode_kfa,     // [TAMBAH]
                    'merek'         => $request->merek,        // [TAMBAH]
                    'dosis'         => $request->dosis,        // [TAMBAH]
                    'nama_obat'     => $request->nama_obat,
                    'harga_jual'    => $request->harga_jual,
                    'penjamin'      => json_encode($request->penjamin ?? []),  // [TAMBAH]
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
                                    data-id="'        . $data->id                       . '" 
                                    data-nama="'      . $data->nama_obat                . '"
                                    data-harga="'     . $data->harga_jual               . '"
                                    data-satuan="'    . $data->master_obat_satuan->id   . '"
                                    data-kategori="'  . $data->master_obat_kategori->id . '"
                                    data-supplier="'  . $data->master_obat_supplier->id . '"
                                    data-pabrikan="'  . $data->pabrikan_id              . '"
                                    data-sediaan="'   . $data->sediaan_id               . '"
                                    data-golongan="'  . $data->golongan_id              . '"
                                    data-rute="'      . $data->rute_id                  . '"
                                    data-kode-kfa="'  . $data->kode_kfa                 . '"
                                    data-merek="'     . $data->merek                    . '"
                                    data-dosis="'     . $data->dosis                    . '"
                                    data-penjamin=\'' . json_encode($data->penjamin ?? []) . '\'
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'        . $data->id                       . '" 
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