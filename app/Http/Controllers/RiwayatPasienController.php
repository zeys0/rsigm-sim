<?php

namespace App\Http\Controllers;

use App\LogSpesialis;
use Illuminate\Http\Request;
use App\RiwayatPasien;
use Carbon\Carbon;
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

    public function getRiwayatPelayanan(Request $request)
    {
        $data = LogSpesialis::where("pasien_id", $request->pasien_id)->with(['unit', 'tindakan'])->latest()->get();
        return Datatables::of($data)
            ->addColumn(
                'assesment',
                function ($data) {
                    $info = json_decode($data->information);
                    return (isset($info->assesment)) ? implode("<br>", explode("\r\n", $info->assesment)) : 'Belum ada data';
                }
            )
            ->addColumn(
                'planning',
                function ($data) {
                    $tindakan = '';
                    foreach ($data->tindakan as $detail_tindakan) {
                        $tindakan .= "- $detail_tindakan->nama_tindakan<br/>";
                    }
                    return $tindakan;
                }
            )
            ->addColumn(
                'unit',
                function ($data) {
                    return $data->unit->unit;
                }
            )
            ->addColumn(
                'action',
                function ($data) {
                    return "<a href='". url('pendaftaran/', $data->log_pendaftaran_id) ."' class='btn btn-info btn-xs'><i class='fas fa-search'></i></a>";
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'assesment', 'planning'])
            ->make(true);
    }
}
