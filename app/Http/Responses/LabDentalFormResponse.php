<?php

namespace App\Http\Responses;

use App\RiwayatPasien;
use Illuminate\Contracts\Support\Responsable;
use App\LogRadiologi;
use App\LogTindakan;
use App\MasterForm;
use App\MasterTindakan;
use Illuminate\Support\Collection;

class LabDentalFormResponse implements Responsable
{
    private $radiologi;
    private $riwayatPasien;
    private $information;
    public $radiologiImage;

    /**
     * Create new instances for dependencies.
     *
     * @param $radiologi
     */
    public function __construct(LogRadiologi $radiologi, RiwayatPasien $riwayatPasien)
    {
        $this->radiologi = $radiologi;
        $this->information = json_decode($radiologi->information);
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
        $finalisasi  = LogRadiologi::with('dokter:id,name')->where('log_pendaftaran_id', '=', $data['log_pendaftaran_id'])->first();

        return compact('data', 'form', 'riwayatPasien', 'finalisasi');
    }

    protected function getMergedData()
    {
        // dd($this->radiologi->pasien);
        $data = [];
        $data = array_merge($data, json_decode(json_encode($this->radiologi->pasien), true));
        $data = array_merge($data, json_decode(json_encode($this->radiologi), true));
        $data = array_merge(
            $data,
            json_decode(
                json_encode(
                    [
                    'teknik_radiologi_nama' => $this->radiologi->teknik_radiologi->tindakan ?? 'Tidak ada data',
                    ]
                ),
                true
            )
        );
        
        $data = array_merge($data, json_decode(json_encode($this->information), true));

        return $data;
    }

    private function labDentalFormType(String $formType)
    {
        switch ($formType) {
            case 'cekat':
                return 'lab-dental-gigi-tiruan-cekat.json';
            case 'sebagian':
                return 'lab-dental-gigi-tiruan-sebagian-lepasan';
            case 'ortho':
                return 'lab-dental-orthodontik-lepasan';
        }
    }

    protected function getTindakanRadiologi($pendaftaran_id)
    {
        return LogTindakan::where('log_pendaftaran_id', $pendaftaran_id)->where('log_type', 'Radiologi')->get();
    }
}
