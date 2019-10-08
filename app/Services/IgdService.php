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
        $igd = $this->logIgdRepository->createLogIgd(
            $pendaftaranId,
            $igdType,
            $this->igdFormType($igdType),
            $userId,
            $pasienId,
            $keluhan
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
        DB::beginTransaction();
        try {
            $this->logIgdRepository->updateLogIgd(
                $request->igd_id,
                json_encode($request->information),
                $request->dokter_id,
                $request->keluahan_utama
            );
            DB::commit();

            return 'Update Data Pasien IGD Sukses';
        } catch (\Exception $e) {
            DB::rollback();

            return 'Update Data IGD Gagal Karena'.'$e->getMessage()';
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
                return  '<button id="btn-edit" class="btn btn-xs btn-round btn-success" data-kode="'.$data->log_pendaftaran_id.'">
                            <i class="la flaticon-search-2"></i>
                        </button>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    public function getIgdForm($igdId)
    {
        $igd = $this->logIgdRepository->getLogIgd($igdId);
        $data = $this->getMergedIgdData($igd);
        $form = json_decode(MasterForm::find($this->igd->form_type)->fields, true);

        return View::make('pages.igd.form_igd', compact('data', 'form'));
    }

    private function getMergedIgdData($igd)
    {
        $data = [];
        $data = array_merge($data, json_decode(json_encode($igd->information), true));
        $data = array_merge($data, json_decode(json_encode($igd->pasien), true));
        $data = array_merge($data, json_decode(json_encode($igd), true));

        return $data;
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
