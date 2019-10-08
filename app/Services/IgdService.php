<?php

namespace App\Services;

use App\Repositories\LogIgdRepository;
use App\Repositories\RiwayatPasienRepository;
use Illuminate\Http\Request;
use DB;
use Datatables;

class IgdService
{
    protected $riwayatPasienRepository;
    protected $logIgdRepository;

    public function __construct(RiwayatPasienRepository $riwayatPasienRepository, LogIgdRepository $logIgdRepository)
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->logIgdRepository = $logIgdRepository;
    }

    public function createLogIgd(int $pendaftaranId, String $igdType, int $userId, int $pasienId, ?string $keluhan)
    {
        $igd = $this->logIgdRepository->create(
            $pendaftaranId,
            $userId,
            $pasienId,
            [
                'keluhan_utama' => $keluhan,
                'igd_type' => $igdType,
                'form_type' => $this->igdFormType($igdType),
            ]
        );

        $this->riwayatPasienRepository->createRiwayatPasien(
            $pendaftaranId,
            $pasienId,
            '',
            'IGD',
            'log_igd',
            $igd->id,
            ''
        );
    }

    public function updateLogIgd(Request $request)
    {
        $information = array_filter($request->all());
        unset($information['_token']);
        unset($information['_method']);
        unset($information['igd_id']);
        unset($information['keluhan_utama']);
        DB::beginTransaction();
        try {
            $this->logIgdRepository->update(
                $request->igd_id,
                json_encode($information),
                $request->dokter_id,
                $request->keluhan_utama
            );
            DB::commit();

            return 'Update Data Pasien IGD Sukses';
        } catch (\Exception $e) {
            DB::rollback();

            return 'Update Data IGD Gagal Karena'.$e->getMessage();
        }
    }

    /**
     * Membuat data yang digunakan untuk datatable di tabel IGD.
     *
     * @param $logIgdList
     *
     * @return mixed
     */
    public function datatableLogIgd($logIgdList)
    {
        return Datatables::of($logIgdList)
            ->addColumn('nama_dokter', function ($data) {
                if ($data->dokter != null) {
                    return $data->dokter->nama;
                }
            })
            ->addColumn('action', function ($data) {
                return  '<button id="btn-edit" class="btn btn-xs btn-round btn-success" data-kode="'.$data->id.'">
                            <i class="la flaticon-search-2"></i>
                        </button>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    private function igdFormType(String $igdType)
    {
        switch ($igdType) {
            case 'Dental':
                return 'IGD-Dental-1';
            case 'General':
                return 'IGD-General-1';
        }
    }
}
