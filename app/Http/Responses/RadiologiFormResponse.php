<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use App\LogRadiologi;
use App\MasterForm;

class RadiologiFormResponse implements Responsable
{
    private $radiologi;
    private $information;

    /**
     * Create new instances for dependencies.
     *
     * @param $radiologi
     */
    public function __construct(LogRadiologi $radiologi)
    {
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

    private function getData()
    {
        $data = $this->getMergedRadiologiData();
        $form = json_decode(MasterForm::find($this->radiologi->form_type)->fields, true);

        return compact('data', 'form');
    }

    private function getMergedRadiologiData()
    {
        $data = [];
        $data = array_merge($data, json_decode(json_encode($this->radiologi->pasien), true));
        $data = array_merge($data, json_decode(json_encode($this->radiologi), true));
        $data = array_merge($data, json_decode(json_encode($this->information), true));

        return $data;
    }
}
