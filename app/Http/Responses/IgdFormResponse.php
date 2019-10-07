<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use App\LogIgd;
use App\MasterForm;

class IgdFormResponse implements Responsable
{
    private $igd;
    private $information;

    /**
     * Create new instances for dependencies.
     *
     * @param $igd
     */
    public function __construct(LogIgd $igd)
    {
        $this->igd = $igd;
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
        $data = $this->getMergedIgdData();
        $form = json_decode(MasterForm::find($this->igd->form_type)->fields, true);

        return view('pages.igd.form_igd_bck', compact('data', 'form'));
    }

    private function getMergedIgdData()
    {
        $data = [];
        $data = array_merge($data, json_decode(json_encode($this->information), true));
        $data = array_merge($data, json_decode(json_encode($this->igd->pasien), true));
        $data = array_merge($data, json_decode(json_encode($this->igd), true));

        return $data;
    }
}