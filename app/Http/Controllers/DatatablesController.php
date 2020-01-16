<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Datatables;
use App\LogRujukanEksternal;

class DatatablesController extends Controller
{
    public function dataRujukanEksternal(Request $request)
    {
        $logRujukanEksternal = LogRujukanEksternal::with('pasien');
        return DataTables::of($logRujukanEksternal)
            ->addColumn(
                'action',
                function ($logRujukanEksternal) {
                    $button = '<div class="btn-group">
                                <a href="' . route('rujukanEksternal.edit', $logRujukanEksternal->id) . '" class="btn btn-xs btn-success"><i class="fas fa-pencil-alt"></i></a>
                                <a href="' . url('rujukanEksternal/printPdf?id=' . $logRujukanEksternal->id) . '" class="btn btn-xs btn-info"><i class="icon-printer"></i></a>
                                <a href="' . url('rujukanEksternal/printPDFpengantar?id=' . $logRujukanEksternal->id) . '" class="btn btn-xs btn-w
                                arning"><i class="icon-printer"></i></a>';
                    $button .= "</div>";
                    return $button;
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }
}
