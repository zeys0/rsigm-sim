<?php

namespace App\Services;

use App\Models\StatusTransaksi;
use App\Repositories\LogSpesialisRepository;
use Illuminate\Http\Request;

class SpesialisService
{
    protected $logSpesialisRepository;

    public function __construct(LogSpesialisRepository $logSpesialisRepository)
    {
        $this->logSpesialisRepository = $logSpesialisRepository;
    }

    /**
     * Update data log Spesialis.
     *
     * @param \Illuminate\Http\Request $request
     */
    public function update(Request $request)
    {
        $spesialisId = $request->spesialis_id;
        $information = array_filter($request->all());

        unset($information['_token']);
        unset($information['_method']);
        unset($information['spesialis_id']);

        $this->logSpesialisRepository->update(
            $spesialisId,
            json_encode($information),
            $request->dokter_id,
            isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY,
        );
    }
}
