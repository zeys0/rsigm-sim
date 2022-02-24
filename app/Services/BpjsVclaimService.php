<?php

namespace App\Services;

use App\Repositories\BpjsVclaimRepository;
use App\Http\Traits\BpjsTraits;

class BpjsVclaimService
{
    protected $bpjsVclaimRepository;
    protected $bpjsTraits;

    public function __construct(BpjsVclaimRepository $bpjsVclaimRepository, BpjsTraits $bpjsTraits)
    {
        $this->bpjsVclaimRepository = $bpjsVclaimRepository;
        $this->bpjsTraits = $bpjsTraits;
    }

    /**
     * Fungsi untuk membuat sep bpjs
     *
     * @param integer $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param string  $nomorRm       nomorRekamMedis pasien
     * @param object  $request       data return dari API BPJS VClaim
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
                        "asalRujukan" => $request->asal_faskes,
                        "tglRujukan" => $request->tanggal_kunjungan,
                        "noRujukan" => $request->nomor_kunjungan,
                        "ppkRujukan" => $request->kode_faskes
                    ),
                    "catatan" => $request->catatan_vclaim,
                    "diagAwal" => $request->kode_diagnosa,
                    "poli" => array(
                        "tujuan" => $request->poli_bpjs,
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
                    "tujuanKunj" => "0",
                    "flagProcedure" => "",
                    "kdPenunjang" => "",
                    "assesmentPel" => "",
                    "skdp" => array(
                        "noSurat" => "",
                        "kodeDPJP" => $request->dpjp_bpjs,
                    ),
                    "dpjpLayan" => $request->dpjp_bpjs,
                    "noTelp" => "082289996161",
                    "user" => env('BPJS_CONS_ID')
                )
            )
        );

        $createdSep = $this->bpjsTraits->requestPostBpjs('SEP/2.0/insert', $requestBody);
        dd($createdSep);
        return $this->bpjsVclaimRepository->create($idPendaftaran, $createdSep);
    }
}
