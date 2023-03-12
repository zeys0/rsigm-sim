<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

use App\LogPendaftaran;
use App\LogRekamMedis;

use App\MasterUnit;
use App\RiwayatPasien;
use App\LogFarmasi;
use App\LogTindakan;
use App\LogTindakanKaryawan;
use App\LogOdontogram;
use App\LogOdontogramDetail;
use App\Repositories\LogTindakanRepository;
use App\Repositories\RujukanRepository;
use App\Services\BillingService;
use App\Services\PendaftaranService;
use Carbon\Carbon;

use Datatables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LogRekamMedisController extends Controller
{
    // protected $igdService;

    // public function __construct(IgdService $igdService)
    // {
    //     parent::__construct();
    //     $this->igdService = $igdService;
    // }

    /**
     * Menampilkan detail data kunjungan pasien dalam setiap sekali pendaftaran
     *
     * @param  int $id nilai ini didapat dari tabel log_pendaftaran
     * @return \Illuminate\View\View
     */
    public function index(string $id)
    {
        $logPendaftaran = LogPendaftaran::where('id', '=', $id)->firstOrFail();
        // dd($logPendaftaran);
        return view('pages.rekamMedisDetail', compact('logPendaftaran'));
    }

    public function getFormOrder(Request $request)
    {
        $masterForm         = file_get_contents(base_path("etc/forms/" . $request->master_form . ".json"));
        $dataOrder          = json_decode($masterForm, true);
        $data['formOrder']  =$dataOrder['1. Form Order']['content'];
        return view('pages.formOrder', $data);
    }

    public function store(Request $request, BillingService $billingService)
    {
        DB::beginTransaction();
        try {
            $fulldate       = date('Y-m-d H:i:s');
            $idPasien       = !empty($request->pasien_id) ? $request->pasien_id : config('app.pasien_blank_id');
            $information    = array_filter($request->all());
            $result         = array();
            unset($information['_token']);
            unset($information['_method']);

            $logPendaftaranCreated = LogPendaftaran::create(
                [
                    'nomor_pendaftaran'     => $this->createNomorPendaftaran(),
                    'pasien_type'           => $request->pasien_type,
                    'pasien_id'             => $idPasien,
                    'nomor_rm'              => $request->nomor_rm,
                    'datetime'              => $fulldate,
                    'user_id'               => Auth::user()->id,
                    'instalasi_id'          => $request->instalasi_id,
                    'unit_id'               => $request->unit_id,
                    'information'           => '',
                    'dokter_eksternal_id'   => $request->dokter_eksternal_id,
                    'faskes_eksternal_id'   => $request->faskes_eksternal_id
                ]
            );
            $pendaftaranId = $logPendaftaranCreated->id;
            $result[]   = array(
                'pendaftaran' => $logPendaftaranCreated
            );

            // Create data rekam medis baru
            $logRekamMedisCreated = LogRekamMedis::create(
                [
                    'log_pendaftaran_id'=> $pendaftaranId,
                    'tipe'              => 'Lab Dental',
                    'master_form'       => $request->master_form,
                    'tanggal_mulai'     => $fulldate,
                    'tanggal_selesai'   => null,
                    'instalasi_id'      => $request->instalasi_id,
                    'unit_id'           => $request->unit_id,
                    'kamar_id'          => null,
                    'dokter_id'         => null,
                    'pasien_id'         => $idPasien,
                    'keluhan_utama'     => '',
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
                ]
            );

            $result[]   = array(
                'rekamMedis' => $logRekamMedisCreated
            );

            $billing = $billingService->createLogBilling($pendaftaranId, PendaftaranService::BILLING, $idPasien, $request->pasien_type);

            $result[]   = array(
                'billing' => $billing
            );

            DB::commit();
            $response = array(
                'status'        => true,
                'pendaftaranId' => $pendaftaranId,
                'message'       => 'Simpan data sukses.',
                'data'          => $result,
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

    public function show(int $id)
    {
        $data['logRekamMedis']  = LogRekamMedis::where('id', '=', $id)->firstOrFail();
        $masterForm             = file_get_contents(base_path("etc/forms/" . $data['logRekamMedis']->master_form . ".json"));
        $data['formRekamMedis'] = json_decode($masterForm, true);
        $data['information']    = json_decode($data['logRekamMedis']->information, true);
        $data['riwayatPasien']  = $data['logRekamMedis'];
        $data['finalisasi']     = $data['logRekamMedis'];
        return view('pages.formRekamMedis', $data);
    }

    public function update(Request $request, LogTindakanRepository $logTindakanRepository)
    {
        // Note : UnitID (6) adalah Lab. Dental dimana tidak ada DokterID
        if ((!isset($request->dokter_id) || $request->dokter_id == null) && $request->unit_id != 6) {
            $response = [
                'status'    => false,
                'message'   => 'Data Dokter tidak boleh kosong.',
                'note'      => ''
            ];
        } else {
            $information = array_filter($request->all());
            unset($information['_token']);
            unset($information['_method']);
            DB::beginTransaction();
            try {
                foreach ($information as $key => $value) {
                    if (is_object($information[$key])) {
                        $file = $request->file($key);
                        $keyname = substr($key, 0, strlen($key)-5);
                        $filename = $file->getClientOriginalName();
                        $file->move(base_path('/public/images/RekamMedisImages'), $filename);
                        unset($information[$key]);
                        unset($information[$keyname]);
                        $addNew = array($keyname => $filename);
                        $information = array_merge($information, $addNew);
                    }
                }

                $updateResult = LogRekamMedis::where('id', $request->rekam_medis_id)
                    ->update(
                        [
                            'dokter_id'     => $request->dokter_id,
                            'keluhan_utama' => $request->keluhan_utama,
                            'information'   => json_encode($information)
                        ]
                    );

                if (isset($request->finalize)) {
                    LogRekamMedis::where('id', $request->rekam_medis_id)
                    ->update(
                        [
                            'status'   => 'Done'
                        ]
                    );
                    if($request->unit_id == 6) {
                        LogRekamMedis::where('id', $request->rekam_medis_id)
                        ->update(
                            [
                                'tanggal_selesai'   => date('Y-m-d H:i:s')
                            ]
                        );
                    }
                }

                // Simpan Tindakan
                if (isset($request->tindakan_id) || isset($request->nama_tindakan) ) {
                    if (!isset($request->nama_tindakan)) { //Nama tindakan hanya ada di unit Lab Dental dengan custom tindakan
                        if ((empty($request->tenaga_medis_id) || empty($request->sebagai)) && $request->unit_id != 6) {
                            $response   = array(
                                'status'        => false,
                                'message'       => 'Mohon, masukan nama atau status tenaga medis',
                            );
                            return response()->json($response);
                        }

                        $createTindakan = $logTindakanRepository->simpanTindakan($request, 'Rekam Medis', 'log_rekam_medis', $request->rekam_medis_id);

                    } else {
                        $LogTindakanId = LogTindakan::create(
                            [
                                'log_type'          => 'Rekam Medis',
                                'log_table'         => 'log_rekam_medis',
                                'log_pendaftaran_id'=> $request->log_pendaftaran_id,
                                'log_id'            => $request->rekam_medis_id,
                                'pasien_id'         => $request->pasien_id,
                                'tindakan_id'       => $request->tindakan_id,
                                'tarif_jenis_id'    => 6,
                                'keterangan'        => $request->keterangan_tindakan,
                                'nama_tindakan'     => $request->nama_tindakan,
                                'nama_tarif_jenis'  => 'Tarif Dental',
                                'tarif'             => $request->biaya_tindakan,
                                'tarif_pembulatan'  => $request->biaya_tindakan,
                                'jumlah'            => $request->jumlah,
                                'total_tarif'       => $request->biaya_tindakan,
                                'user_id'           => Auth::user()->id
                            ]
                        )->id;

                        // simpan data total cost
                        $total_cost = LogTindakan::where('log_type', '=', 'Rekam Medis')->where('log_id', '=', $request->rekam_medis_id)->sum('total_tarif');
                        LogRekamMedis::where('id', '=', $request->rekam_medis_id)
                        ->update(
                            [
                                'total' => $total_cost
                            ]
                        );
                    }
                }

                //Simpan Odontogram
                if (isset($request->diagnosa_id)) {
                    $posisiGigi     = $request->posisi_gigi;
                    $diagnosaId     = $request->diagnosa_id;
                    $terapiId       = $request->terapi_id;

                    DB::delete(
                        "DELETE FROM log_odontogram_detail
                    WHERE log_odontogram_id IN (
                        SELECT id FROM log_odontogram
                        WHERE log_type='Rekam Medis'
                        AND log_id=$request->rekam_medis_id
                    );
                    "
                    );

                    $logOdontogram = LogOdontogram::where('log_type', '=', 'Rekam Medis')
                        ->where('log_id', '=', $request->rekam_medis_id)
                        ->where('keterangan', '=', 'Odontogram')
                        ->first();

                    if ($logOdontogram == null) {
                        $logOdontogramId = LogOdontogram::create(
                            [
                                'log_type'      => 'Rekam Medis',
                                'log_table'     => 'log_rekam_medis',
                                'log_id'        => $request->rekam_medis_id,
                                'keterangan'    => 'Odontogram',  // Odontogram atau Mukosa
                                'user_id'       => Auth::user()->id,
                                'pasien_id'     => $request->pasien_id
                            ]
                        )->id;
                    } else {
                        $logOdontogramId = $logOdontogram->id;
                    }

                    for ($i = 0; $i < count($diagnosaId); $i++) {
                        if ($diagnosaId[$i] <> null) {
                            LogOdontogramDetail::create(
                                [
                                    'log_odontogram_id'     => $logOdontogramId,
                                    'posisi_gigi'           => $posisiGigi[$i],
                                    'diagnosa_id'           => $diagnosaId[$i],
                                    'tindakan_id'           => $terapiId[$i]
                                ]
                            );
                        }
                    }
                }

                //Simpan Mukosa Mulut
                if (isset($request->keterangan_mukosa)) {
                    $mukosaNomor        = $request->mukosa_nomor;
                    $keteranganMukosa   = $request->keterangan_mukosa;

                    $logMukosa = LogOdontogram::where('log_type', '=', 'Rekam Medis')
                        ->where('log_id', '=', $request->rekam_medis_id)
                        ->where('keterangan', '=', 'Mukosa')
                        ->first();

                    if ($logMukosa == null) {
                        $logMukosaId = LogOdontogram::create(
                            [
                                'log_type'      => 'Rekam Medis',
                                'log_table'     => 'log_rekam_medis',
                                'log_id'        => $request->rekam_medis_id,
                                'keterangan'    => 'Mukosa',  //Odontogram atau Mukosa
                                'user_id'       => Auth::user()->id,
                                'pasien_id'     => $request->pasien_id
                            ]
                        )->id;
                    } else {
                        $logMukosaId = $logMukosa->id;
                    }

                    for ($i = 0; $i < count($keteranganMukosa); $i++) {
                        if ($keteranganMukosa[$i] <> null) {
                            LogOdontogramDetail::create(
                                [
                                    'log_odontogram_id'             => $logMukosaId,
                                    'posisi_gigi'                   => $mukosaNomor[$i],
                                    'keterangan_odontogram_detail'  => $keteranganMukosa[$i]
                                ]
                            );
                        }
                    }
                }

                // // Simpan data Resep Obat
                if (isset($request->id_obat)) {
                    $idObat             = $request->id_obat;
                    $namaObat           = $request->nama_obat;
                    $dosisObat          = $request->dosis_obat;
                    $jumlahObat         = $request->jumlah_obat;
                    $caraPemberianObat  = $request->cara_pemberian_obat;
                    $waktuPemberianObat = $request->waktu_pemberian_obat;
                    $hargaJualObat      = $request->harga_obat;

                    DB::delete(
                        "DELETE FROM log_resep_detail
                        WHERE log_resep_id IN (
                            SELECT id FROM log_resep
                            WHERE log_type='IGD'
                            AND log_id=$request->igd_id
                        );
                        "
                    );

                    $logResep = LogResep::where('log_type', '=', 'IGD')
                        ->where('log_id', '=', $request->igd_id)
                        ->where('log_table', '=', 'log_igd')
                        ->first('id');

                    if (isset($request->spesialis_dokterid)) {
                        $dokterId = $request->spesialis_dokterid;
                    } else {
                        $dokterId = LogIgd::where('log_pendaftaran_id', '=', $request->log_pendaftaran_id)->first()->dokter_id;
                    }

                    if ($logResep == null) {
                        $logResep = LogResep::create(
                            [
                                'log_type'      => 'IGD',
                                'log_table'     => 'log_igd',
                                'log_id'        => $request->igd_id,
                                'user_id'       => Auth::user()->id,
                                'dokter_id'     => $dokterId
                            ]
                        );

                        $logFarmasi = LogFarmasi::where('log_pendaftaran_id', $request->log_pendaftaran_id)
                            ->update(
                                ['log_resep_id' => $logResep->id]
                            );

                        // Insert Notification
                        if (!$this->notificationService->checkNotification($logResep['log_type'], $logResep['log_id'])) {
                            $logFarmasiId           = LogFarmasi::where('log_pendaftaran_id', $request->log_pendaftaran_id)->first();
                            $dataToNotif            = new stdClass();
                            $dataToNotif->log_type  = "Farmasi";
                            $dataToNotif->log_id    = $logFarmasiId->id;
                            $dataToNotif->log_table = 'log_farmasi';
                            $dataToNotif->title     = "IGD #$request->igd_id";
                            $dataToNotif->deskripsi = "Resep baru ditambahkan";
                            $dataToNotif->url       = "/pendaftaran/$request->log_pendaftaran_id";

                            $userFarmasi = User::where('users_groups_id', $this->notificationService::USER_GROUP_FARMASI)->get();

                            foreach ($userFarmasi as $farmasi) {
                                $dataToNotif->to_id = $farmasi->id;

                                $this->notificationService->insert($dataToNotif);
                            }
                        }
                    }

                    $logFarmasi = LogFarmasi::where('log_pendaftaran_id', $request->log_pendaftaran_id)->value('id');
                    DB::delete(
                        "DELETE FROM log_farmasi_detail
                        WHERE log_farmasi_id IN (
                            SELECT id FROM log_farmasi
                            WHERE id = '$logFarmasi'
                        );
                        "
                    );
                    for ($i=0; $i < count($idObat); $i++) {
                        if ($idObat[$i]<>null) {
                            if ($jumlahObat[$i] == 0) {
                                $response = [
                                    'status' => false,
                                    'message' => 'Jumlah obat tidak boleh sama dengan 0'
                                ];
                                return response()->json($response);
                            }
                            LogResepDetail::create(
                                [
                                    'log_resep_id'     => $logResep->id,
                                    'obat_id'          => $idObat[$i],
                                    'dosis'            => $dosisObat[$i],
                                    'jumlah'           => CustomHelpers::parseNumber($jumlahObat[$i]),
                                    'cara_pemberian'   => $caraPemberianObat[$i],
                                    'waktu_pemberian'  => $waktuPemberianObat[$i],
                                    'harga_jual'       => CustomHelpers::parseNumber($hargaJualObat[$i]),
                                    'nama_obat'        => $namaObat[$i]
                                ]
                            );

                            LogFarmasiDetail::create(
                                [
                                    'log_farmasi_id'   => $logFarmasi,
                                    'obat_id'          => $idObat[$i],
                                    'dosis'            => $dosisObat[$i],
                                    'jumlah'           => CustomHelpers::parseNumber($jumlahObat[$i]),
                                    'cara_pemberian'   => $caraPemberianObat[$i],
                                    'waktu_pemberian'  => $waktuPemberianObat[$i],
                                    'harga_jual'       => CustomHelpers::parseNumber($hargaJualObat[$i]),
                                    'nama_obat'        => $namaObat[$i]
                                ]
                            );
                        }
                    }

                    RiwayatPasien::where('log_pendaftaran_id', $request->log_pendaftaran_id)
                        ->where('log_type', '=', 'Farmasi')
                        ->update(
                            [
                                'total_cost' => array_sum($request->harga_obat)
                            ]
                        );
                }

                DB::commit();
                $response = array(
                    'status' => true,
                    'message' => 'Update data sukses.',
                    'note' => '',
                );
            } catch (\Exception $e) {
                DB::rollback();
                $response = array(
                    'status' => false,
                    'message' => 'Update data gagal.',
                    'note' => $e->getMessage(),
                );
            }
        }
        return response()->json($response);
    }

    public function destroy($id)
    {
        // Hapus data rekam medis
    }

    public function detailRekamMedis(string $id)
    {
        $data['logRekamMedis']  = LogRekamMedis::where('id', '=', $id)->firstOrFail();
        $masterForm             = file_get_contents(base_path("etc/forms/" . $data['logRekamMedis']->master_form . ".json"));
        $data['formRekamMedis'] = json_decode($masterForm, true);
        $data['information']    = json_decode($data['logRekamMedis']->information, true);
        $data['riwayatPasien']  = $data['logRekamMedis'];
        $data['finalisasi']     = $data['logRekamMedis'];
        return view('pages.formRekamMedis', $data);
    }

    public function kunjungan(Request $request)
    {
        return view('pages.dataKunjunganPasien');
    }

    public function kunjunganData(Request $request)
    {
        $tanggalAwal    = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggalAkhir   = date('Y-m-d', strtotime($request->tanggal_akhir));
        $pasienType     = $request->pasien_type;
        $dataPendaftaranPasien = LogPendaftaran::where(
            function ($query) use ($pasienType) {
                if ($pasienType != 'all') {
                    $query->where('pasien_type', $pasienType);
                }
            }
        )
            ->where(DB::raw('LEFT(datetime,10)'), '>=', $tanggalAwal )
            ->where(DB::raw('LEFT(datetime,10)'), '<=', $tanggalAkhir )
            ->with('pasien:id,pasien_type,nomor_rm,nama')
            ->with('master_instalasi:id,nama');

        return Datatables::of($dataPendaftaranPasien)
            ->addColumn(
                'tanggal_masuk',
                function ($dataPendaftaranPasien) {
                    return Carbon::parse($dataPendaftaranPasien->datetime)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'instalasi',
                function ($dataPendaftaranPasien) {
                    $resultList             = '<b><u>' . ($dataPendaftaranPasien->master_instalasi != null ? $dataPendaftaranPasien->master_instalasi->nama : "~") . '</u></b><br>';
                    foreach ($dataPendaftaranPasien->logRekamMedis as $riwayatPasienList) {
                        if ($riwayatPasienList->log_type <> 'Pendaftaran') {
                            if ($riwayatPasienList->log_status == 'Ready') {
                                $resultList .= '<i class="far fa-square" style="color: #e08907;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                            } else {
                                $resultList .= '<i class="fas fa-check-square" style="color: #0b690b;"></i> ' . $riwayatPasienList->master_unit->unit . '<br>';
                            }
                        }
                    }
                    return $resultList;
                }
            )
            ->addColumn(
                'action',
                function ($dataPendaftaranPasien) {
                    return  '<a class="btn btn-xs btn-round btn-success btn-trig" data-iddaftar= "' . $dataPendaftaranPasien->id . '">
                                <i class="la flaticon-search-2"></i>
                            </a>
                            <a class="btn btn-xs btn-round btn-info" href= "' . url('/logRekamMedis/' . $dataPendaftaranPasien->id ) . '" target="_blank">
                                <i class="fas fa-paper-plane"></i>
                            </a>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action', 'instalasi'])
            ->make(true);
    }

    protected function createNomorPendaftaran()
    {
        $defaultFormat = date('ymd-');
        $getLastNomorPendaftaran = DB::table('log_pendaftaran')->select(DB::raw('IFNULL(MAX(nomor_pendaftaran),0) as id_max'))
            ->where('nomor_pendaftaran', 'like', '%'.$defaultFormat.'%')
            ->first();
        $resultNewNomorPendaftaran = $defaultFormat.str_pad(((int) (substr($getLastNomorPendaftaran->id_max, -4)) + 1), 4, '0', STR_PAD_LEFT);

        return $resultNewNomorPendaftaran;
    }

    public function kunjunganPerUnit(String $id_unit)
    {
        $data['unit'] = MasterUnit::where('id', $id_unit)->first();
        return view('pages.dataKunjunganPerUnit', $data);
    }

    public function kunjunganDataPerUnit(Request $request)
    {
        // $data = LogRekamMedis::where('log_rekam_medis.unit_id', '=', $request->unit_id)
        //     ->with('pasien:id,pasien_type,nomor_rm,nama');
        $sintaxQuery =  "SELECT
                            log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
                            log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
                            log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.pasien_id,
                            IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama) AS nama_pasien,
                            IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm) AS no_rm,
                            IFNULL(master_faskes_eksternal.nama, master_unit.unit) AS poli_perujuk,
                            COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name) AS dokter_perujuk,
                            log_rekam_medis.status, log_rekam_medis.information, log_rekam_medis.tanggal_selesai, log_rekam_medis.log_pendaftaran_id
                        FROM log_rekam_medis
                            INNER JOIN log_pendaftaran ON log_pendaftaran.id=log_rekam_medis.log_pendaftaran_id
                            INNER JOIN master_unit ON master_unit.id=log_pendaftaran.unit_id
                            LEFT JOIN master_faskes_eksternal ON log_pendaftaran.faskes_eksternal_id=master_faskes_eksternal.id
                            LEFT JOIN master_dokter_eksternal ON log_pendaftaran.dokter_eksternal_id=master_dokter_eksternal.id
                            LEFT JOIN (log_klinik_integrasi lk INNER JOIN users u ON lk.supervisor_id = u.id)
                                ON log_pendaftaran.id = lk.log_pendaftaran_id
                            LEFT JOIN (log_spesialis ls INNER JOIN users u2 ON ls.dokter_id = u2.id)
                                ON log_pendaftaran.id = ls.log_pendaftaran_id
                            LEFT JOIN (log_igd li INNER JOIN users u3 ON li.dokter_id = u3.id)
                                ON log_pendaftaran.id = li.log_pendaftaran_id
                            LEFT JOIN pasien ON log_rekam_medis.pasien_id=pasien.id
                        WHERE
                            log_rekam_medis.unit_id = $request->unit_id
                            AND log_rekam_medis.status = 'Ready';";

        $data = DB::select($sintaxQuery);
        return Datatables::of($data)
            ->addColumn(
                'tanggal_masuk',
                function ($data) {
                    return Carbon::parse($data->tanggal_mulai)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'tanggal_selesai',
                function ($data) {

                    if (isset($data->tanggal_selesai)) {
                        return Carbon::parse($data->tanggal_selesai)->locale('id')->isoFormat('Do MMMM YYYY');
                    }
                }
            )
            ->addColumn(
                'indikator_mutu',
                function ($data) {
                    if (isset($data->tanggal_mulai) && isset($data->tanggal_selesai)) {
                        $tanggal_mulai = strtotime($data->tanggal_mulai);
                        $tanggal_selesai = strtotime($data->tanggal_selesai);
                        $datediff = $tanggal_selesai - $tanggal_mulai;

                        return round($datediff / (60 * 60 * 24));
                    }

                }
            )
            ->addColumn(
                'masuk',
                function ($data) {
                    $information = json_decode($data->information, true);

                    if (isset($information['pengerjaan_tanggal_order'])) {
                        return $information['pengerjaan_tanggal_order'];
                    }
                }
            )
            ->addColumn(
                'jadi',
                function ($data) {
                    $information = json_decode($data->information, true);

                    if (isset($information['pengerjaan_eks_tanggal_selesai'])) {
                        return $information['pengerjaan_eks_tanggal_selesai'];
                    }
                }
            )
            ->addColumn(
                'vita',
                function ($data) {
                    $information = json_decode($data->information, true);

                    if (isset($information['vita'])) {
                        return $information['vita'];
                    }
                }
            )
            ->addColumn(
                'prosesing',
                function ($data) {
                    $tindakan = LogTindakan::where('log_pendaftaran_id', '=', $data->log_pendaftaran_id)->get();

                    $tindakan_array = [];
                    foreach ($tindakan as $t ) {
                        array_push($tindakan_array, $t->nama_tindakan);
                    }

                    return implode(', ', $tindakan_array);
                }
            )
            ->addColumn(
                'keterangan',
                function ($data) {
                    $information = json_decode($data->information, true);

                    if (isset($information['type_of_work_deskripsi_singkat'])) {
                        return $information['type_of_work_deskripsi_singkat'];
                    } else {
                        return '';
                    }
                }
            )
            ->addColumn(
                'elemen_gigi',
                function ($data) {
                    $information = json_decode($data->information, true);

                    $elemen_gigi_array = [];
                    for ($i = 1; $i <= 37; $i+=1) {
                        if (isset($information['ld_gigi_' . $i])) {
                            array_push($elemen_gigi_array, $i);
                        }
                    }

                    return implode(', ', $elemen_gigi_array);
                }
            )
            ->addColumn(
                'harga',
                function ($data) {
                    $tindakan = LogTindakan::where('log_pendaftaran_id', '=', $data->log_pendaftaran_id)->get();

                    $harga = 0;
                    foreach ($tindakan as $t ) {
                        $harga += $t->total_tarif;
                    }

                    return "Rp " . number_format($harga, 0, ', ', '.');
                }
            )
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a class="btn btn-xs btn-round btn-success" href= "' . url('/logRekamMedis/unit/detail/' . $data->id ) . '" target="_blank">
                                <i class="la flaticon-search-2"></i>
                            </a>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }

    public function reportDataPerUnit(Request $request)
    {
        $data = $this->getDataReport($request);
        return Datatables::of($data)
            ->addColumn(
                'tanggal_masuk',
                function ($data) {
                    return Carbon::parse($data->tanggal_mulai)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'action',
                function ($data) {
                    return  '<a class="btn btn-xs btn-round btn-success" href= "' . url('/logRekamMedis/unit/detail/' . $data->id ) . '" target="_blank">
                                <i class="la flaticon-search-2"></i>
                            </a>';
                }
            )
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }

    public function exportToExcel(Request $request)
    {
        $sintaxQuery =  "SELECT
        log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
        log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
        log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.pasien_id,
        IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama) AS nama_pasien,
        IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm) AS no_rm,
        IFNULL(master_faskes_eksternal.nama, master_unit.unit) AS poli_perujuk,
        COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name) AS dokter_perujuk,
        log_rekam_medis.status, log_rekam_medis.information, log_rekam_medis.tanggal_selesai, log_rekam_medis.log_pendaftaran_id
    FROM log_rekam_medis
        INNER JOIN log_pendaftaran ON log_pendaftaran.id=log_rekam_medis.log_pendaftaran_id
        INNER JOIN master_unit ON master_unit.id=log_pendaftaran.unit_id
        LEFT JOIN master_faskes_eksternal ON log_pendaftaran.faskes_eksternal_id=master_faskes_eksternal.id
        LEFT JOIN master_dokter_eksternal ON log_pendaftaran.dokter_eksternal_id=master_dokter_eksternal.id
        LEFT JOIN (log_klinik_integrasi lk INNER JOIN users u ON lk.supervisor_id = u.id)
            ON log_pendaftaran.id = lk.log_pendaftaran_id
        LEFT JOIN (log_spesialis ls INNER JOIN users u2 ON ls.dokter_id = u2.id)
            ON log_pendaftaran.id = ls.log_pendaftaran_id
        LEFT JOIN (log_igd li INNER JOIN users u3 ON li.dokter_id = u3.id)
            ON log_pendaftaran.id = li.log_pendaftaran_id
        LEFT JOIN pasien ON log_rekam_medis.pasien_id=pasien.id
    WHERE
        log_rekam_medis.unit_id = 6
        AND log_rekam_medis.status = 'Ready';";

        $data = DB::select($sintaxQuery);

        // var_dump($data)

        $template       = 'template_laporan_lab_dental.xlsx';
        $filename       = 'Laporan_Lab_Dental_' . date('YmdHis') . '.xlsx';
        // $data->request  = $request;

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', 'Laporan Oral Screening');
        $sheet->setCellValue('C12', Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));


        $setStyle = [
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'right' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'left' => [
                    'borderStyle' => Border::BORDER_THIN
                ],

            ],
            'font' => [
                'size' => '11px'
            ]
        ];

        $number = 1;
        foreach ($data as $content) {
            $row = 14 + $number;
            $sheet->setCellValue('A' . $row, $number)->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('B' . $row, $content->dokter_perujuk)->getStyle('B' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('C' . $row, $content->nama_pasien)->getStyle('C' . $row)->getAlignment()->setHorizontal('center');

            $tindakan = LogTindakan::where('log_pendaftaran_id', '=', $content->log_pendaftaran_id)->get();
            $tindakan_array = [];
            foreach ($tindakan as $t ) {
                array_push($tindakan_array, $t->nama_tindakan);
            }
            $tindakan = implode(', ', $tindakan_array);
            $sheet->setCellValue('D' . $row, $tindakan)->getStyle('D' . $row)->getAlignment()->setHorizontal('center');

            $information_json = json_decode($content->information, true);

            if (isset($information_json['type_of_work_deskripsi_singkat'])) {
                $deskripsi = $information_json['type_of_work_deskripsi_singkat'];
            } else {
                $deskripsi = '';
            }
            $sheet->setCellValue('E' . $row, $deskripsi)->getStyle('E' . $row)->getAlignment()->setHorizontal('center');

            if (isset($information_json['vita'])) {
                $warna = $information_json['vita'];
            } else {
                $warna = '';
            }
            $sheet->setCellValue('F' . $row, $warna)->getStyle('F' . $row)->getAlignment()->setHorizontal('center');

            $elemen_gigi_array = [];
            for ($i = 1; $i <= 37; $i+=1) {
                if (isset($information_json['ld_gigi_' . $i])) {
                    array_push($elemen_gigi_array, $i);
                }
            }
            $elemen_gigi = implode(', ', $elemen_gigi_array);
            $sheet->setCellValue('G' . $row, $elemen_gigi)->getStyle('G' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('H' . $row, $content->no_rm)->getStyle('H' . $row)->getAlignment()->setHorizontal('center');

            if (isset($information_json['pengerjaan_tanggal_order'])) {
                $masuk = $information_json['pengerjaan_tanggal_order'];
            } else {
                $masuk = '';
            }
            $sheet->setCellValue('I' . $row, $masuk)->getStyle('I' . $row)->getAlignment()->setHorizontal('center');

            if (isset($information_json['pengerjaan_eks_tanggal_selesai'])) {
                $jadi = $information_json['pengerjaan_eks_tanggal_selesai'];
            } else {
                $jadi = '';
            }
            $sheet->setCellValue('J' . $row, $jadi)->getStyle('J' . $row)->getAlignment()->setHorizontal('center');

            if (isset($content->tanggal_mulai) && isset($content->tanggal_selesai)) {
                $tanggal_mulai = strtotime($content->tanggal_mulai);
                $tanggal_selesai = strtotime($content->tanggal_selesai);
                $datediff = $tanggal_selesai - $tanggal_mulai;

                $indikator_mutu = round($datediff / (60 * 60 * 24));
            } else {
                $indikator_mutu = '';
            }
            $sheet->setCellValue('K' . $row, $indikator_mutu)->getStyle('K' . $row)->getAlignment()->setHorizontal('center');

            $tindakan = LogTindakan::where('log_pendaftaran_id', '=', $content->log_pendaftaran_id)->get();

            $harga = 0;
            foreach ($tindakan as $t ) {
                $harga += $t->total_tarif;
            }
            if ($harga != 0) {
                $harga = "Rp " . number_format($harga, 0, ', ', '.');
            } else {
                $harga = '';
            }
            $sheet->setCellValue('L' . $row, $harga)->getStyle('L' . $row)->getAlignment()->setHorizontal('center');

            $sheet->getStyle('A' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('C' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('D' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('E' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('F' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('G' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('H' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('I' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('J' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('K' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('L' . $row)->applyFromArray($setStyle);
            $number++;
        }

        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function showUnit(int $id)
    {
        $data['logRekamMedis']  = LogRekamMedis::where('id', '=', $id)->firstOrFail();
        $masterForm             = file_get_contents(base_path("etc/forms/" . $data['logRekamMedis']->master_form . ".json"));
        $data['formRekamMedis'] = json_decode( $masterForm, true);
        $data['information']    = json_decode( $data['logRekamMedis']->information, true);
        $data['riwayatPasien']  = $data['logRekamMedis'];
        $data['finalisasi']     = $data['logRekamMedis'];
        return view('pages.rekamMedisDetailPerUnit', $data);
    }

    public function getDataReport($request, $id_unit) {
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $sintaxQuery =  "SELECT
                            log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
                            log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
                            log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.pasien_id,
                            IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama) AS nama_pasien,
                            IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm) AS no_rm,
                            IFNULL(master_faskes_eksternal.nama, master_unit.unit) AS poli_perujuk,
                            COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name) AS dokter_perujuk,
                            log_rekam_medis.status, log_rekam_medis.information, log_rekam_medis.tanggal_selesai, log_rekam_medis.log_pendaftaran_id
                        FROM log_rekam_medis
                            INNER JOIN log_pendaftaran ON log_pendaftaran.id=log_rekam_medis.log_pendaftaran_id
                            INNER JOIN master_unit ON master_unit.id=log_pendaftaran.unit_id
                            LEFT JOIN master_faskes_eksternal ON log_pendaftaran.faskes_eksternal_id=master_faskes_eksternal.id
                            LEFT JOIN master_dokter_eksternal ON log_pendaftaran.dokter_eksternal_id=master_dokter_eksternal.id
                            LEFT JOIN (log_klinik_integrasi lk INNER JOIN users u ON lk.supervisor_id = u.id)
                                ON log_pendaftaran.id = lk.log_pendaftaran_id
                            LEFT JOIN (log_spesialis ls INNER JOIN users u2 ON ls.dokter_id = u2.id)
                                ON log_pendaftaran.id = ls.log_pendaftaran_id
                            LEFT JOIN (log_igd li INNER JOIN users u3 ON li.dokter_id = u3.id)
                                ON log_pendaftaran.id = li.log_pendaftaran_id
                            LEFT JOIN pasien ON log_rekam_medis.pasien_id=pasien.id
                        WHERE
                            log_rekam_medis.unit_id = $id_unit
                            AND log_rekam_medis.status = 'Ready';";

        return DB::select($sintaxQuery);
    }
}
