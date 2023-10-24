<?php

namespace App\Repositories;

use App\SatuSehatOrganisasi;
use Illuminate\Http\Request;

class SatuSehatOrganisasiRepository
{
    public function createOrganisasi(
        $name,
        $internalCode,
        $reference,
        $phone,
        $email,
        $website,
        $type
    ) {
        return SatuSehatOrganisasi::create(
            [
                'nama' => $name,
                'organisasi_id' => 'a21-231sa',
                'kode_internal' => $internalCode,
                'referensi_id' => $reference,
                'telepon' => $phone,
                'email' => $email,
                'website' => $website,
                'tipe' => $type,
            ]
        );
    }

    public function updateOrganisasi(
        $id,
        $name,
        $internalCode,
        $reference,
        $phone,
        $email,
        $website,
        $type
    ) {
        return SatuSehatOrganisasi::where('id', $id)
            ->update(
                [
                    'nama' => $name,
                    'organisasi_id' => 'a21-231sa',
                    'kode_internal' => $internalCode,
                    'referensi_id' => $reference,
                    'telepon' => $phone,
                    'email' => $email,
                    'website' => $website,
                    'tipe' => $type,
                ]
            );
    }
}
