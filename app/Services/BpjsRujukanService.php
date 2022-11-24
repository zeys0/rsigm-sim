<?php

namespace App\Services;

use Exception;
use App\Repositories\BpjsRujukanRepository;
use App\Http\Traits\BpjsTraits;

class BpjsRujukanService
{
    protected $bpjsRujukanRepository;
    use BpjsTraits;

    public function __construct(BpjsRujukanRepository $bpjsRujukanRepository)
    {
        $this->bpjsRujukanRepository = $bpjsRujukanRepository;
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
                "t_rujukan" => array (
                    "noSep"                 => $request->sep_rujukan,
                    "tglRujukan"            => date('Y-m-d', strtotime($request->tanggal_rujukan)),
                    "tglRencanaKunjungan"   => date('Y-m-d', strtotime($request->tanggal_kunjungan_rujukan)),
                    "ppkDirujuk"            => $request->faskes_rujukan,
                    "jnsPelayanan"          => $request->pelayanan_rujukan,
                    "catatan"               => $request->catatan_rujukan,
                    "diagRujukan"           => $request->diagnosa_rujukan,
                    "tipeRujukan"           => $request->tipe_rujukan,
                    "poliRujukan"           => $request->poli_rujukan,
                    "user"                  => config('bpjs.cons_id')
                )
            )
        );

        $responsePost = $this->requestPostBpjs('Rujukan/2.0/insert', $requestBody);
        $dataApi = Array(
            "requestBody"   => $requestBody,
            "response"      => $responsePost
        );
        if ($responsePost['code']==200) {
            return $this->bpjsRujukanRepository->create($request->log_pendaftaran_id, $request->sep_rujukan, $dataApi);
        } else {
            throw new Exception($responsePost['flag'] . ' - ' . $responsePost['message'], 1);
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
                "t_rujukan" => array (
                    "noRujukan" => $request->noRujukan,
                    "tglRujukan" => date('Y-m-d', strtotime($request->tanggal_rujukan)),
                    "tglRencanaKunjungan" => date('Y-m-d', strtotime($request->tanggal_kunjungan_rujukan)),
                    "ppkDirujuk" => $request->faskes_rujukan,
                    "jnsPelayanan" => $request->pelayanan_rujukan,
                    "catatan" => $request->catatan_rujukan,
                    "diagRujukan" => $request->diagnosa_rujukan,
                    "tipeRujukan" => $request->tipe_rujukan,
                    "poliRujukan" => $request->poli_rujukan,
                    "user" => config('bpjs.cons_id')
                )
            )
        );
        $updated = $this->requestPutBpjs('/Rujukan/2.0/Update', $requestBody);
        if ($updated['code'] == 200) {
            $updatedData = $this->requestGetBpjs('Rujukan/Keluar/' . $request->noRujukan);
            return $this->bpjsRujukanRepository->update($request->log_pendaftaran_id, $updatedData);
        } else {
            return $updated;
        }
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
                "t_rujukan" => array(
                    "noRujukan" => $request->id,
                    "user" => config('bpjs.cons_id')
                )
            )
        );
        $delete = $this->requestDeleteBpjs('/Rujukan/delete', $requestBody);
        if ($delete['code']==200) {
            return $this->bpjsRujukanRepository->delete($request->id, $delete);
        } else {
            // apabila data sudah terhapus/tidak ada di server bpjs namun di database belum
            if ($delete['message'] == 'Data Tidak Ada') {
                return $this->bpjsRujukanRepository->delete($request->id, $delete);
            } else {
                return $delete;
            }
        }
    }

    public function getList($request)
    {
        $awal   = date('Y-m-d', strtotime($request->awal));
        $akhir  = date('Y-m-d', strtotime($request->akhir));
        $getData= $this->requestGetBpjs('/Rujukan/Keluar/List/tglMulai/' . $awal . '/tglAkhir/' . $akhir);
        return $getData;
    }

    public function getDetail($request) {
        $getData= $this->requestGetBpjs('/Rujukan/Keluar/'. $request->noRujukan);
        return $getData;
    }
}


