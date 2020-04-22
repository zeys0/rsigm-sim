<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Datatables;
use App\LogRujukanEksternal;
use DB;

class DatatablesController extends Controller
{
    public function dataRujukanEksternal(Request $request)
    {
        if ($request->tanggal_awal || $request->tanggal_akhir) {
            $logRujukanEksternal = LogRujukanEksternal::where(DB::raw('LEFT(`log_rujukan_eksternal`.`datetime`, 10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal)))->where(DB::raw('LEFT(`log_rujukan_eksternal`.`datetime`, 10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))->orderBy('datetime', 'asc')->with('pasien')->with('pendaftaran:id,nomor_pendaftaran')->get();
        } else {
            $logRujukanEksternal = LogRujukanEksternal::orderBy('datetime', 'asc')->with('pasien')->with('pendaftaran:id,nomor_pendaftaran')->get();
        }

        return DataTables::of($logRujukanEksternal)
            ->addColumn(
                'action',
                function ($logRujukanEksternal) {
                    $button = '<div class="btn-group">
                                <a href="' . url('rujukanEksternal/' . $logRujukanEksternal->id . '/edit') . '" class="btn btn-xs btn-success"><i class="fas fa-pencil-alt"></i></a>
                                <a href="' . url('rujukanEksternal/printPDFpengantar?id=' . $logRujukanEksternal->id) . '" class="btn btn-xs btn-warning" data-toggle="tooltip" data-placement="bottom" title="Cetak Pengantar Rujukan Eksternal" target="_blank"><i class="icon-printer"></i></a>
                                <a href="' . url('rujukanEksternal/printPdf?id=' . $logRujukanEksternal->id) . '" class="btn btn-xs btn-info" data-toggle="tooltip" data-placement="bottom" title="Cetak Hasil Rujukan Eksternal" target="_blank"><i class="icon-printer"></i></a>';
                    $button .= "</div>";
                    return $button;
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }
}
