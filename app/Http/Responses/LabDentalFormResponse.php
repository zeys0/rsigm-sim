<?php

namespace App\Http\Responses;

use App\LogKlinikIntegrasi;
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
    private $riwayatPasien;
    private $information;
    public $radiologiImage;

    /**
     * Create new instances for dependencies.
     *
     * @param $klinikIntegrasi
     */
    public function __construct(LogKlinikIntegrasi $klinikIntegrasi, RiwayatPasien $riwayatPasien)
    {
        $this->klinikIntegrasi = $klinikIntegrasi;
        $this->information = json_decode($klinikIntegrasi->information);
        $this->riwayatPasien = $riwayatPasien;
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
        $jsonFile = file_get_contents(base_path("etc/forms/". $this->labDentalFormType('cekat') .".json"));
        $form = json_decode($jsonFile, true);
        $riwayatPasien = $this->riwayatPasien;
        $data['status'] = 'Ready';
        $finalisasi  = LogKlinikIntegrasi::with('dokter:id,name')->where('log_pendaftaran_id', '=', $data['log_pendaftaran_id'])->first();
        $dataTindakan   = $this->klinikIntegrasi->tindakan;
        $dataBahan = MasterBahan::all()
            ->map(
                function ($bahan) {
                    $bahan->jumlah_bahan = 2;
                    return $bahan;
                }
            );

        return compact('data', 'form', 'riwayatPasien', 'finalisasi', 'dataBahan', 'dataTindakan');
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
        $data = array_merge($data, json_decode(json_encode($this->information), true));

        return $data;
    }

    protected function labDentalFormType(String $formType)
    {
        switch ($formType) {
            case 'cekat':
                return 'lab-dental-gigi-tiruan-cekat';
            case 'sebagian':
                return 'lab-dental-gigi-tiruan-sebagian-lepasan';
            case 'ortho':
                return 'lab-dental-orthodontik-lepasan';
        }
    }
}
