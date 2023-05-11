<?php

namespace App\Http\Responses;

use App\RiwayatPasien;
use Illuminate\Contracts\Support\Responsable;
use App\LogSpesialis;
use App\LogBahan;
use App\LogOdontogram;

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
        // $form = json_decode(MasterForm::find('Spesialis-2')->fields, true);
        $string = file_get_contents(base_path("etc/forms/Spesialis-2.json"));
        $form = json_decode( $string, true);
        $riwayatPasien = $this->riwayatPasien;
        $dataTindakan   = $this->spesialis->tindakan;
        if ($dataOdontogram = $this->spesialis->odontogram!=null) {
            $dataOdontogram = $this->spesialis->odontogram->odontogram_detail;
        } else {
            $lastOdontogram = LogOdontogram::where('keterangan', '=', 'Odontogram')
                ->where('pasien_id', '=', $this->spesialis->pasien_id)
                ->orderBy('id', 'desc')->first();
            if ($lastOdontogram==null) {
                $dataOdontogram = [];
            } else {
                $dataOdontogram = $lastOdontogram->odontogram_detail;
            }
        }

        if ($dataMukosa     = $this->spesialis->mukosa!=null) {
            $dataMukosa     = $this->spesialis->mukosa->odontogram_detail;
        } else {
            $dataMukosa     = [];
            $lastMukosa = LogOdontogram::where('keterangan', '=', 'Mukosa')
                ->where('pasien_id', '=', $this->spesialis->pasien_id)
                ->orderBy('id', 'desc')->first();
            if ($lastMukosa==null) {
                $dataMukosa = [];
            } else {
                $dataMukosa = $lastMukosa->odontogram_detail;
            }
        }

        if (isset($data['log_id'])) {
            $dataBahan     = LogBahan::where('log_id', '=', $data['log_id'])->get();
        } else {
            $dataBahan = [];
        }

        if ($dataResep     = $this->spesialis->resep!=null) {
            $dataResep     = $this->spesialis->resep->resep_detail;
        } else {
            $dataResep     = [];
        }

        $finalisasi  = LogSpesialis::with('dokter:id,name')->where('log_pendaftaran_id', '=', $data['log_pendaftaran_id'])->first();

        return compact('data', 'form', 'riwayatPasien', 'dataTindakan', 'dataOdontogram', 'dataMukosa', 'finalisasi', 'dataBahan', 'dataResep');
    }

    protected function getMergedData()
    {

        $data = [];
        $data = array_merge($data, json_decode(json_encode($this->spesialis->unit), true));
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
