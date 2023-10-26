<?php

namespace App\Repositories;

use App\Location;
use Illuminate\Http\Request;

class SatuSehatLocationRepository
{
    public function createLocation(
        $id,
        $name,
        $status,
        $description,
        $type,
        $reference
    ) {
        return Location::create(
            [
                'reference_id' => $id,
                'name' => $name,
                'status' => $status,
                'description' => $description,
                'code' => $type,
                'reference' => $reference,
            ]
        );
    }

    public function updateLocation(
        $id,
        $name,
        $status,
        $description,
        $type,
        $reference
    ) {
        return Location::where('reference_id', $id)
            ->update(
                [
                'name' => $name,
                'status' => $status,
                'description' => $description,
                'code' => $type,
                'reference' => $reference,
                ]
            );
    }
}
