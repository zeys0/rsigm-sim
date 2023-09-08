<?php

namespace App\Http\Responses;

use App\RiwayatPasien;
use Illuminate\Contracts\Support\Responsable;
use App\LogKlinikIntegrasi;
use App\MasterForm;
use App\LogBahan;
use App\LogOdontogram;

class KlinikIntegrasiFormResponse implements Responsable
{
    private $klinikIntegrasi;
    private $riwayatPasien;
    private $information;

    /**
     * Create new instances for dependencies.
     *
     * @param $klinikIntegrasi
     * @param $riwayatPasien
     */
    public function __construct(LogKlinikIntegrasi $klinikIntegrasi, RiwayatPasien $riwayatPasien)
    {
        $this->riwayatPasien = $riwayatPasien;
        $this->klinikIntegrasi = $klinikIntegrasi;
        $this->information = json_decode($klinikIntegrasi->information);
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
        return view('pages.klinik_integrasi.klinik_integrasi_detail', $this->getData());
    }

    public function toView()
    {
        return \View::make('pages.klinik_integrasi.form_klinik_integrasi', $this->getData());
    }

    protected function getData()
    {
        $data = $this->getMergedData();
        // $form = json_decode(MasterForm::find('klinik-integrasi')->fields, true);
        $string = file_get_contents(base_path("etc/forms/klinik-integrasi-3.json"));
        $form = json_decode( $string, true);
        $riwayatPasien = $this->riwayatPasien;
        $dataTindakan   = $this->klinikIntegrasi->tindakan;
        if ($dataOdontogram = $this->klinikIntegrasi->odontogram!=null) {
            $dataOdontogram = $this->klinikIntegrasi->odontogram->odontogram_detail;
        } else {
            $lastOdontogram = LogOdontogram::where('keterangan', '=', 'Odontogram')
                ->where('pasien_id', '=', $this->klinikIntegrasi->pasien_id)
                ->orderBy('id', 'desc')->first();
            if ($lastOdontogram==null) {
                $dataOdontogram = [];
            } else {
                $dataOdontogram = $lastOdontogram->odontogram_detail;
            }
        }

        if ($dataMukosa     = $this->klinikIntegrasi->mukosa!=null) {
            $dataMukosa     = $this->klinikIntegrasi->mukosa->odontogram_detail;
        } else {
            $dataMukosa     = [];
            $lastMukosa = LogOdontogram::where('keterangan', '=', 'Mukosa')
                ->where('pasien_id', '=', $this->klinikIntegrasi->pasien_id)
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


        if ($dataResep     = $this->klinikIntegrasi->resep!=null) {
            $dataResep     = $this->klinikIntegrasi->resep->resep_detail;
        } else {
            $dataResep     = [];
        }

        $finalisasi  = LogKlinikIntegrasi::with('getDokter:id,name')->where('log_pendaftaran_id', '=', $data['log_pendaftaran_id'])->first();

        return compact('data', 'form', 'riwayatPasien', 'dataTindakan', 'dataOdontogram', 'dataMukosa', 'finalisasi', 'dataBahan', 'dataResep');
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
}
