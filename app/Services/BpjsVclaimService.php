<?php

namespace App\Services;

use App\Repositories\BpjsVclaimRepository;
use App\Http\Traits\BpjsTraits;
use App\BpjsSep;
use Carbon\Carbon;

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
        if ($request->kode_layanan==1) {
            // Request SEP Rawat Inap
            $requestBody = array(
                "request" => array(
                    "t_sep" => array(
                        "noKartu" => $request->nomor_peserta_bpjs,
                        "tglSep" => date('Y-m-d'),
                        "ppkPelayanan" => config('bpjs.kode_pk'),
                        "jnsPelayanan" => $request->kode_layanan,
                        "klsRawat" => array(
                            "klsRawatHak" => "3",
                            "klsRawatNaik" => "",
                            "pembiayaan" => "",
                            "penanggungJawab" => ""
                        ),
                        "noMR" => $nomorRm,
                        "rujukan" => array(
                            "asalRujukan" => "2",
                            "tglRujukan" => Carbon::parse($request->tanggal_sep)->format('Y-m-d'),
                            "noRujukan" => (isset($request->no_surat_kontrol) ? $request->no_surat_kontrol : ""),
                            "ppkRujukan" => config('bpjs.kode_pk')
                        ),
                        "catatan" => "",
                        "diagAwal" => (isset($request->diagnosa_bpjs) ? $request->diagnosa_bpjs : ""),
                        "poli" => array(
                            "tujuan" => "",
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
                            "kodeDPJP" => (isset($request->dpjp_bpjs) ? $request->dpjp_bpjs : ""),
                        ),
                        "dpjpLayan" => "",
                        "noTelp" => "082289996161",
                        "user" => config('bpjs.cons_id')
                    )
                )
            );
        } else {
            if ($request->poli_bpjs=="IGD") {
                // Request SEP IGD
                $requestBody = array(
                    "request" => array(
                        "t_sep" => array(
                            "noKartu" => $request->nomor_peserta_bpjs,
                            "tglSep" => date('Y-m-d'),
                            "ppkPelayanan" => config('bpjs.kode_pk'),
                            "jnsPelayanan" => $request->kode_layanan,
                            "klsRawat" => array(
                                "klsRawatHak" => "",
                                "klsRawatNaik" => "",
                                "pembiayaan" => "",
                                "penanggungJawab" => ""
                            ),
                            "noMR" => $nomorRm,
                            "rujukan" => array(
                                "asalRujukan" => "2",
                                "tglRujukan" => Carbon::parse($request->tanggal_sep)->format('Y-m-d'),
                                "noRujukan" => "",
                                "ppkRujukan" => config('bpjs.kode_pk')
                            ),
                            "catatan" => (isset($request->catatan) ? $request->catatan : ""),
                            "diagAwal" => $request->diagnosa_bpjs,
                            "poli" => array(
                                "tujuan" => (isset($request->poli_bpjs) ? $request->poli_bpjs : ""),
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
                            "tujuanKunj" =>"0",
                            "flagProcedure" => "",
                            "kdPenunjang" => "",
                            "assesmentPel" => "",
                            "skdp" => array(
                                "noSurat" => "",
                                "kodeDPJP" => "",
                            ),
                            "dpjpLayan" => (isset($request->dpjp_bpjs) ? $request->dpjp_bpjs : ""),
                            "noTelp" => "082289996161",
                            "user" => config('bpjs.cons_id')
                        )
                    )
                );
            } else {
                // Request SEP Rawat Jalan
                $requestBody = array(
                    "request" => array(
                        "t_sep" => array(
                            "noKartu" => $request->nomor_peserta_bpjs,
                            "tglSep" => date('Y-m-d'),
                            "ppkPelayanan" => config('bpjs.kode_pk'),
                            "jnsPelayanan" => $request->kode_layanan,
                            "klsRawat" => array(
                                "klsRawatHak" => "",
                                "klsRawatNaik" => "",
                                "pembiayaan" => "",
                                "penanggungJawab" => ""
                            ),
                            "noMR" => $nomorRm,
                            "rujukan" => array(
                                "asalRujukan" => $request->asal_faskes,
                                "tglRujukan" => $request->tanggal_kunjungan,
                                "noRujukan" => $request->nomor_kunjungan,
                                "ppkRujukan" => $request->kode_faskes
                            ),
                            "catatan" => (isset($request->catatan) ? $request->catatan : ""),
                            "diagAwal" => $request->diagnosa_bpjs,
                            "poli" => array(
                                "tujuan" => (isset($request->poli_bpjs) ? $request->poli_bpjs : ""),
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
                            "tujuanKunj" => (isset($request->tujuan_kunjungan) ? $request->tujuan_kunjungan : ""),
                            "flagProcedure" => (isset($request->flagProcedure) ? $request->flagProcedure : ""),
                            "kdPenunjang" => "",
                            "assesmentPel" => (isset($request->assessment_pelayanan) ? $request->assessment_pelayanan : ""),
                            "skdp" => array(
                                "noSurat" => (isset($request->no_surat_kontrol) ? $request->no_surat_kontrol : ""),
                                "kodeDPJP" => (isset($request->dpjp_kontrol) ? $request->dpjp_kontrol : ""),
                            ),
                            "dpjpLayan" => (isset($request->dpjp_bpjs) ? $request->dpjp_bpjs : ""),
                            "noTelp" => "082289996161",
                            "user" => config('bpjs.cons_id')
                        )
                    )
                );
            }
        }
        $createdSep = $this->requestPostBpjs('SEP/2.0/insert', $requestBody);
        $dataApi = array(
            "request" => $requestBody,
            "response" =>$createdSep
        );
        if ($createdSep['code']==200) {
            return $this->bpjsVclaimRepository->create($idPendaftaran, $createdSep);
        } else {
            // return $createdSep;
            dd($dataApi);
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
                    "user" => config('bpjs.cons_id')
                )
            )
        );
        $updatedSep = $this->requestPutBpjs('SEP/2.0/update', $requestBody);
        if ($updatedSep['code'] == '200') {
            BpjsSep::where('noSep', $request->noSep)->update(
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
                "user" => config('bpjs.cons_id')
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
                "user" => config('bpjs.cons_id')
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
                    "user" => config('bpjs.cons_id')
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
                    "user" => config('bpjs.cons_id')
                )
            )
        );

        $deleteSep = $this->requestDeleteBpjs('/SEP/2.0/delete', $requestBody);
        if ($deleteSep['code'] == '200') {
            $this->bpjsVclaimRepository->delete($request->log_pendaftaran_id, $request->no_sep);
        }
        return $deleteSep;
    }

    public function getListSepKunjungan($request)
    {
        $akhir   = date('Y-m-d', strtotime($request->akhir));
        $getData= $this->requestGetBpjs('/Monitoring/Kunjungan/Tanggal/' . $akhir . '/JnsPelayanan/' . $request->filter);
        return $getData;
    }
}
