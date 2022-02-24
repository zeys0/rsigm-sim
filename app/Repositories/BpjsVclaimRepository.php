<?php

namespace App\Repositories;

use App\SepBpjs;

class BpjsVclaimRepository
{
    /**
     * Fungsi untuk membuat SepBpjs
     *
     * @param integer $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param object  $data          return object dari API BPJS CreateSEP
     *
     * @return object
     */
    public function create(int $idPendaftaran, object $data)
    {
        $created = SepBpjs::create(
            [
                'log_pendaftaran_id' => $idPendaftaran,
                'noSep' => $data->noSep,
                'tglSep' => $data->tglSep,
                'jnsPelayanan' => $data->jnsPelayanan,
                'kelasRawat' => $data->kelasRawat,
                'diagnosa' => $data->diagnosa,
                'noRujukan' => $data->noRujukan,
                'poli' => $data->poli,
                'poliEksekutif' => $data->poliEksekutif,
                'catatan' => $data->catatan,
                'noKartu' => $data->noKartu,
                'nama' => $data->nama,
                'tglLahir' => $data->tglLahir,
                'noMr' => $data->noMr,
                'kelamin' => $data->kelamin,
                'jnsPeserta' => $data->jnsPeserta,
                'hakKelas' => $data->hakKelas,
                'asuransi' => $data->asuransi,
                'response' => json_encode($data)
            ]
        );
        return $created;
    }
}

