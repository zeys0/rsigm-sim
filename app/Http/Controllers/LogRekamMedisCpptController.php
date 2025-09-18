<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogRekamMedisCppt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Repositories\IcdRepository;

class LogRekamMedisCpptController extends Controller
{
    protected $icdRepository;

    public function __construct(IcdRepository $icdRepository)
    {
        $this->icdRepository = $icdRepository;
    }

    public function index(string $id)
    {
        $data = LogRekamMedisCppt::where('id', $id)
            ->with('logIcd9')
            ->with('logIcd10')
            ->first();
        if ($data != null) {
            $response = array(
                'status'        => true,
                'message'       => 'Sukses.',
                'data'          => $data,
            );
        } else {
            $response = array(
                'status'        => true,
                'message'       => 'Data tidak ditemukan.',
                'data'          => $data,
            );
        }

        return response()->json($response);
    }

    public function store(Request $request)
    {
        try {
            $fulldate       = date('Y-m-d H:i:s');
            $information    = array_filter($request->all());
            unset($information['_token']);
            unset($information['_method']);

            $created = LogRekamMedisCppt::create(
                [
                    'log_pendaftaran_id' => $request->log_pendaftaran_id,
                    'log_rekam_medis_id' => $request->log_rekam_medis_id,
                    'user_id' => Auth::user()->id,
                    'dokter_id' => $request->dokter_id,
                    'tipe' => $request->tipe,
                    'datetime' => $fulldate,
                    'information' => json_encode($information)
                ]
            );

            if (isset($request->icd9id) || isset($request->icd10id)) {
                $this->icdRepository->saveLogIcd($request, $created->id);
            }

            $response = array(
                'status'        => true,
                'message'       => 'Simpan data sukses.',
                'data'          => $created,
            );
        } catch (\Exception $exception) {
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.',
                'error' => $exception->getMessage()
            );
        }

        return response()->json($response);
    }

    public function show(int $id)
    {
        $data = LogRekamMedisCppt::where('id', $id)
            ->with('logIcd9')
            ->with('logIcd10')
            ->first();
        if ($data != null) {
            $response = array(
                'status'        => true,
                'message'       => 'Sukses.',
                'data'          => $data,
            );
        } else {
            $response = array(
                'status'        => true,
                'message'       => 'Data tidak ditemukan.',
                'data'          => $data,
            );
        }

        return response()->json($response);
    }

    public function update()
    {

    }

    public function destroy(Request $request, $id)
    {

        $resultDelete = LogRekamMedisCppt::where('id', '=', $id)->delete();

        if ($resultDelete) {
            $response   = array(
                'status'    => true,
                'message'   => 'Hapus data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Hapus data gagal.'
            );
        }

        return response()->json($response);
    }
}
