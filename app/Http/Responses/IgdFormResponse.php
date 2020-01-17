<?php

namespace App\Http\Responses;

use App\RiwayatPasien;
use Illuminate\Contracts\Support\Responsable;
use App\LogIgd;
use App\MasterForm;

class IgdFormResponse implements Responsable
{
    private $igd;
    private $riwayatPasien;
    private $information;

    /**
     * Create new instances for dependencies.
     *
     * @param $igd
     */
    public function __construct(LogIgd $igd, RiwayatPasien $riwayatPasien)
    {
        $this->igd = $igd;
        $this->riwayatPasien = $riwayatPasien;
        $this->information = json_decode($igd->information);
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
        return view('pages.igd.igd_detail', $this->getData());
    }

    public function toView()
    {
        return \View::make('pages.igd.form_igd', $this->getData());
    }

    protected function getData()
    {
        $data           = $this->getMergedData();
        $form           = json_decode(MasterForm::find($this->igd->form_type)->fields, true);
        $riwayatPasien  = $this->riwayatPasien;
        $dataTindakan   = $this->igd->tindakan;
        if ($dataOdontogram = $this->igd->odontogram!=null) {
            $dataOdontogram = $this->igd->odontogram->odontogram_detail;
        } else {
            $dataOdontogram = [];
        }

        $datafinal  = LogIgd::with('dokter:id,nama')->where('log_pendaftaran_id', '=', $data['id'])->first();
        $finalisasi      = json_decode($datafinal);

        return compact('data', 'form', 'riwayatPasien', 'dataTindakan', 'dataOdontogram','finalisasi');
    }

    protected function getMergedData()
    {
        $data = [];
        $data = array_merge($data, json_decode(json_encode($this->igd->pasien), true));
        $data = array_merge($data, json_decode(json_encode($this->igd->tindakan), true));
        $data = array_merge($data, json_decode(json_encode($this->igd), true));
        $data = array_merge($data, json_decode(json_encode($this->information), true));
        return $data;
    }
}
