<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogRekamMedisCppt;
use Illuminate\Support\Facades\Auth;

class LogRekamMedisCpptController extends Controller
{
    protected $logSpesialisRepository;
    protected $logTindakanRepository;
    protected $notificationService;
    protected $odontogramService;
    protected $icdRepository;
    protected $logKontrolService;
    protected $resepService;

    public function __construct()
    {
        //
    }

    public function index(string $id)
    {
        //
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
