<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MasterMahasiswa; 

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('pages.mahasiswa.data_mahasiswa');
    }

    public function data(Request $request)
    {
        $dataPasienPekerjaan = MasterMahasiswa::get();
        return Datatables::of($dataPasienPekerjaan)
            ->addColumn(
                'action', 
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'          . $data->id                     . '" 
                                    ><i class="icon-note"></i>
                                </button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id="'          . $data->id                     . '" 
                                    ><i class="icon-trash"></i>
                                </button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
