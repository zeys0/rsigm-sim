<?php

namespace App\Repositories;

use App\BpjsRujukan;

class BpjsRujukanRepository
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
        return BpjsRujukan::where($filter)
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
        return BpjsRujukan::where('id', '=', $id)
            ->with($with)
            ->first();
    }

    /**
     * Fungsi untuk membuat BpjsSep
     *
     * @param mixed $idPendaftaran menerima id pendaftaran dari log pendaftaran
     * @param mixed $noSep         menerima noSep dari request
     * @param array $data          return object dari API BPJS CreateSEP
     *
     * @return object
     */
    public function create($idPendaftaran, $noSep, array $data)
    {
        // dd($data);
        $created = BpjsRujukan::create(
            [
                'log_pendaftaran_id'    => $idPendaftaran,
                'noRujukan'             => $data['response']['data']['rujukan']['noRujukan'],
                'noSep'                 => $noSep,
                'namaPeserta'           => $data['response']['data']['rujukan']['peserta']['nama'],
                'noKartuPeserta'        => $data['response']['data']['rujukan']['peserta']['noKartu'],
                'noMrPeserta'           => $data['response']['data']['rujukan']['peserta']['noMr'],
                'tglRujukan'            => $data['response']['data']['rujukan']['tglRujukan'],
                'tglRencanaKunjungan'   => $data['response']['data']['rujukan']['tglRencanaKunjungan'],
                'tglBerlakuKunjungan'   => $data['response']['data']['rujukan']['tglBerlakuKunjungan'],
                'kodeTujuanRujukan'     => $data['response']['data']['rujukan']['tujuanRujukan']['kode'],
                'namaTujuanRujukan'     => $data['response']['data']['rujukan']['tujuanRujukan']['nama'],
                'kodePoliTujuan'        => $data['response']['data']['rujukan']['poliTujuan']['kode'],
                'namaPoliTujuan'        => $data['response']['data']['rujukan']['poliTujuan']['nama'],
                'kodeDiagnosa'          => $data['response']['data']['rujukan']['diagnosa']['kode'],
                'namaDiagnosa'          => $data['response']['data']['rujukan']['diagnosa']['nama'],
                'response'              => json_encode($data),
                'status'                => 'Aktif'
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
        BpjsRujukan::where(
            [
                ['log_pendaftaran_id', $idPendaftaran],
                ['noRujukan', $data['data']['rujukan']['noRujukan']]
            ]
        )
        ->update(
            [
                'tglRujukan'            => $data['data']['rujukan']['tglRujukan'],
                'tglRencanaKunjungan'   => $data['data']['rujukan']['tglRencanaKunjungan'],
                'kodeTujuanRujukan'     => $data['data']['rujukan']['ppkDirujuk'],
                'namaTujuanRujukan'     => $data['data']['rujukan']['namaPpkDirujuk'],
                'kodePoliTujuan'        => $data['data']['rujukan']['poliRujukan'],
                'namaPoliTujuan'        => $data['data']['rujukan']['namaPoliRujukan'],
                'kodeDiagnosa'          => $data['data']['rujukan']['diagRujukan'],
                'namaDiagnosa'          => $data['data']['rujukan']['namaDiagRujukan'],
                'response'              => json_encode($data),
            ]
        );
        return $data;
    }

    /**
     * Fungsi untuk membuat BpjsSep
     *
     * @param mixed $id nomor rujukan yang akan dihapus
     *
     * @return object
     */
    public function delete($id, $data)
    {
        $delete = BpjsRujukan::where('noRujukan', $id)
            ->update(
                [
                    'status' => 'Tidak'
                ]
            );

        return $data;
    }
}


