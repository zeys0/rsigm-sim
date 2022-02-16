<?php

namespace App\Http\Controllers;

use App\Http\Traits\BpjsTraits;

class BpjsVclaimController extends Controller
{
    use BpjsTraits;

    public function getCariSep($param)
    {
        $getSep = $this->requestGetBpjs('Rujukan/' . $param);
        return $getSep;
    }

    public function getDiagnosa($param)
    {
        $getSep = $this->requestGetBpjs('referensi/diagnosa/' . $param);
        dd($getSep);
    }

    public function getPropinsi()
    {
        $getSep = $this->requestGetBpjs('referensi/propinsi');
        dd($getSep);
    }

    public function getKabupaten($param)
    {
        $getSep = $this->requestGetBpjs('referensi/kabupaten/propinsi/' . $param);
        dd($getSep);
    }

    public function getKecamatan($param)
    {
        $getSep = $this->requestGetBpjs('referensi/kecamatan/kabupaten/' . $param);
        dd($getSep);
    }

    public function postPengajuanSep()
    {
        $getSep = $this->requestPostBpjs('Sep/pengajuanSEP');
        dd($getSep);
    }

    public function getSignature()
    {
        $getData = $this->checkIgnature();
        dd($getData);
    }
}
