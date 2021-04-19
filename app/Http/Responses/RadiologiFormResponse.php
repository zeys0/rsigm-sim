<?php

namespace App\Http\Responses;

use App\RiwayatPasien;
use Illuminate\Contracts\Support\Responsable;
use App\LogRadiologi;
use App\LogTindakan;
use App\MasterForm;
use App\MasterTindakan;
use Illuminate\Support\Collection;

class RadiologiFormResponse implements Responsable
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
    public function __construct(LogRadiologi $radiologi, RiwayatPasien $riwayatPasien, Collection $radiologiImage)
    {
        $this->radiologi = $radiologi;
        $this->information = json_decode($radiologi->information);
        $this->riwayatPasien = $riwayatPasien;
        $this->radiologiImage = $radiologiImage;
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
        
        $tipe = $this->radiologi->teknik_radiologi->tipe ?? 'Tidak ada data';
        $data = $this->getMergedData();
        $form = json_decode(MasterForm::find($this->radiologiForm($tipe))->fields, true);
        $riwayatPasien = $this->riwayatPasien;
        $radiologiImage = $this->radiologiImage;
        $teknikRadiologiList = MasterTindakan::where('type', '=', 'Radiologi')->where('id', '!=', $data['teknik_radiologi_id'])->get();
        $tindakanRadiologiPasien = $this->getTindakanRadiologi($riwayatPasien->log_pendaftaran_id);

        $finalisasi  = LogRadiologi::with('dokter:id,name')->where('log_pendaftaran_id', '=', $data['log_pendaftaran_id'])->first();

        return compact('data', 'form', 'riwayatPasien', 'radiologiImage', 'finalisasi', 'teknikRadiologiList', 'tindakanRadiologiPasien');
    }

    protected function radiologiForm($tipe)
    {
        switch ($tipe) {
            case 'normal' || 'Normal':
                return 'Radiologi-Normal-1';
            case 'cbct' || 'CBCT':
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
                    'teknik_radiologi_nama' => $this->radiologi->teknik_radiologi->tindakan ?? 'Tidak ada data',
                    ]
                ),
                true
            )
        );
        
        $data = array_merge($data, json_decode(json_encode($this->information), true));

        return $data;
    }

    protected function getTindakanRadiologi($pendaftaran_id)
    {
        return LogTindakan::where('log_pendaftaran_id', $pendaftaran_id)->where('log_type', 'Radiologi')->get();
    }
}
