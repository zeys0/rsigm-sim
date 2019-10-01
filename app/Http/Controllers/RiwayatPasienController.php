<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use DB;
use App\RiwayatPasien;
use Datatables;
// use Validator;

class RiwayatPasienController extends Controller
{

    public function __construct()
    {
        $this->app    = array(
            'title'         =>  'RSIGM Sultan Agung',
            'description'   =>  'RSIGM Sultan Agung',
            'keywords'      =>  'RSIGM Sultan Agung',
            'author'        =>  'RSIGM Sultan Agung'
        );
    }

    public function createRiwayatPasien($pendaftaran_id, $pasien_id, $nomor_rm, $type, $log, $log_id, $referensi)
    {
        DB::beginTransaction();
        try {
            $idRiwayatPasien  = RiwayatPasien::create(
                [
                    'log_pendaftaran_id'=>  $pendaftaran_id,
                    'pasien_id'         =>  $pasien_id,
                    'nomor_rm'          =>  $nomor_rm,
                    'log_type'          =>  $type,
                    'log_table'         =>  $log,
                    'log_id'            =>  $log_id,
                    'nomor_referensi'   =>  $referensi,
                    'datetime'          =>  date('Y-m-d H:i:s')
                ]
            )->id;

            DB::commit();
            // all good
            $response         = array(
                'status'          =>  true,
                'message'         =>  'Create data sukses.',
                'note'            =>  $idRiwayatPasien
            );
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            $response   =   array(
                'status'    =>  false,
                'message'   =>  'Create data gagal.',
                'note'      =>  $e->getMessage()
            );
        }

        return $response;
    }

    public function dataRiwayatPasien(Request $request)
    {
        $data   = RiwayatPasien::with('pasien')
            ->where('pasien_id', '=', $request->id);

        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a class="btn m-btn m-btn--hover-brand m-btn--icon' .
                        'm-btn--icon-only m-btn--pill btn-sm" data-kode="' . $data->id . '">
                                <i class="fa fa-pencil-alt"></i>
                            </a>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
