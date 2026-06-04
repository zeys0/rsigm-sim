<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

use App\MasterObat;
use App\MasterObatSupplier;
use App\MasterObatKategori;
use App\MasterObatSatuan;
use App\MasterGolonganObat;   
use App\MasterRutePemberian;  
use App\MasterPabrikan;      
use App\MasterSediaan;
use App\LogStockMovement;

class MasterObatController extends Controller
{
    public function index()
    {
        $supplierList   = MasterObatSupplier::get();
        $satuanList     = MasterObatSatuan::get();
        $kategoriList   = MasterObatKategori::get();
        $golonganList   = MasterGolonganObat::where('status', 'aktif')->get();  
        $ruteList       = MasterRutePemberian::where('status', 'aktif')->get();  
        $pabrikanList   = MasterPabrikan::where('status', 'aktif')->get();       
        $sediaanList    = MasterSediaan::where('status', 'aktif')->get();       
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
                'pabrikan_id'   => 'required', 
                'golongan_id'   => 'required',  
                'rute_id'       => 'required',  
                'sediaan_id'    => 'required',  
                'kode_kfa'      => 'required',  
                'merek'         => 'required',  
                'dosis'         => 'required',  
                'nama_obat'     => 'required',
                'harga_jual'    => 'required'
            ]
        );
        
        $resultCreate = MasterObat::create(
            [
                'kategori_id'   => $request->kategori_id,
                'satuan_id'     => $request->satuan_id,
                'supplier_id'   => $request->supplier_id,
                'pabrikan_id'   => $request->pabrikan_id, 
                'sediaan_id'    => $request->sediaan_id,   
                'golongan_id'   => $request->golongan_id,  
                'rute_id'       => $request->rute_id,      
                'kode_kfa'      => $request->kode_kfa,    
                'merek'         => $request->merek,        
                'dosis'         => $request->dosis,       
                'nama_obat'     => $request->nama_obat,
                'harga_jual'    => $request->harga_jual,
                'penjamin'      => json_encode($request->penjamin ?? []),  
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
                'pabrikan_id'   => 'required',  
                'sediaan_id'    => 'required',  
                'golongan_id'   => 'required',  
                'rute_id'       => 'required',  
                'kode_kfa'      => 'required',  
                'merek'         => 'required',  
                'dosis'         => 'required',  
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
                    'pabrikan_id'   => $request->pabrikan_id,  
                    'sediaan_id'    => $request->sediaan_id,   
                    'golongan_id'   => $request->golongan_id,  
                    'rute_id'       => $request->rute_id,     
                    'kode_kfa'      => $request->kode_kfa,    
                    'merek'         => $request->merek,
                    'dosis'         => $request->dosis,       
                    'harga_jual'    => $request->harga_jual,
                    'penjamin'      => json_encode($request->penjamin ?? []),  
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
        $data = MasterObat::select('id', 'nama_obat as text', 'merek', 'satuan_id', 'sediaan_id', 'harga_jual')
            ->where(function($query) use ($request) {
                $query->where(DB::raw('UPPER(nama_obat)'), 'like', '%' . strtoupper($request->q) . '%')
                      ->orWhere(DB::raw('UPPER(merek)'), 'like', '%' . strtoupper($request->q) . '%');
            })
            ->whereIn('id', function($query) {
                $query->select('master_obat_id')
                    ->from('log_stock_movements')
                    ->whereRaw('DATE(expired_date) >= CURDATE()')
                    ->groupBy('master_obat_id')
                    ->havingRaw('SUM(kuantitas) > 0');
            })
            ->with(['master_obat_satuan', 'master_sediaan'])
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

    public function batchRacikan(Request $request)
    {
        $obatId = $request->obat_id;

        if (empty($obatId)) {
            return response()->json([
                'status' => false,
                'message' => 'obat_id required'
            ]);
        }

        $batches = DB::table('log_stock_movements')
            ->select(
                'nomor_batch',
                DB::raw('DATE(expired_date) as expired_date'),
                DB::raw('SUM(kuantitas) as sisa_stok')
            )
            ->where('master_obat_id', $obatId)
            ->whereRaw('DATE(expired_date) >= CURDATE()')
            ->groupBy('nomor_batch', DB::raw('DATE(expired_date)'))
            ->havingRaw('SUM(kuantitas) > 0')
            ->orderBy('expired_date', 'asc')
            ->limit(10)
            ->get();

        $items = $batches->map(function ($batch) {

            $expDate = date('d/m/Y', strtotime($batch->expired_date));
            return [
                'id'        => $batch->nomor_batch,
                'text'      => "{$batch->nomor_batch} (Exp: {$expDate}, Stok: {$batch->sisa_stok})",
                'batch_no'  => $batch->nomor_batch,
                'exp_date'  => $batch->expired_date, 
                'stok'      => $batch->sisa_stok,
            ];
        })->values();

        return response()->json([
            'status' => true,
            'items'  => $items,
            'total'  => count($items)
        ]);
    }

    public function select2Racikan(Request $request)
    {
        $data = MasterObat::select('id', 'nama_obat as text', 'merek', 'satuan_id', 'sediaan_id', 'harga_jual')
            ->where(function($query) use ($request) {
                $query->where(DB::raw('UPPER(nama_obat)'), 'like', '%' . strtoupper($request->q) . '%')
                      ->orWhere(DB::raw('UPPER(merek)'), 'like', '%' . strtoupper($request->q) . '%');
            })
            // agar obat yang stoknya terbagi per batch tetap bisa dipilih
            ->whereIn('id', function($query) {
                $query->select('master_obat_id')
                    ->from('log_stock_movements')
                    ->whereRaw('DATE(expired_date) >= CURDATE()')
                    ->havingRaw('SUM(kuantitas) > 0')
                    ->groupBy('master_obat_id');
            })
            ->with(['master_obat_satuan', 'master_sediaan'])
            ->orderBy('nama_obat', 'asc')
            ->limit($request->page ?? 20)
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