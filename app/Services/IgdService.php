<?php

namespace App\Services;

use App\LogIgd;

use DB;
use Datatables;

class IgdService
{
    /**
     * Mengambil data log IGD diantara 2 tanggal
     */
    public function getLogIgdInRange(String $startDate, String $endDate) {
        return LogIgd::where(
            DB::raw('LEFT(datetime,10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($startDate)
            )
        )
            ->where(
                DB::raw('LEFT(datetime,10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($endDate)
                )
            )
            ->with('pasien');
    }

    /**
     * Membuat data yang digunakan untuk datatable di tabel IGD
     */
    public function datatableLogIgd($data) {
        return Datatables::of($data)
            ->addColumn(
                'nama_dokter',
                function ($data) {
                    if ($data->dokter != null) {
                        return $data->dokter->nama;
                    }
                }
            )
            ->addColumn(
                'action',
                function ($data) {
                    return  '<button id="btn-edit" class="btn btn-xs btn-round btn-success" data-kode="' . $data->log_pendaftaran_id . '">
                                <i class="la flaticon-search-2"></i>
                            </button>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
