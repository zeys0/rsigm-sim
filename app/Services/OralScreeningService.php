<?php

namespace App\Services;

use App\LogOralScreening;
use App\LogOdontogram;
use App\LogOdontogramDetail;
use App\Models\LogType;
use App\Models\StatusTransaksi;
use App\Repositories\LogOralScreeningRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Repositories\LogTindakanRepository;
use Illuminate\Http\Request;
use Auth;
use DB;

class OralScreeningService
{
    protected $riwayatPasienRepository;
    protected $logOralScreeningRepository;
    protected $logTindakanRepository;

    public function __construct(RiwayatPasienRepository $riwayatPasienRepository, LogOralScreeningRepository $logOralScreeningRepository, LogTindakanRepository $logTindakanRepository)
    {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->logOralScreeningRepository = $logOralScreeningRepository;
        $this->logTindakanRepository = $logTindakanRepository;
    }

    /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     * @param $referensi
     */
    public function createOralScreening(int $pendaftaranId, int $userId, int $pasienId, String $tipePasien, ?int $unitId, $information = '[]')
    {
        try {
            // FIX UnitId untuk OralScreening = 2
            $logId = LogOralScreening::create(
                [
                    'log_pendaftaran_id'    => $pendaftaranId,
                    'tipe_pasien'           => $tipePasien,
                    'datetime'              => date('Y-m-d H:i:s'),
                    'user_id'               => $userId,
                    'pasien_id'             => $pasienId,
                    'information'           => $information,
                    'status'                => StatusTransaksi::READY,
                ]
            );
            $logId = (isset($logId->id)) ? $logId->id : null;

            //Find Last Odontogram Result First before create New LogOdontogram
            $LastOdontogram = LogOdontogram::where('pasien_id', '=', $pasienId)
                ->where('keterangan', '=', 'Odontogram')
                ->orderBy('id', 'DESC')
                ->first();

            $logOdontogramId = LogOdontogram::create(
                [
                    'log_type'      => 'Oral Screening',
                    'log_table'     => 'log_oral_screening',
                    'log_id'        => $logId,
                    'keterangan'    => 'Odontogram',                      //Odontogram atau Mukosa
                    'user_id'       => Auth::user()->id,
                    'pasien_id'     => $pasienId
                ]
            );
            $logOdontogramId = (isset($logOdontogramId->id)) ? $logOdontogramId->id : null;

            if ($LastOdontogram) {
                foreach ($LastOdontogram->odontogram_detail as $LastOdontogramDetail) {
                    LogOdontogramDetail::create(
                        [
                            'log_odontogram_id'     => $logOdontogramId,
                            'posisi_gigi'           => $LastOdontogramDetail->posisi_gigi,
                            'diagnosa_id'           => $LastOdontogramDetail->diagnosa_id
                        ]
                    );
                }
            }

            $logMukosaId = LogOdontogram::create(
                [
                    'log_type'      => 'Oral Screening',
                    'log_table'     => 'log_oral_screening',
                    'log_id'        => $logId,
                    'keterangan'    => 'Mukosa',                      //Odontogram atau Mukosa
                    'user_id'       => Auth::user()->id,
                    'pasien_id'     => $pasienId
                ]
            );
            $logMukosaId = (isset($logMukosaId->id)) ? $logMukosaId->id : null;

            return  $this->riwayatPasienRepository->create(
                $pendaftaranId,
                2,
                $pasienId,
                '',
                LogType::ORAL_SCREENING,
                'log_oral_screening',
                $logId,
                ''
            );
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getLine() . '--' . $e->getMessage()
            ]);
        }
    }

    /**
     * @param Request $request
     */
    public function update(Request $request)
    {
        $information = array_filter($request->all());
        unset($information['_token']);
        unset($information['_method']);

        $errorBag = $this->validateRequiredField($information);
        if (count($errorBag) > 0) {
            if (count($errorBag) == 1) {
                $errorMessage = "Yang terhormat DPJP / Perawat kolom " . $errorBag[0]['label'] . " wajib diisi";
            } else {
                $errors = $errorBag;
                $lastError = array_pop($errors);
                $errorMessage = "Yang terhormat DPJP / Perawat kolom " . implode(", ", array_column($errors, 'label')) . " dan " . $lastError['label'] . " wajib diisi";
            }
            return $response = [
                'status'        => false,
                'errors'        => $errorBag,
                'message'       => $errorMessage,
            ];
        }

        $this->logOralScreeningRepository->update(
            $request->oral_screening_id,
            json_encode($information),
            isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY
        );

        $logOralScreeningId = $request->oral_screening_id;

        if (isset($request->finalize)) {
            DB::update(
                "UPDATE riwayat_pasien SET log_status='Done'
                WHERE log_type='Oral Screening' AND log_table='log_oral_screening' AND log_id=$logOralScreeningId;"
            );
        }

        // Simpan Tindakan
        if (isset($request->tindakan_id) && $request->biaya_tindakan>0) {
            if (empty($request->tenaga_medis_id) || empty($request->sebagai)) {
                $response   = array(
                    'status'        => false,
                    'message'       => 'Mohon, masukan nama atau status tenaga medis',
                );
                return response()->json($response);
            }
            $logTindakanRepository = new LogTindakanRepository;
            $logTindakanRepository->simpanTindakan($request, 'Oral Screening', 'log_oral_screening', $request->oral_screening_id);
        }

        if (isset($request->diagnosa_id)) {
            $posisiGigi     = $request->posisi_gigi;
            $diagnosaId     = $request->diagnosa_id;

            DB::delete(
                "DELETE FROM log_odontogram_detail
                WHERE log_odontogram_id IN (
                    SELECT id FROM log_odontogram
                    WHERE log_type='Oral Screening'
                    AND log_id=$logOralScreeningId
                    AND keterangan='Odontogram'
                );
                "
            );

            $logOdontogram = LogOdontogram::where('log_type', '=', 'Oral Screening')
                ->where('log_id', '=', $logOralScreeningId)
                ->where('keterangan', '=', 'Odontogram')
                ->first();

            for ($i = 0; $i < count($diagnosaId); $i++) {
                if ($diagnosaId[$i] <> null) {
                    LogOdontogramDetail::create(
                        [
                            'log_odontogram_id'     => $logOdontogram->id,
                            'posisi_gigi'           => $posisiGigi[$i],
                            'diagnosa_id'           => $diagnosaId[$i]
                        ]
                    );
                }
            }
        }

        if (isset($request->keterangan_mukosa)) {
            $mukosaNomor        = $request->mukosa_nomor;
            $keteranganMukosa   = $request->keterangan_mukosa;
            $isDbn              = $request->is_dbn; // Dalam Batas Normal

            DB::delete(
                "DELETE FROM log_odontogram_detail
                WHERE log_odontogram_id IN (
                    SELECT id FROM log_odontogram
                    WHERE log_type='Oral Screening'
                    AND log_id=$logOralScreeningId
                    AND keterangan='Mukosa'
                );
                "
            );

            $logMukosa = LogOdontogram::where('log_type', '=', 'Oral Screening')
                ->where('log_id', '=', $logOralScreeningId)
                ->where('keterangan', '=', 'Mukosa')
                ->first();

            if ($logMukosa == null) {
                $logMukosaId = LogOdontogram::create(
                    [
                        'log_type'      => 'Oral Screening',
                        'log_table'     => 'log_oral_screening',
                        'log_id'        => $request->oral_screening_id,
                        'keterangan'    => 'Mukosa',
                        'user_id'       => Auth::user()->id,
                        'pasien_id'     => $request->pasien_id
                    ]
                )->id;
            } else {
                $logMukosaId = $logMukosa->id;
            }

            for ($i = 0; $i < count($keteranganMukosa); $i++) {
                if ($isDbn[$i] == null) {
                    $response   = array(
                        'status'        => false,
                        'message'       => 'Yang terhormat DPJP / Perawat kolom pertanyaan apakah dalam batas normal wajib diisi',
                    );
                    return $response;
                }
                if ($keteranganMukosa[$i] <> null) {
                    LogOdontogramDetail::create(
                        [
                            'log_odontogram_id'             => $logMukosaId,
                            'posisi_gigi'                   => $mukosaNomor[$i],
                            'keterangan_odontogram_detail'  => $keteranganMukosa[$i],
                            'is_dbn'                        => $isDbn[$i]
                        ]
                    );
                }
            }
        }

        $response   = array(
            'status'        => true,
            'message'       => 'Update data sukses',
        );

        return $response;
    }

    public function cetakOralScreening($id)
    {
        return LogOralScreening::where('id', $id)->with('pasien')->first();
    }

    public function validateRequiredField(array $data)
    {
        $emptyField = [];
        if (empty($data['dokter_id'])) {
            array_push($emptyField, [
                'name' => 'dokter_id',
                'label' => 'Nama Dokter'
            ]);
        }
        if (empty($data['perawat_id'])) {
            array_push($emptyField, [
                'name' => 'perawat_id',
                'label' => 'Nama Perawat'
            ]);
        }
        if (empty($data['keluhan_utama'])) {
            array_push($emptyField, [
                'name'=> 'keluhan_utama',
                'label'=> 'Keluhan Utama'
            ]);
        }
        if (empty($data['riwayat_kesehatan'])) {
            array_push($emptyField, [
                'name' => 'riwayat_kesehatan',
                'label' => 'Riwayat Kesehatan'
            ]);
        }
        return $emptyField;
    }
}
