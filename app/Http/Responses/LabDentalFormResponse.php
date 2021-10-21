<?php

namespace App\Http\Responses;

use App\LogKlinikIntegrasi;
use App\LogLabDental;
use App\RiwayatPasien;
use Illuminate\Contracts\Support\Responsable;
use App\LogTindakan;
use App\MasterBahan;
use App\MasterForm;
use App\MasterTindakan;
use Illuminate\Support\Collection;

class LabDentalFormResponse implements Responsable
{
    private $klinikIntegrasi;
    private $labDental;
    private $riwayatPasien;
    private $information;
    public $radiologiImage;

    /**
     * Create new instances for dependencies.
     *
     * @param $labDental
     */
    public function __construct(LogLabDental $labDental, RiwayatPasien $riwayatPasien)
    {
        $this->labDental = $labDental;
        $this->information = json_decode($labDental->information);
        $this->riwayatPasien = $riwayatPasien;
        $this->klinikIntegrasi = LogKlinikIntegrasi::find(298);
    }

    /**
     * Create an HTTP response that represents the object.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function toResponse($request)
    {
        return view('pages.lab_dental.lab_dental_detail', $this->getData());
    }

    public function toView()
    {
        return \View::make('pages.lab_dental.form_lab_dental', $this->getData());
    }

    protected function getData()
    {
        $data = $this->getMergedData();
        $form = json_decode(MasterForm::find($this->labDental->form_type)->fields, true);
        $riwayatPasien = $this->riwayatPasien;
        $data['status'] = 'Ready';
        $finalisasi  = LogKlinikIntegrasi::with('dokter:id,name')->where('log_pendaftaran_id', '=', $data['log_pendaftaran_id'])->first();
        $dataTindakan   = LogTindakan::all()->take(3);
        $radiologiImage = [];
        $dataBahan = MasterBahan::all()
            ->map(
                function ($bahan) {
                    $bahan->jumlah_bahan = 2;
                    return $bahan;
                }
            );
        
        return compact('data', 'form', 'riwayatPasien', 'finalisasi', 'dataBahan', 'dataTindakan', 'radiologiImage');
    }

    protected function getMergedData()
    {
        $data = [];
        $data = array_merge($data, json_decode(json_encode($this->klinikIntegrasi->unit), true));
        $data = array_merge($data, json_decode(json_encode($this->klinikIntegrasi->pasien), true));
        $data = array_merge($data, json_decode(json_encode($this->klinikIntegrasi), true));
        $data = array_merge(
            $data,
            json_decode(
                json_encode(
                    [
                        'unit' => $this->klinikIntegrasi->unit->unit,
                    ]
                ),
                true
            )
        );
        $data = array_merge($data, json_decode(json_encode($this->information ?? []), true));

        return $data;
    }
}
