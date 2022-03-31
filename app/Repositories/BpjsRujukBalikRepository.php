<?php

namespace App\Repositories;

use App\SepBpjs;
use App\SepBpjsRencanaKontrol;

class BpjsRujukBalikRepository
{
    /**
     * Fungsi untuk membuat SepBpjs
     *
     * @param mixed $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param array $data          return object dari API BPJS CreateSEP
     *
     * @return object
     */
    public function create($idPendaftaran, array $data)
    {
        $created = SepBpjs::create(
            [
                'log_pendaftaran_id' => $idPendaftaran,
                'noSep' => $data['data']['sep']['noSep'],
                'tglSep' => $data['data']['sep']['tglSep'],
                'jnsPelayanan' => $data['data']['sep']['jnsPelayanan'],
                'kelasRawat' => $data['data']['sep']['kelasRawat'],
                'diagnosa' => $data['data']['sep']['diagnosa'],
                'noRujukan' => $data['data']['sep']['noRujukan'],
                'poli' => $data['data']['sep']['poli'],
                'poliEksekutif' => $data['data']['sep']['poliEksekutif'],
                'catatan' => $data['data']['sep']['catatan'],
                'noKartu' => $data['data']['sep']['peserta']['noKartu'],
                'nama' => $data['data']['sep']['peserta']['nama'],
                'tglLahir' => $data['data']['sep']['peserta']['tglLahir'],
                'noMr' => $data['data']['sep']['peserta']['noMr'],
                'kelamin' => $data['data']['sep']['peserta']['kelamin'],
                'jnsPeserta' => $data['data']['sep']['peserta']['jnsPeserta'],
                'hakKelas' => $data['data']['sep']['peserta']['hakKelas'],
                'asuransi' => $data['data']['sep']['peserta']['asuransi'],
                'response' => json_encode($data)
            ]
        );
        return $created;
    }

    /**
     * Fungsi untuk membuat SepBpjs
     *
     * @param mixed $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param array $data          return object dari API BPJS CreateSEP
     *
     * @return object
     */
    public function createRencanaKontrol($idPendaftaran, array $data)
    {
        $created = SepBpjsRencanaKontrol::create(
            [
                'log_pendaftaran_id' => $idPendaftaran,
                'noSuratKontrol' => $data['data']['noSuratKontrol'],
                'tglRencanaKontrol' => $data['data']['tglRencanaKontrol'],
                'namaDokter' => $data['data']['namaDokter'],
                'noKartu' => $data['data']['noKartu'],
                'nama' => $data['data']['nama'],
                'kelamin' => $data['data']['kelamin'],
                'tglLahir' => $data['data']['tglLahir'],
                'namaDiagnosa' => $data['data']['namaDiagnosa'],
                'response' => json_encode($data)
            ]
        );
        return $created;
    }

    /**
     * Fungsi untuk membuat SepBpjs
     *
     * @param mixed $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param array $data          return object dari API BPJS CreateSEP
     *
     * @return object
     */
    public function updateRencanaKontrol($idPendaftaran, array $data)
    {
        $updated = SepBpjsRencanaKontrol::where(
            [
                ['log_pendaftaran_id', $idPendaftaran],
                ['noSuratKontrol', $data['data']['noSuratKontrol']]
            ]
            )
            ->update(
                [
                    'tglRencanaKontrol' => $data['data']['tglRencanaKontrol'],
                    'namaDokter' => $data['data']['namaDokter'],
                    'noKartu' => $data['data']['noKartu'],
                    'nama' => $data['data']['nama'],
                    'kelamin' => $data['data']['kelamin'],
                    'tglLahir' => $data['data']['tglLahir'],
                    'namaDiagnosa' => $data['data']['namaDiagnosa'],
                    'response' => json_encode($data)
                ]
                );
        return $data;
    }

    /**
     * Fungsi untuk membuat SepBpjs
     *
     * @param mixed $idRencanaKontrol menerima id pendaftaran dari log pendaftaran
     *
     * @return object
     */
    public function deleteRencanaKontrol($idRencanaKontrol)
    {
        $updated = SepBpjsRencanaKontrol::where('noSuratKontrol', $idRencanaKontrol)
            ->update(
                [
                    'status' => 'Tidak'
                ]
            );
        return $updated;
    }

    /**
     * Fungsi untuk menghapus SepBpjs
     *
     * @param mixed $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param mixed $noSep         menerima id pendaftaran dari log pendaftaran
     *
     * @return object
     */
    public function delete($idPendaftaran, $noSep)
    {
        $deleted = SepBpjs::where('log_pendaftaran_id', '=', $idPendaftaran)
            ->where('noSep', '=', $noSep)
            ->update(
                [
                    'status' => 'Tidak'
                ]
            );
        return $deleted;
    }
}


