<?php

namespace App\Repositories;

use App\BpjsSep;
use App\BpjsRencanaKontrol;
use App\LogPendaftaran;

class BpjsVclaimRepository
{
    /**
     * Fungsi untuk membuat BpjsSep
     *
     * @param mixed $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param array $data          return object dari API BPJS CreateSEP
     *
     * @return object
     */
    public function create($idPendaftaran, array $data)
    {
        $created = BpjsSep::create(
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

        $updated = LogPendaftaran::where('id', $idPendaftaran)
                ->update([
                    'noSep' => $data['data']['sep']['noSep'],
                    'noKartu' => $data['data']['sep']['peserta']['noKartu']
                ]);
        return $created;
    }

    /**
     * Fungsi untuk membuat BpjsSep
     *
     * @param mixed $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param array $data          return object dari API BPJS CreateSEP
     *
     * @return object
     */
    public function createRencanaKontrol($idPendaftaran, array $data)
    {
        $created = BpjsRencanaKontrol::create(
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
     * Fungsi untuk membuat BpjsSep
     *
     * @param mixed $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param array $data          return object dari API BPJS CreateSEP
     *
     * @return object
     */
    public function updateRencanaKontrol($idPendaftaran, array $data)
    {
        $updated = BpjsRencanaKontrol::where(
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
     * Fungsi untuk membuat BpjsSep
     *
     * @param mixed $idRencanaKontrol menerima id pendaftaran dari log pendaftaran
     *
     * @return object
     */
    public function deleteRencanaKontrol($idRencanaKontrol)
    {
        $updated = BpjsRencanaKontrol::where('noSuratKontrol', $idRencanaKontrol)
            ->update(
                [
                    'status' => 'Tidak'
                ]
            );
        return $updated;
    }

    /**
     * Fungsi untuk menghapus BpjsSep
     *
     * @param mixed $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param mixed $noSep         menerima id pendaftaran dari log pendaftaran
     *
     * @return object
     */
    public function delete($idPendaftaran, $noSep)
    {
        $deleted = BpjsSep::where('log_pendaftaran_id', '=', $idPendaftaran)
            ->where('noSep', '=', $noSep)
            ->update(
                [
                    'status' => 'Tidak'
                ]
            );

        return $deleted;
    }
}

