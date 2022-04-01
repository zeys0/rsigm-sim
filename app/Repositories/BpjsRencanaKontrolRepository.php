<?php

namespace App\Repositories;

use App\BpjsRencanaKontrol;

class BpjsRencanaKontrolRepository
{
    /**
     * Fungsi untuk menampilkan list data SEP Rencana Kontrol berdasarkan kondisi tertentu
     *
     * @param array $filter menerima id pendaftaran dari log pendaftaran
     * @param array $with   return object dari API BPJS CreateSEP
     *
     * @return object
     */
    public function find(array $filter, array $with = null)
    {
        return BpjsRencanaKontrol::where($filter)
            ->with($with)
            ->get();
    }

    /**
     * Fungsi untuk menampilkan data SEP Rencana Kontrol berdasarkan ID
     *
     * @param int   $id   menerima id rencana kontrol
     * @param array $with parameter untuk menampilkan data tambahan dari tabel yang terelasi
     *
     * @return object
     */
    public function findById(int $id, array $with = null)
    {
        return BpjsRencanaKontrol::where('id', '=', $id)
            ->with($with)
            ->first();
    }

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
    public function createSpri($idPendaftaran, array $data)
    {
        $created = BpjsRencanaKontrol::create(
            [
                'log_pendaftaran_id' => $idPendaftaran,
                'noSuratKontrol' => $data['data']['noSPRI'],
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
    public function update($idPendaftaran, array $data)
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
    public function delete($idRencanaKontrol)
    {
        $updated = BpjsRencanaKontrol::where('noSuratKontrol', $idRencanaKontrol)
            ->update(
                [
                    'status' => 'Tidak'
                ]
            );
        return $updated;
    }
}


