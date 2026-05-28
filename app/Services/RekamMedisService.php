<?php

namespace App\Services;

use App\LogRekamMedis;
use App\Repositories\LogRekamMedisRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekamMedisService
{
    private $logRekamMedisRepository;

    public function __construct(LogRekamMedisRepository $logRekamMedisRepository)
    {
        $this->logRekamMedisRepository = $logRekamMedisRepository;
    }

    public function create(Request $request, int $pendaftaranId, string $logType, $unit, $pasienId, $status = 'Ready'): LogRekamMedis
    {
        $information = array_filter($request->all());
        unset($information['_token']);
        unset($information['_method']);

        $dokterDefault = null;
        if ($unit->id == 21) {
            $dokterDefault = Auth::user()->id;
        }

        return $this->logRekamMedisRepository->create([
            'log_pendaftaran_id' => $pendaftaranId,
            'tipe'               => $logType,
            'master_form'        => $unit->master_form,
            'instalasi_id'       => $unit->master_departemen->instalasi_id,
            'unit_id'            => $unit->id,
            'tanggal_mulai'      => isset($request->tanggal_mulai) ? $request->tanggal_mulai : null,
            'tanggal_selesai'    => isset($request->tanggal_selesai) ? $request->tanggal_selesai : null,
            'kamar_id'           => isset($request->kamar_id) ? $request->kamar_id : null,
            'dokter_id'          => isset($request->dokter_id) ? $request->dokter_id : $dokterDefault,
            'pasien_id'          => $pasienId,
            'keluhan_utama'      => '',
            'information'        => json_encode($information),
            'total'              => 0,
            'status'             => $status,
            'user_id'            => Auth::user()->id,
            'sort'               => 0,
            'referensi_id'       => null,
            'pasien'             => isset($request->nama) ? $request->nama : null,
            'telepon'            => isset($request->telp) ? $request->telp : null,
            'handphone'          => isset($request->handphone) ? $request->handphone : '',
            'estimasi'           => isset($request->estimasi) ? $request->estimasi : 0,
            'tanggal_estimasi'   => isset($request->tanggal_selesai) ? date('Y-m-d H:i:s', strtotime($request->tanggal_selesai)) : null,
            'created_by'         => Auth::user()->name,
            'updated_by'         => Auth::user()->name,
        ]);
    }
}
