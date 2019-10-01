<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\LogIgd;

use DB;
use Datatables;

class IgdService
{
    public function createLogIgd($pendaftaran_id, $igd_type, $user_id, $pasien_id, $keluhan) {
        DB::beginTransaction();
        try {
            $idIgd  = LogIgd::create(
                [
                    'log_pendaftaran_id'    =>  $pendaftaran_id,
                    'igd_type'              =>  $igd_type,
                    'datetime'              =>  date('Y-m-d H:i:s'),
                    'user_id'               =>  $user_id,
                    'pasien_id'             =>  $pasien_id,
                    'keluhan_utama'         =>  $keluhan,
                    'information'           =>  array(),
                    'status_igd'            =>  'Ready'
                ]
            )->id;

            DB::commit();
            return 'Tambah Data IGD Sukses';
        } catch (\Exception $e) {
            DB::rollback();
            return 'Tambah Data IGD Gagal Karena' . '$e->getMessage()';
        }
    }

    public function updateLogIgd(Request $request) {
        DB::beginTransaction();
        try {
            LogIgd::where('id', '=', $request->igd_id)
                ->update(
                    [
                        'information'       => json_encode(array_filter($request->all())),
                        'dokter_id'         => $request->id_dokter,
                        'keluhan_utama'     => $request->keluhan_utama
                    ]
                );
            DB::commit();
            $response = 'Update Data Pasien IGD Sukses';
        } catch (\Exception $e) {
            DB::rollback();
            $response = 'Update Data IGD Gagal Karena' . '$e->getMessage()';
        }
    }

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
                    return  '<button id="btn-edit" class="btn btn-xs btn-round btn-success" data-kode="' . $data->id . '">
                                <i class="la flaticon-search-2"></i>
                            </button>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
