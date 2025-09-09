<?php

namespace App\Http\Responses;

use App\RiwayatPasien;
use Illuminate\Contracts\Support\Responsable;
use App\LogOralScreening;
use App\MasterForm;

class OralScreeningFormResponse implements Responsable
{
    private $oralScreening;
    private $riwayatPasien;
    private $information;

    /**
     * Create new instances for dependencies.
     *
     * @param $oralScreening
     */
    public function __construct(LogOralScreening $oralScreening, RiwayatPasien $riwayatPasien)
    {
        $this->riwayatPasien = $riwayatPasien;
        $this->oralScreening = $oralScreening;
        $this->information = json_decode($oralScreening->information);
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
        return view('pages.oral_screening.oral_screening_detail', $this->getData());
    }

    public function toView()
    {
        return \View::make('pages.oral_screening.form_oral_screening', $this->getData());
    }

    protected function getData()
    {
        $data = $this->getMergedData();
        // $form = json_decode(MasterForm::find($this->oralScreeningFormType($this->oralScreening->tipe_pasien))->fields, true);
        $string = file_get_contents(base_path("etc/forms/" . $this->oralScreeningFormType($this->oralScreening->tipe_pasien) . ".json"));
        $form = json_decode( $string, true);
        $riwayatPasien = $this->riwayatPasien;
        $dataTindakan  = $this->oralScreening->tindakan;
        if ($dataOdontogram = $this->oralScreening->odontogram!=null) {
            $dataOdontogram = $this->oralScreening->odontogram->odontogram_detail;
        } else {
            $dataOdontogram = [];
        }

        if ($dataMukosa     = $this->oralScreening->mukosa!=null) {
            $dataMukosa     = $this->oralScreening->mukosa->odontogram_detail;
        } else {
            $dataMukosa     = [];
        }

        $finalisasi  = LogOralScreening::with('dokter:id,name')->where('log_pendaftaran_id', '=', $data['log_pendaftaran_id'])->first();

        return compact('data', 'form', 'riwayatPasien', 'dataOdontogram', 'dataMukosa','finalisasi', 'dataTindakan');
    }

    private function oralScreeningFormType(String $pasienType)
    {
        switch ($pasienType) {
            case 'Dewasa':
                return 'Oral-Screening-Dewasa-4';
                // return 'surat-pengantar-rawat-inap';
            case 'Pediatric':
                return 'Oral-Screening-Pediatric-4';
            case 'Geriatri':
                return 'Oral-Screening-Geriatri-4';
        }
    }

    protected function getMergedData()
    {
        $data = [];
        $data = array_merge($data, json_decode(json_encode($this->oralScreening->pasien), true));
        $data = array_merge($data, json_decode(json_encode($this->oralScreening), true));
        $data = array_merge($data, json_decode(json_encode($this->information), true));

        return $data;
    }
}
