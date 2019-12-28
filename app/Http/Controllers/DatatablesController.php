<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Datatables;
use App\LogRujukanEksternal;

class DatatablesController extends Controller
{
    public function dataRujukanEksternal(Request $request) 
    {
        $pasien = LogRujukanEksternal::with('pasien');
        return DataTables::of($pasien)
            ->addColumn( 
                'action', 
                function ($pasien) {
                    $button = '<a href="' . route('pasien.edit', $pasien->pasien->id) . '" class="btn btn-success btn-round btn-xs"><i class="fas fa-pencil-alt"></i></a>';
                    return $button;
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }
}
