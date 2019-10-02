<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\RiwayatPasien;
use Datatables;

// use Validator;

class RiwayatPasienController extends Controller
{
    public function dataRiwayatPasien(Request $request)
    {
        $data = RiwayatPasien::with('pasien')
            ->where('pasien_id', '=', $request->id);

        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a class="btn m-btn m-btn--hover-brand m-btn--icon'.
                        'm-btn--icon-only m-btn--pill btn-sm" data-kode="'.$data->id.'">
                                <i class="fa fa-pencil-alt"></i>
                            </a>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
