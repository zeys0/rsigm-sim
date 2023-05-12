<?php

namespace App\Http\Controllers;

use App\LogKontrol;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class LogKontrolController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;
        return view('pages.log_kontrol.data_log_kontrol', $data);
    }

    public function data(Request $request)
    {
        $tanggalAwal    = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggalAkhir   = date('Y-m-d', strtotime($request->tanggal_akhir));

        $data = LogKontrol::whereDate('tanggal_rencana_kontrol', '>=', $tanggalAwal)
            ->whereDate('tanggal_rencana_kontrol', '<=', $tanggalAkhir)
            ->with(['pasien', 'unit', 'dokter']);

        return DataTables::of($data)
            ->addColumn(
                'tanggal',
                function ($data) {
                    return Carbon::parse($data->tanggal_rencana_kontrol)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }
}
