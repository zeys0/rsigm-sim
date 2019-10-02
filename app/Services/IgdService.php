<?php

namespace App\Services;

use App\Karyawan;
use App\Pasien;
use Illuminate\Http\Request;
use App\LogIgd;

use DB;
use Datatables;

class IgdService
{
    public function createLogIgd($pendaftaranId, $igdType, $userId, $pasienId, $keluhan)
    {
        DB::beginTransaction();
        try {
            $idIgd  = LogIgd::create(
                [
                    'log_pendaftaran_id'    =>  $pendaftaranId,
                    'igd_type'              =>  $igdType,
                    'form_type'             =>  $this->igdFormType($igdType),
                    'datetime'              =>  date('Y-m-d H:i:s'),
                    'user_id'               =>  $userId,
                    'pasien_id'             =>  $pasienId,
                    'keluhan_utama'         =>  $keluhan,
                    'information'           =>  json_encode(array()),
                    'status_igd'            =>  'Ready'
                ]
            )->id;
            DB::commit();
            $response = array(
                'status'    => true,
                'id'        => $idIgd,
                'message'   => 'Tambah Data IGD Sukses',
                'note'      => ''
            );
        } catch (\Exception $e) {
            DB::rollback();
            $response = array(
                'status'    => false,
                'id'        => 0,
                'message'   => 'Tambah Data IGD Gagal',
                'note'      => $e->getMessage()
            );
        }

        return $response;
    }

    public function updateLogIgd(Request $request)
    {
        $information = array_filter($request->all());
        unset($information['_token']);
        unset($information['_method']);
        unset($information['igd_id']);
        DB::beginTransaction();
        try {
            LogIgd::where('id', '=', $request->igd_id)
                ->update(
                    [
                        'information'       => json_encode($information),
                        'dokter_id'         => $request->id_dokter,
                        'keluhan_utama'     => $request->keluhan_utama
                    ]
                );
            DB::commit();
            return 'Update Data Pasien IGD Sukses';
        } catch (\Exception $e) {
            DB::rollback();
            return 'Update Data IGD Gagal Karena' . '$e->getMessage()';
        }
    }

    /**
     * Mengambil data log IGD diantara 2 tanggal
     *
     * @param  String $startDate
     * @param  String $endDate
     * @return mixed
     */
    public function getLogIgdInRange(String $startDate, String $endDate)
    {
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
     *
     * @param $logIgdList
     * @return mixed
     */
    public function datatableLogIgd($logIgdList)
    {
        return Datatables::of($logIgdList)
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

    private function igdFormType(String $igdType)
    {
        switch ($igdType) {
            case "Dental":
                return "IGD-Dental-1";
            case "General":
                return "IGD-General-1";
        }
    }

    // TODO: Kayaknya method-method di bawah ini kurang relevan untuk ditaruh di sini

    public function getPasienByName(Request $request) {
        return Pasien::select('id', 'nama', 'alamat', 'tanggal_lahir', 'telp', 'nomor_rm')
            ->where('deleted_at', '=', null)
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();
    }

    public function getDokterByName(Request $request) {
        return Karyawan::select('id', 'nomor_induk', 'tipe', 'nama')
            ->where('tipe', '=', 'Dokter')
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();
    }
}
