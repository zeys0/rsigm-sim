<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Datatables;
use Carbon\Carbon;
use DB;

use App\LogTindakan;

class LaporanKeuanganController extends Controller
{
    public function penerimaan() 
    {
        return view('pages.laporan_keuangan.laporan_keuangan_penerimaan');
    }

    public function penerimaanData(Request $request)
    {
        $dataPendapatan = LogTindakan::where(DB::raw('LEFT(created_at, 10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
            ->where(DB::raw('LEFT(created_at, 10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
            ->with('layanan')
            ->get();
        
        return Datatables::of($dataPendapatan)
            ->with('total_sum', $dataPendapatan->sum('tarif_pembualatan'))
            // ->addColumn('action', function ($data) {
            //     return '<div class="btn-group">
            //                 <button type="button" id="btn-lihat" class="btn btn-sm btn-secondary" 
            //                 data-id="'    .   $data->id_jual   . '" 
            //                 ><i class="fas fa-search-plus"></i></button>
            //             </div>';
            // })
            ->addColumn(
                'dokter', 
                function ($dataPendapatan) {
                    dd($dataPendapatan->tindakan_karyawan->karyawan);
                    return $dataPendapatan->tindakan_karyawan->karyawan->nama;
                }
            )
            ->addColumn(
                'tanggal', 
                function ($dataPendapatan) {
                    return date('Y-m-d', strtotime($dataPendapatan->created_at));
                }
            )
            ->addColumn(
                'tarif', 
                function ($dataPendapatan) {
                    return number_format($dataPendapatan->tarif_pembulatan);
                }
            )
            // ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }
}
