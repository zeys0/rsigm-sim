<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateRujukanRequest;
use App\LogPendaftaran;
use App\LogRekamMedis;
use App\MasterTarif;
use App\MasterUnit;
use App\Repositories\LogPendaftaranRepository;
use App\Repositories\LogTindakanRepository;
use App\Repositories\RujukanRepository;
use App\Services\BillingService;
use App\Services\IgdService;
use App\Services\PendaftaranService;
use App\Services\RawatInapService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RujukanController extends Controller
{

    public function createRujukan(
        CreateRujukanRequest $request,
        IgdService $igdService,
        PendaftaranService $pendaftaranService,
        RujukanRepository $rujukanRepository,
        RawatInapService $rawatInapService,
        LogTindakanRepository $logTindakanRepository
    ) {
        DB::beginTransaction();
        try {
            switch ($request->unit_id) {
                case MasterUnit::IGD_ID:
                    $riwayatPasien = $igdService->createLogIgd
                    (
                        $request->log_pendaftaran_id,
                        $request->unit_id,
                        Auth::user()->id,
                        $request->pasien_id,
                        '',
                        $request->unit_id
                    );
                    break;
                case 18:
                    $riwayatPasien = $igdService->createLogIgd
                    (
                        $request->log_pendaftaran_id,
                        $request->unit_id,
                        Auth::user()->id,
                        $request->pasien_id,
                        '',
                        $request->unit_id
                    );
                    break;
                case MasterUnit::RADIOLOGI_ID:
                    $riwayatPasien = $pendaftaranService->createUnitLog(
                        $request->log_pendaftaran_id,
                        Auth::user()->id,
                        $request->pasien_id,
                        MasterUnit::RADIOLOGI_ID,
                        $request
                    );

                    for ($index = 0, $total = count($request->teknik_radiologi_id); $index < $total; $index++) {
                        $masterTarif = MasterTarif::where('tindakan_id', '=', $request->teknik_radiologi_id[$index])
                            ->where('tarif_jenis_id', '=', $request->rujukan_jenis_tarif_id)
                            ->with('masterTindakan')->with('jenisTarif')->first();

                        //menyamakan request pada logTindakanRepository
                        $tindakanInfo = $request->all();
                        unset($tindakanInfo['_token']);
                        unset($tindakanInfo['_method']);
                        $addInfo = array(
                            'jumlah' => 1,
                            'informasi_biaya_tindakan' => json_encode($masterTarif),
                            'biaya_tindakan' => $masterTarif->tarif_pembulatan,
                            'tindakan_id' => $request->teknik_radiologi_id[$index],
                            'keterangan_tindakan' => ''
                        );

                        $tindakanInfo = array_merge($tindakanInfo, $addInfo);
                        $tindakanInfo = json_decode(json_encode($tindakanInfo), FALSE);

                        $logTindakanRepository->simpanTindakan($tindakanInfo, 'Radiologi', 'log_radiologi', $riwayatPasien->log_id);
                    }
                    break;
                case MasterUnit::RAWAT_INAP:
                    $riwayatPasien = $rawatInapService->createRawatInap(
                        $request->log_pendaftaran_id,
                        Auth::user()->id,
                        $request->pasien_id,
                        MasterUnit::RAWAT_INAP,
                        $request
                    );

                    break;
                default:
                    $riwayatPasien = $pendaftaranService->createUnitLog(
                        $request->log_pendaftaran_id,
                        Auth::user()->id,
                        $request->pasien_id,
                        $request->unit_id,
                        $request
                    );
            }

            if (isset($riwayatPasien)) {
                $rujukanRepository->create(
                    $request->riwayat_pasien_asal_id,
                    $riwayatPasien->id,
                    Auth::user()->id,
                    $request->description
                );
            }

            DB::commit();
            $response   = array(
                'status'        => true,
                'message'       => 'Simpan Transaksi Sukses',
                'note'          => ''
            );
        } catch (\Exception $exception) {
            DB::rollback();
            $response = array(
                'status'        => false,
                'message'       => 'Simpan data gagal.',
                'note'          => $exception->getMessage(),
            );
        }

        return response()->json($response);
    }

    public function createRujukanLabDental(
        Request $request,
        RujukanRepository $rujukanRepository,
        LogPendaftaranRepository $logPendaftaranRepository,
        BillingService $billingService
        )
    {
        $validator = Validator::make(
            $request->all(),
            [
                'telp' => 'required',
                'handphone' => 'required',
                'master_form' => 'required',
                'description' => 'required',
                'estimasi' => 'required|numeric',
            ]
        );

        if ($validator->fails()) {
            return $response = [
                'status' => false,
                'message'   => json_encode($validator->getMessageBag()->first())
            ];
        }

        $cekLog = LogRekamMedis::where([
            ['log_pendaftaran_id', $request->log_pendaftaran_id],
            ['tipe', 'Lab Dental']
        ])->count();

        if ($cekLog > 0) {
            return $response = [
                'status' => false,
                'message'   => 'Data kunjungan ini sudah pernah dirujuk di Lab Dental'
            ];
        }
        try {
            DB::beginTransaction();

            $information    = array_filter($request->all());
            unset($information['_token']);
            unset($information['_method']);

            $logPendaftaranFrom = LogPendaftaran::where('id', $request->log_pendaftaran_id)->first();

            // TODO: Sudah ada pendaftaranRepository, seharusnya sudah terpusat pada 1 function saja
            $logPendaftaranCreated = LogPendaftaran::create(
                [
                    'nomor_pendaftaran'     => $logPendaftaranRepository->createNomorPendaftaran(),
                    'pasien_type'           => $logPendaftaranFrom->pasien_type,
                    'pasien_id'             => $request->pasien_id,
                    'nomor_rm'              => $logPendaftaranFrom->nomor_rm,
                    'datetime'              => date('Y-m-d H:i:s'),
                    'user_id'               => Auth::user()->id,
                    'instalasi_id'          => $request->instalasi_id,
                    'unit_id'               => $request->unit_id,
                    'information'           => '',
                    'dokter_eksternal_id'   => $request->dokter_eksternal_id,
                    'faskes_eksternal_id'   => $request->faskes_eksternal_id
                ]
            );
            $pendaftaranId = $logPendaftaranCreated->id;

            $rekamMedis = LogRekamMedis::create(
                [
                    'log_pendaftaran_id'=> $pendaftaranId,
                    'tipe'              => 'Lab Dental',
                    'tarif_jenis_id'    => $request->jenis_tarif_id,
                    'master_form'       => $request->master_form,
                    'tanggal_mulai'     => date('Y-m-d H:i:s', strtotime($request->tanggal_order)),
                    'tanggal_selesai'   => null,
                    'instalasi_id'      => $request->instalasi_id,
                    'unit_id'           => $request->unit_id,
                    'kamar_id'          => null,
                    'dokter_id'         => null,
                    'pasien_id'         => $request->pasien_id,
                    'keluhan_utama'     => null,
                    'information'       => json_encode($information),
                    'total'             => 0,
                    'status'            => 'Ready',
                    'user_id'           => Auth::user()->id,
                    'sort'              => 0,
                    'referensi_id'      => null,
                    'pasien'            => isset($request->nama) ? $request->nama : null,
                    'telepon'           => isset($request->telp) ? $request->telp : null,
                    'handphone'         => isset($request->handphone) ? $request->handphone : null,
                    'estimasi'          => isset($request->estimasi) ? $request->estimasi : null,
                    'tanggal_estimasi'  => date('Y-m-d H:i:s', strtotime($request->tanggal_selesai)),
                    'created_by'        => Auth::user()->name,
                    'updated_by'        => Auth::user()->name
                ]
            );

            $rujukan = $rujukanRepository->create(
                $request->riwayat_pasien_asal_id,
                $rekamMedis->id,
                Auth::user()->id,
                $request->description,
                'riwayat_pasien',
                'log_rekam_medis',
            );

            $billing = $billingService->createLogBilling($pendaftaranId, PendaftaranService::BILLING, $request->pasien_id, $logPendaftaranFrom->pasien_type);

            DB::commit();
            $response = array(
                'status'        => true,
                'message'       => 'Simpan data sukses.',
                'data'          => array(
                    'pendaftaran' => $logPendaftaranCreated,
                    'rekamMedis'  => $rekamMedis,
                    'rujukan'     => $rujukan,
                    'billing'     => $billing,
                ),
            );
        } catch (\Exception $exception) {
            DB::rollback();
            $response = array(
                'status' => false,
                'message' => 'Simpan data gagal.',
                'error' => $exception->getMessage()
            );
        }

        return response()->json($response);
    }
}
