<?php

namespace App\Http\Responses;

use App\RiwayatPasien;
use Illuminate\Contracts\Support\Responsable;
use App\LogSpesialis;
use App\MasterForm;

class SpesialisFormResponse implements Responsable
{
    private $spesialis;
    private $riwayatPasien;
    private $information;

    /**
     * Create new instances for dependencies.
     *
     * @param $spesialis
     * @param $riwayatPasien
     */
    public function __construct(LogSpesialis $spesialis, RiwayatPasien $riwayatPasien)
    {
        $this->riwayatPasien = $riwayatPasien;
        $this->spesialis = $spesialis;
        $this->information = json_decode($spesialis->information);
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
        return view('pages.spesialis.spesialis_detail', $this->getData());
    }

    public function toView()
    {
        return \View::make('pages.spesialis.form_spesialis', $this->getData());
    }

    protected function getData()
    {
        $data = $this->getMergedData();
        $form = json_decode(MasterForm::find('Spesialis-1')->fields, true);
        $riwayatPasien = $this->riwayatPasien;
        if ($dataOdontogram = $this->spesialis->odontogram!=null) {
            $dataOdontogram = $this->spesialis->odontogram->odontogram_detail;
        } else {
            $dataOdontogram = [];
        }

        if ($dataMukosa     = $this->spesialis->mukosa!=null) {
            $dataMukosa     = $this->spesialis->mukosa->odontogram_detail;
        } else {
            $dataMukosa     = [];
        }

        if ($dataResep     = $this->spesialis->resep!=null) {
            $dataResep     = $this->spesialis->resep->resep_detail;
        } else {
            $dataResep     = [];
        }

        return compact('data', 'form', 'riwayatPasien', 'dataOdontogram', 'dataMukosa', 'dataResep');
    }

    protected function getMergedData()
    {
        $data = [];
        $data = array_merge($data, json_decode(json_encode($this->spesialis->pasien), true));
        $data = array_merge($data, json_decode(json_encode($this->spesialis), true));
        $data = array_merge(
            $data,
            json_decode(
                json_encode(
                    [
                    'unit' => $this->spesialis->unit->unit,
                    ]
                ),
                true
            )
        );
        $data = array_merge($data, json_decode(json_encode($this->information), true));

        return $data;
    }
}
