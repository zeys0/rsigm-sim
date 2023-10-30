<?php

namespace App\Repositories;

use App\SatuSehatOrganisasi;
use Illuminate\Http\Request;

class SatuSehatOrganisasiRepository
{
    public function createOrganisasi(
        $name,
        $id_organisasi,
        $reference,
        $type,
        $status
    ) {
        return SatuSehatOrganisasi::create(
            [
                'nama' => $name,
                'organisasi_id' => $id_organisasi,
                'referensi_id' => $reference,
                'tipe' => $type,
                'status' => $status
            ]
        );
    }

    public function updateOrganisasi(
        $id,
        $name,
        $reference,
        $type,
        $status
    ) {
        return SatuSehatOrganisasi::where('id', $id)
            ->update(
                [
                    'nama' => $name,
                    'referensi_id' => $reference,
                    'tipe' => $type,
                    'status' => $status
                ]
            );
    }
}
