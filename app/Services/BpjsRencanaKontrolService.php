<?php

namespace App\Services;

use App\Repositories\BpjsRencanaKontrolRepository;
use App\Http\Traits\BpjsTraits;

class BpjsRencanaKontrolService
{
    protected $bpjsRencanaKontrolRepository;
    use BpjsTraits;

    public function __construct(BpjsRencanaKontrolRepository $bpjsRencanaKontrolRepository)
    {
        $this->rencanaKontrolRepository = $bpjsRencanaKontrolRepository;
    }

    /**
     * Fungsi untuk membuat sep bpjs
     *
     * @param object $request data return dari API BPJS VClaim
     *
     * @return mixed
     */
    public function create($request)
    {
        $requestBody = array(
            "request" => array(
                "noSEP" => $request->no_sep,
                "tglRencanaKontrol" => date('Y-m-d', strtotime($request->tanggal_kontrol)),
                "kodeDokter" => $request->dpjp_bpjs,
                "poliKontrol" => $request->poli_bpjs,
                "user" => config('bpjs.cons_id')
            )
        );
        $postData = $this->requestPostBpjs('/RencanaKontrol/insert', $requestBody);
        if ($postData['code']==200) {
            return $this->rencanaKontrolRepository->create($request->log_pendaftaran_id, $postData);
        } else {
            return $postData;
        }
    }

    /**
     * Fungsi untuk membuat sep bpjs
     *
     * @param object $request data return dari API BPJS VClaim
     *
     * @return mixed
     */
    public function createSpri($request)
    {
        $requestBody = array(
            "request" => array(
                "noKartu" => $request->no_kartu,
                "tglRencanaKontrol" => date('Y-m-d', strtotime($request->tanggal_kontrol)),
                "kodeDokter" => $request->dpjp_bpjs,
                "poliKontrol" => $request->poli_bpjs,
                "user" => config('bpjs.cons_id')
            )
        );

        $postData = $this->requestPostBpjs('/RencanaKontrol/InsertSPRI', $requestBody);
        if ($postData['code']==200) {
            return $this->rencanaKontrolRepository->createSpri($request->log_pendaftaran_id, $postData);
        } else {
            return $postData;
        }
    }

    /**
     * Fungsi untuk membuat sep bpjs
     *
     * @param object $request data return dari API BPJS VClaim
     *
     * @return mixed
     */
    public function update($request)
    {
        $requestBody = array(
            "request" => array(
                "noSuratKontrol" => $request->no_surat_kontrol,
                "noSEP" => $request->no_sep,
                "tglRencanaKontrol" => date('Y-m-d', strtotime($request->tanggal_kontrol)),
                "kodeDokter" => $request->dpjp_bpjs,
                "poliKontrol" => $request->poli_bpjs,
                "user" => config('bpjs.cons_id')
            )
        );
        $getRencanaKontrol = $this->requestPutBpjs('/RencanaKontrol/Update', $requestBody);
        return $this->rencanaKontrolRepository->update($request->log_pendaftaran_id, $getRencanaKontrol);
    }

    /**
     * Fungsi untuk membuat sep bpjs
     *
     * @param object $request data return dari API BPJS VClaim
     *
     * @return mixed
     */
    public function delete($request)
    {
        $requestBody = array(
            "request" => array(
                "t_suratkontrol" => array(
                    "noSuratKontrol" => $request->id,
                    "user" => config('bpjs.cons_id')
                )
            )
        );
        $deleteRencanaKontrol = $this->requestDeleteBpjs('/RencanaKontrol/Delete', $requestBody);
        return $this->rencanaKontrolRepository->delete($request->id);
    }

    public function getListSuratKontrol($request)
    {
        $awal   = date('Y-m-d', strtotime($request->awal));
        $akhir  = date('Y-m-d', strtotime($request->akhir));
        $getData= $this->requestGetBpjs('/RencanaKontrol/ListRencanaKontrol/tglAwal/' . $awal . '/tglAkhir/' . $akhir . '/filter/' . $request->filter);
        // dd($getData);
        return $getData;
    }
}

