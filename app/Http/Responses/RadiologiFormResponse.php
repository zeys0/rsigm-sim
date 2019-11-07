<?php

namespace App\Http\Responses;

use App\RiwayatPasien;
use Illuminate\Contracts\Support\Responsable;
use App\LogRadiologi;
use App\MasterForm;
use App\RadiologiImage;

class RadiologiFormResponse implements Responsable
{
    private $radiologi;
    private $riwayatPasien;
    private $information;
    private $radiologi_image;

    /**
     * Create new instances for dependencies.
     *
     * @param $radiologi
     */
    public function __construct(LogRadiologi $radiologi, RiwayatPasien $riwayatPasien, RadiologiImage $radiologi_image)
    {
        $this->radiologi_image = $radiologi_image;
        $this->riwayatPasien = $riwayatPasien;
        $this->radiologi = $radiologi;
        $this->information = json_decode($radiologi->information);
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
        return view('pages.radiologi.radiologi_detail', $this->getData());
    }

    public function toView()
    {
        return \View::make('pages.radiologi.form_radiologi', $this->getData());
    }

    protected function getData()
    {
        $tipe = $this->radiologi->teknikRadiologi->tipe;
        $data = $this->getMergedData();
        $form = json_decode(MasterForm::find($this->radiologiForm($tipe))->fields, true);
        $riwayatPasien = $this->riwayatPasien;

        return compact('data', 'form', 'riwayatPasien');
    }

    protected function radiologiForm($tipe)
    {
        switch ($tipe) {
            case 'normal':
                return 'Radiologi-Normal-1';
            case 'cbct':
                return 'Radiologi-CBCT-1';
            default:
                return '';
        }
    }

    protected function getMergedData()
    {
        $data = [];
        $data = array_merge($data, json_decode(json_encode($this->radiologi->pasien), true));
        $data = array_merge($data, json_decode(json_encode($this->radiologi), true));
        $data = array_merge(
            $data,
            json_decode(
                json_encode(
                    [
                    'teknik_radiologi_nama' => $this->radiologi->teknikRadiologi->nama,
                    ]
                ),
                true
            )
        );
        $data = array_merge($data, json_decode(json_encode($this->information), true));

        return $data;
    }
}
