<?php

namespace App\Services;

use App\Repositories\BpjsVclaimRepository;
use App\Http\Traits\BpjsTraits;
use App\SepBpjs;

class BpjsVclaimService
{
    protected $bpjsVclaimRepository;
    use BpjsTraits;

    public function __construct(BpjsVclaimRepository $bpjsVclaimRepository)
    {
        $this->bpjsVclaimRepository = $bpjsVclaimRepository;
    }

    /**
     * Fungsi untuk membuat sep bpjs
     *
     * @param mixed  $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param string $nomorRm       nomorRekamMedis pasien
     * @param object $request       data return dari API BPJS VClaim
     *
     * @return mixed
     */
    public function createBpjsVclaim($idPendaftaran, $nomorRm, $request)
    {
        $requestBody = array(
            "request" => array(
                "t_sep" => array(
                    "noKartu" => $request->nomor_peserta_bpjs,
                    "tglSep" => date('Y-m-d'),
                    "ppkPelayanan" => env('BPJS_KODE_PK'),
                    "jnsPelayanan" => $request->kode_layanan,
                    "klsRawat" => array(
                        "klsRawatHak" => "",
                        "klsRawatNaik" => "",
                        "pembiayaan" => "",
                        "penanggungJawab" => ""
                    ),
                    "noMR" => $nomorRm,
                    "rujukan" => array(
                        // "asalRujukan" => $request->asal_faskes,
                        // "tglRujukan" => $request->tanggal_kunjungan,
                        // "noRujukan" => $request->nomor_kunjungan,
                        // "ppkRujukan" => $request->kode_faskes
                        "asalRujukan" => "",
                        "tglRujukan" => "",
                        "noRujukan" => "",
                        "ppkRujukan" => ""
                    ),
                    "catatan" => "",
                    "diagAwal" => $request->kode_diagnosa,
                    "poli" => array(
                        "tujuan" => "IGD",
                        // "tujuan" => $request->poli_bpjs,
                        "eksekutif" => "0"
                    ),
                    "cob" => array(
                        "cob" => "0"
                    ),
                    "katarak" => array(
                        "katarak" => "0"
                    ),
                    "jaminan" => array(
                        "lakaLantas" => "0",
                        "noLP" => "",
                        "penjamin" => array(
                            "tglKejadian" => "",
                            "keterangan" => "",
                            "suplesi" => array(
                                "suplesi" => "0",
                                "noSepSuplesi" => "",
                                "lokasiLaka" => array(
                                    "kdPropinsi" => "",
                                    "kdKabupaten" => "",
                                    "kdKecamatan" => ""
                                )
                            )
                        )
                    ),
                    "tujuanKunj" => $request->tujuan_kunjungan, //untuk Kontrol tidak boleh 0
                    "flagProcedure" => "",
                    "kdPenunjang" => "",
                    "assesmentPel" => (isset($request->assessment_pelayanan) ? $request->assessment_pelayanan : ""), // untuk control pilih 5
                    "skdp" => array(
                        "noSurat" => (isset($request->no_surat_kontrol) ? $request->no_surat_kontrol : ""),
                        // "kodeDPJP" => $request->dpjp_bpjs,
                        "kodeDPJP" => ""
                    ),
                    // "dpjpLayan" => $request->dpjp_bpjs,
                    "dpjpLayan" => "",
                    "noTelp" => "082289996161",
                    "user" => env('BPJS_CONS_ID')
                )
            )
        );
        $createdSep = $this->requestPostBpjs('SEP/2.0/insert', $requestBody);
        dd($createdSep);
        if ($createdSep['code']==200) {
            return $this->bpjsVclaimRepository->create($idPendaftaran, $createdSep);
        } else {
            return $createdSep;
        }
    }

    /**
     * Fungsi untuk mengupdate sep bpjs
     *
     * @param object $request       data return dari API BPJS VClaim
     *
     * @return mixed
     */
    public function updateBpjsVclaim($request)
    {
        $requestBody = array(
            "request" => array(
                "t_sep" => array(
                    "noSep" => $request->noSep,
                    "klsRawat" => array(
                        "klsRawatHak" => "",
                        "klsRawatNaik" => "",
                        "pembiayaan" => "",
                        "penanggungJawab" => ""
                    ),
                    "noMR" => $request->noRM,
                    "catatan" => $request->catatan,
                    "diagAwal" => $request->diagnosa_bpjs,
                    "poli" => array(
                        "tujuan" => $request->poli_sep,
                        "eksekutif" => "0"
                    ),
                    "cob" => array(
                        "cob" => "0"
                    ),
                    "katarak" => array(
                        "katarak" => "0"
                    ),
                    "jaminan" => array(
                        "lakaLantas" => "0",
                        "penjamin" => array(
                            "tglKejadian" => "",
                            "keterangan" => "",
                            "suplesi" => array(
                                "suplesi" => "0",
                                "noSepSuplesi" => "",
                                "lokasiLaka" => array(
                                    "kdPropinsi" => "",
                                    "kdKabupaten" => "",
                                    "kdKecamatan" => ""
                                )
                            )
                        )
                    ),
                    "dpjpLayan" => $request->dpjpLayan,
                    "noTelp" => "082289996161",
                    "user" => env('BPJS_CONS_ID')
                )
            )
        );
        $updatedSep = $this->requestPutBpjs('SEP/2.0/update', $requestBody);
        if ($updatedSep['code'] == '200') {
            SepBpjs::where('noSep', $request->noSep)->update(
                [
                    'diagnosa' => $request->diagnosa_bpjs,
                    'poli' => $request->poli_sep,
                    'noMr' => $request->noRM,
                    'catatan' => $request->catatan
                ]
            );
        }
        return $updatedSep;
    }

    /**
     * Fungsi untuk membuat sep bpjs
     *
     * @param object $request data return dari API BPJS VClaim
     *
     * @return mixed
     */
    public function createRencanaKontrol($request)
    {
        $requestBody = array(
            "request" => array(
                "noSEP" => $request->no_sep,
                "tglRencanaKontrol" => date('Y-m-d', strtotime($request->tanggal_kontrol)),
                "kodeDokter" => $request->dpjp_bpjs,
                "poliKontrol" => $request->poli_bpjs,
                "user" => env('BPJS_CONS_ID')
            )
        );
        $getRencanaKontrol = $this->requestPostBpjs('/RencanaKontrol/insert', $requestBody);
        if ($getRencanaKontrol['code']==200) {
            return $this->bpjsVclaimRepository->createRencanaKontrol($request->log_pendaftaran_id, $getRencanaKontrol);
        } else {
            return $getRencanaKontrol;
        }
    }

    /**
     * Fungsi untuk membuat sep bpjs
     *
     * @param object $request data return dari API BPJS VClaim
     *
     * @return mixed
     */
    public function putRencanaKontrol($request)
    {
        $requestBody = array(
            "request" => array(
                "noSuratKontrol" => $request->no_surat_kontrol,
                "noSEP" => $request->no_sep,
                "tglRencanaKontrol" => date('Y-m-d', strtotime($request->tanggal_kontrol)),
                "kodeDokter" => $request->dpjp_bpjs,
                "poliKontrol" => $request->poli_bpjs,
                "user" => env('BPJS_CONS_ID')
            )
        );
        $getRencanaKontrol = $this->requestPutBpjs('/RencanaKontrol/Update', $requestBody);
        return $this->bpjsVclaimRepository->updateRencanaKontrol($request->log_pendaftaran_id, $getRencanaKontrol);
    }

    /**
     * Fungsi untuk membuat sep bpjs
     *
     * @param object $request data return dari API BPJS VClaim
     *
     * @return mixed
     */
    public function deleteRencanaKontrol($request)
    {
        $requestBody = array(
            "request" => array(
                "t_suratkontrol" => array(
                    "noSuratKontrol" => $request->id,
                    "user" => env('BPJS_CONS_ID')
                )
            )
        );
        $deleteRencanaKontrol = $this->requestDeleteBpjs('/RencanaKontrol/Delete', $requestBody);
        return $this->bpjsVclaimRepository->deleteRencanaKontrol($request->id);
    }

    /**
     * Fungsi untuk membuat menghapus sep bpjs
     *
     * @param object $request data return dari API BPJS VClaim
     *
     * @return mixed
     */
    public function deleteBpjsVclaim($request)
    {
        $requestBody = array(
            "request" => array(
                "t_sep" => array(
                    "noSep" => $request->no_sep,
                    "user" => env('BPJS_CONS_ID')
                )
            )
        );

        $deleteSep = $this->requestDeleteBpjs('/SEP/2.0/delete', $requestBody);
        dd($deleteSep);
        return $this->bpjsVclaimRepository->delete($request->log_pendaftaran_id, $request->no_sep);
    }

    public function getListSepKunjungan($request)
    {
        $akhir   = date('Y-m-d', strtotime($request->akhir));
        $getData= $this->requestGetBpjs('/Monitoring/Kunjungan/Tanggal/' . $akhir . '/JnsPelayanan/' . $request->filter);
        // dd($getData);
        return $getData;
    }
}
