<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

use App\Pasien;
use App\LogIgd;
use App\MasterInstalasi;
use App\Karyawan;

use DB;
use Datatables;

class IgdController extends Controller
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

    public function index()
    {
        $data['app']    = $this->app;
        return view('pages.igd.transaction_igd', $data);
    }

    public function formIgd(Request $request)
    {
        $data['dataIgd']     = LogIgd::where('id', '=', $request->id)->first();
        $data['information'] = json_decode($data['dataIgd']->information);
        $data['form'] = [
            '1. Data Pasien' => [
                'type' => 'normal',
                'content' => [
                    [
                        [
                            'type' => 'input',
                            'label' => 'Nomor RM',
                            'name' => 'nomor_rm',
                            'value' => $data['dataIgd']->pasien->nomor_rm,
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'Nama Pasien',
                            'name' => 'nama',
                            'value' => $data['dataIgd']->pasien->nama,
                            'readonly' => true,
                        ], [
                            'type' => 'textarea',
                            'label' => 'Alamat Lengkap',
                            'name' => 'nomor_rm',
                            'value' => $data['dataIgd']->pasien->alamat,
                            'readonly' => true,
                        ], [
                            'type' => 'selects.agama',
                            'label' => 'Agama',
                            'name' => 'agama',
                            'value' => $data['dataIgd']->pasien->agama,
                            'readonly' => true,
                        ], [
                            'type' => 'radios.golongan_darah',
                            'label' => 'Golongan Darah',
                            'name' => 'golongan_darah',
                            'value' => $data['dataIgd']->pasien->golongan_darah,
                            'readonly' => true,
                        ], [
                            'type' => 'inputs.date',
                            'label' => 'Tanggal Lahir',
                            'name' => 'tanggal_lahir',
                            'value' => $data['dataIgd']->pasien->tanggal_lahir,
                            'readonly' => true,
                        ], [
                            'type' => 'radios.kelamin',
                            'label' => 'Jenis Kelamin',
                            'name' => 'kelamin',
                            'value' => $data['dataIgd']->pasien->kelamin,
                            'readonly' => true,
                        ]
                    ], [
                        [
                            'type' => 'radios.status_pernikahan',
                            'label' => 'Status Pernikahan',
                            'name' => 'status_pernikahan',
                            'value' => $data['dataIgd']->pasien->status_pernikahan,
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'Pekerjaan',
                            'name' => 'pekerjaan',
                            'value' => $data['dataIgd']->pasien->pekerjaan,
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'Telepon',
                            'name' => 'telp',
                            'value' => $data['dataIgd']->pasien->telp,
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'KTP',
                            'name' => 'ktp',
                            'value' => $data['dataIgd']->pasien->ktp,
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'SIM',
                            'name' => 'sim',
                            'value' => $data['dataIgd']->pasien->sim,
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'Passport',
                            'name' => 'passport',
                            'value' => $data['dataIgd']->pasien->passport,
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'Alergi',
                            'name' => 'alergi',
                            'value' => $data['dataIgd']->pasien->alergi,
                            'readonly' => true,
                        ]
                    ]
                ],
            ],
            '2. Keluhan Utama' => [
                'type' => 'normal',
                'content' => [
                    [
                        [
                            'type' => 'textarea',
                            'label' => 'Keluhan Utama',
                            'name' => 'keluhan_utama',
                            'value' => $data['dataIgd']->keluhan_utama,
                        ]
                    ]
                ],
            ],
            '3. Riwayat Penyakit' => [
                'type' => 'normal',
                'content' => [
                    [
                        [
                            'type' => 'checkboxes.riwayat_penyakit',
                            'label' => 'Riwayat Penyakit',
                            'value' => $data['information'],
                        ]
                    ]
                ],
            ],
            '4. Pemeriksaan' => [
                'type' => 'section',
                'content' => [
                    [
                        'section' => 'UMUM',
                        'content' => [
                            [
                                [
                                    'type' => 'column_title',
                                    'label' => 'TRIAGE I - EMERGENCY'
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Tensi',
                                    'name' => 'pemeriksaan_umum_1_tensi',
                                    'value' => $data['information']->pemeriksaan_umum_1_tensi,
                                    'unit' => 'mmgh',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Nade',
                                    'name' => 'pemeriksaan_umum_1_nadi',
                                    'value' => $data['information']->pemeriksaan_umum_1_nadi,
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'RR',
                                    'name' => 'pemeriksaan_umum_1_rr',
                                    'value' => $data['information']->pemeriksaan_umum_1_rr,
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Suhu',
                                    'name' => 'pemeriksaan_umum_1_suhu',
                                    'value' => $data['information']->pemeriksaan_umum_1_suhu,
                                    'unit' => '°C',
                                ],
                            ],
                            [
                                [
                                    'type' => 'column_title',
                                    'label' => 'TRIAGE II - URGENTS'
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Tensi',
                                    'name' => 'pemeriksaan_umum_2_tensi',
                                    'value' => $data['information']->pemeriksaan_umum_2_tensi,
                                    'unit' => 'mmgh',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Nade',
                                    'name' => 'pemeriksaan_umum_2_nadi',
                                    'value' => $data['information']->pemeriksaan_umum_2_nadi,
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'RR',
                                    'name' => 'pemeriksaan_umum_2_rr',
                                    'value' => $data['information']->pemeriksaan_umum_2_rr,
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Suhu',
                                    'name' => 'pemeriksaan_umum_2_suhu',
                                    'value' => $data['information']->pemeriksaan_umum_2_suhu,
                                    'unit' => '°C',
                                ],
                            ],
                            [
                                [
                                    'type' => 'column_title',
                                    'label' => 'TRIAGE III - ROUTINE CARE'
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Tensi',
                                    'name' => 'pemeriksaan_umum_3_tensi',
                                    'value' => $data['information']->pemeriksaan_umum_3_tensi,
                                    'unit' => 'mmgh',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Nade',
                                    'name' => 'pemeriksaan_umum_3_nadi',
                                    'value' => $data['information']->pemeriksaan_umum_3_nadi,
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'RR',
                                    'name' => 'pemeriksaan_umum_3_rr',
                                    'value' => $data['information']->pemeriksaan_umum_3_rr,
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Suhu',
                                    'name' => 'pemeriksaan_umum_3_suhu',
                                    'value' => $data['information']->pemeriksaan_umum_3_suhu,
                                    'unit' => '°C',
                                ],
                            ],
                        ],
                    ], [
                        'section' => 'EXTRA ORAL',
                        'content' => [
                            [
                                [
                                    'type' => 'column_title',
                                    'label' => 'TRIAGE I - EMERGENCY'
                                ], [
                                    'type' => 'checkbox',
                                    'value' => $data['information'],
                                    'options' => [
                                      ['name' => 'pemeriksaan_extra_oral_1_laserasih_fasial', 'label' => 'Laserasih fasial'],
                                      ['name' => 'pemeriksaan_extra_oral_1_laserasih_pembengkakan', 'label' => 'Pembengkakan'],
                                      ['name' => 'pemeriksaan_extra_oral_1_laserasih_pendarahan', 'label' => 'Pendarahan'],
                                      ['name' => 'pemeriksaan_extra_oral_1_laserasih_trimus', 'label' => 'Trimus >1 jari'],
                                    ],
                                ],
                            ],
                            [
                                [
                                    'type' => 'column_title',
                                    'label' => 'TRIAGE II - URGENTS'
                                ], [
                                    'type' => 'checkbox',
                                    'value' => $data['information'],
                                    'options' => [
                                      ['name' => 'pemeriksaan_extra_oral_1_laserasih_fasial', 'label' => 'Laserasih fasial'],
                                      ['name' => 'pemeriksaan_extra_oral_1_laserasih_pembengkakan', 'label' => 'Pembengkakan'],
                                    ],
                                ],
                            ],
                            [
                                [
                                    'type' => 'column_title',
                                    'label' => 'TRIAGE III - ROUTINE CARE'
                                ], [
                                    'type' => 'checkbox',
                                    'value' => $data['information'],
                                    'options' => [
                                      ['name' => 'pemeriksaan_extra_oral_3_tak', 'label' => 'TAK'],
                                    ],
                                ],
                            ],
                        ],
                    ], [
                        'section' => 'INTRA ORAL',
                        'content' => [
                            [
                                [
                                    'type' => 'column_title',
                                    'label' => 'TRIAGE I - EMERGENCY'
                                ], [
                                    'type' => 'checkbox',
                                    'value' => $data['information'],
                                    'options' => [
                                      ['name' => 'pemeriksaan_intra_oral_1_luxasi_gigi', 'label' => 'Luxasi gigi'],
                                      ['name' => 'pemeriksaan_intra_oral_1_pupul_terbuka', 'label' => 'Pupil Terbuka'],
                                      ['name' => 'pemeriksaan_intra_oral_1_pendarahan', 'label' => 'Pendarahan'],
                                      ['name' => 'pemeriksaan_intra_oral_1_trimus', 'label' => 'Trimus >1 jari'],
                                      ['name' => 'pemeriksaan_intra_oral_1_lainnya', 'label' => 'Lainnya'],
                                    ],
                                    'checkboxEtcName' => 'pemeriksaan_intra_oral_1_lainnya_desc'
                                ],
                            ],
                            [
                                [
                                    'type' => 'column_title',
                                    'label' => 'TRIAGE II - URGENTS'
                                ],
                            ],
                            [
                                [
                                    'type' => 'column_title',
                                    'label' => 'TRIAGE III - ROUTINE CARE'
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            '5. Skala Nyeri' => [
                'type' => 'normal',
                'content' => [
                    [
                        [
                            'type' => 'radio',
                            'label' => 'Apakah merasa nyeri?',
                            'name' => 'skala_nyeri_terasa',
                            'value' => $data['information']->skala_nyeri_terasa,
                            'options' => [
                                ['value' => 'Ya'],
                                ['value' => 'Tidak'],
                            ]
                        ], [
                            'type' => 'input',
                            'label' => 'Tingkat Nyeri (1 s/d 10)',
                            'placeholder' => 'Tingkat Nyeri',
                            'name' => 'skala_nyeri_angka',
                            'value' => $data['information']->skala_nyeri_angka,
                        ], [
                            'type' => 'input',
                            'label' => 'Lokasi',
                            'name' => 'skala_nyeri_lokasi',
                            'value' => $data['information']->skala_nyeri_lokasi,
                        ], [
                            'type' => 'input',
                            'label' => 'Durasi',
                            'name' => 'skala_nyeri_durasi',
                            'value' => $data['information']->skala_nyeri_durasi,
                        ], [
                            'type' => 'input',
                            'label' => 'Frekuensi',
                            'name' => 'skala_nyeri_frekuensi',
                            'value' => $data['information']->skala_nyeri_frekuensi,
                        ]
                    ]
                ],
            ],
            '6. Skala Psikologi' => [
                'type' => 'normal',
                'content' => [
                    [
                        [
                            'type' => 'checkboxes.psikologi',
                            'label' => 'Psikologi',
                            'value' => $data['information'],
                        ]
                    ]
                    ],
            ],
            '7. Resiko Jatuh' => [
                'type' => 'normal',
                'content' => [
                    [
                        [
                            'type' => 'radios.resiko_jatuh',
                            'label' => 'Resiko Jatuh',
                            'name' => 'resiko_jatuh',
                            'value' => $data['information']->resiko_jatuh,
                        ], [
                            'type' => 'input',
                            'label' => 'Alergi',
                            'name' => 'resiko_jatuh_alergi',
                            'value' => $data['information']->resiko_jatuh_alergi,
                        ], [
                            'type' => 'input',
                            'label' => 'Tinggi Badan',
                            'name' => 'resiko_jatuh_tinggi_badan',
                            'value' => $data['information']->resiko_jatuh_tinggi_badan,
                        ], [
                            'type' => 'input',
                            'label' => 'Berat Badan',
                            'name' => 'resiko_jatuh_berat_badan',
                            'value' => $data['information']->resiko_jatuh_berat_badan,
                        ]
                    ]
                ],
            ],
            '8. Status Lokalis' => [
                'type' => 'normal',
                'content' => [
                    [
                        [
                            'type' => 'textarea',
                            'label' => 'Tinggi Badan',
                            'name' => 'status_lokalis_diagnosa',
                            'value' => $data['information']->status_lokalis_rencana_bekerja,
                        ], [
                            'type' => 'textarea',
                            'label' => 'Berat Badan',
                            'name' => 'status_lokalis_rencana_bekerja',
                            'value' => $data['information']->status_lokalis_rencana_bekerja,
                        ]
                    ]
                ],
            ],
            '9. Evaluasi' => [
                'type' => 'normal',
                'content' => [
                    [
                        [
                            'type' => 'textarea',
                            'label' => 'Evaluasi',
                            'name' => 'evaluasi_hasil',
                            'value' => $data['information']->evaluasi_hasil,
                        ]
                    ]
                ],
            ],
        ];
        return view('pages.igd.form_igd', $data);
    }

    public function dataIgd(Request $request)
    {
        $data   = LogIgd::where(
            DB::raw('LEFT(datetime,10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($request->tanggal_awal)
            )
        )
            ->where(
                DB::raw('LEFT(datetime,10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($request->tanggal_akhir)
                )
            )
            ->with('pasien');

        return Datatables::of($data)
            ->addColumn(
                'nama_dokter',
                function ($data) {
                    if ($data->dokter != null) {
                        return $data->dokter->nama;
                    }
                }
            )
            ->addColumn(
                'action',
                function ($data) {
                    return  '<button id="btn-edit" class="btn btn-xs btn-round btn-success" data-kode="' . $data->id . '">
                                <i class="la flaticon-search-2"></i>
                            </button>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function createIgd($pendaftaran_id, $igd_type, $user_id, $pasien_id, $keluhan)
    {
        DB::beginTransaction();
        try {
            $information = array(
                'riwayat_penyakit_tidak_ada'                        => '',
                'riwayat_penyakit_hipertensi'                       => '',
                'riwayat_penyakit_jantung'                          => '',
                'riwayat_penyakit_paruparu'                         => '',
                'riwayat_penyakit_ginjal'                           => '',
                'riwayat_penyakit_lainnya'                          => '',
                'riwayat_penyakit_lainnya_desc'                     => '',
                'pemeriksaan_umum_1_tensi'                          => '',
                'pemeriksaan_umum_1_nadi'                           => '',
                'pemeriksaan_umum_1_rr'                             => '',
                'pemeriksaan_umum_1_suhu'                           => '',
                'pemeriksaan_umum_2_tensi'                          => '',
                'pemeriksaan_umum_2_nadi'                           => '',
                'pemeriksaan_umum_2_rr'                             => '',
                'pemeriksaan_umum_2_suhu'                           => '',
                'pemeriksaan_umum_3_tensi'                          => '',
                'pemeriksaan_umum_3_nadi'                           => '',
                'pemeriksaan_umum_3_rr'                             => '',
                'pemeriksaan_umum_3_suhu'                           => '',
                'pemeriksaan_extra_oral_1_laserasih_fasial'         => '',
                'pemeriksaan_extra_oral_1_laserasih_pembengkakan'   => '',
                'pemeriksaan_extra_oral_1_laserasih_pendarahan'     => '',
                'pemeriksaan_extra_oral_1_laserasih_trimus'         => '',
                'pemeriksaan_extra_oral_2_laserasih_fasial'         => '',
                'pemeriksaan_extra_oral_2_laserasih_pembengkakan'   => '',
                'pemeriksaan_extra_oral_3_tak'                      => '',
                'pemeriksaan_intra_oral_1_luxasi_gigi'              => '',
                'pemeriksaan_intra_oral_1_pupul_terbuka'            => '',
                'pemeriksaan_intra_oral_1_pendarahan'               => '',
                'pemeriksaan_intra_oral_1_trimus'                   => '',
                'pemeriksaan_intra_oral_1_lainnya'                  => '',
                'pemeriksaan_intra_oral_1_lainnya_desc'             => '',
                'pemeriksaan_intra_oral_2_luxasi_gigi'              => '',
                'pemeriksaan_intra_oral_2_pupil_terbuka'            => '',
                'pemeriksaan_intra_oral_2_pendarahan'               => '',
                'pemeriksaan_intra_oral_2_trauma'                   => '',
                'pemeriksaan_intra_oral_2_lainnya'                  => '',
                'pemeriksaan_intra_oral_2_lainnya_desc'             => '',
                'pemeriksaan_intra_oral_3_karies'                   => '',
                'pemeriksaan_intra_oral_3_trauma'                   => '',
                'pemeriksaan_intra_oral_3_pendarahan'               => '',
                'pemeriksaan_intra_oral_3_lainnya'                  => '',
                'pemeriksaan_intra_oral_3_lainnya_desc'             => '',
                'skala_nyeri_terasa'                                => '',
                'skala_nyeri_angka'                                 => '',
                'skala_nyeri_desc'                                  => '',
                'skala_nyeri_lokasi'                                => '',
                'skala_nyeri_durasi'                                => '',
                'skala_nyeri_frekuensi'                             => '',
                'skala_psikologi_marah'                             => '',
                'skala_psikologi_cemas'                             => '',
                'skala_psikologi_gelisah'                           => '',
                'skala_psikologi_takut'                             => '',
                'skala_psikologi_tidak_masalah'                     => '',
                'skala_psikologi_bunuh_diri'                        => '',
                'skala_psikologi_depresi'                           => '',
                'skala_psikologi_lainnya'                           => '',
                'skala_psikologi_lainnya_desc'                      => '',
                'resiko_jatuh'                                      => '',
                'resiko_jatuh_alergi'                               => '',
                'resiko_jatuh_tinggi_badan'                         => '',
                'resiko_jatuh_berat_badan'                          => '',
                'status_lokalis_diagnosa'                           => '',
                'status_lokalis_rencana_bekerja'                    => '',
                'evaluasi_hasil'                                    => ''
            );

            $idIgd  = LogIgd::create(
                [
                    'log_pendaftaran_id'    =>  $pendaftaran_id,
                    'igd_type'              =>  $igd_type,
                    'datetime'              =>  date('Y-m-d H:i:s'),
                    'user_id'               =>  $user_id,
                    'pasien_id'             =>  $pasien_id,
                    'keluhan_utama'         =>  $keluhan,
                    'information'           =>  json_encode($information),
                    'status_igd'            =>  'Ready'
                ]
            )->id;

            DB::commit();
            // all good
            // $response         = array(
            //     'status'          =>  true,
            //     'message'         =>  'Tambah Data IGD Sukses',
            //     'note'            =>  $idIgd
            // );
            $response = 'Tambah Data IGD Sukses';
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            // $response   =   array(
            //     'status'    =>  false,
            //     'message'   =>  'Tambah Data IGD Gagal',
            //     'note'      =>  $e->getMessage()
            // );
            $response = 'Tambah Data IGD Gagal Karena' . '$e->getMessage()';
        }

        return redirect('igd')->with('info', $response);
    }

    public function updateIgd(Request $request)
    {
        DB::beginTransaction();
        try {
            $information = array(
                'riwayat_penyakit_tidak_ada'                        => (!empty($request->riwayat_penyakit_tidak_ada)       ? $request->riwayat_penyakit_tidak_ada          : 'off'),
                'riwayat_penyakit_hipertensi'                       => (!empty($request->riwayat_penyakit_hipertensi)      ? $request->riwayat_penyakit_hipertensi         : 'off'),
                'riwayat_penyakit_jantung'                          => (!empty($request->riwayat_penyakit_jantung)         ? $request->riwayat_penyakit_jantung            : 'off'),
                'riwayat_penyakit_paruparu'                         => (!empty($request->riwayat_penyakit_paruparu)        ? $request->riwayat_penyakit_paruparu           : 'off'),
                'riwayat_penyakit_ginjal'                           => (!empty($request->riwayat_penyakit_ginjal)          ? $request->riwayat_penyakit_ginjal             : 'off'),
                'riwayat_penyakit_lainnya'                          => (!empty($request->riwayat_penyakit_lainnya)         ? $request->riwayat_penyakit_lainnya            : 'off'),
                'riwayat_penyakit_lainnya_desc'                     => (!empty($request->riwayat_penyakit_lainnya_desc)    ? $request->riwayat_penyakit_lainnya_desc       : ''),
                'pemeriksaan_umum_1_tensi'                          => (!empty($request->pemeriksaan_umum_1_tensi)         ? $request->pemeriksaan_umum_1_tensi            : 0),
                'pemeriksaan_umum_1_nadi'                           => (!empty($request->pemeriksaan_umum_1_nadi)          ? $request->pemeriksaan_umum_1_nadi             : 0),
                'pemeriksaan_umum_1_rr'                             => (!empty($request->pemeriksaan_umum_1_rr)            ? $request->pemeriksaan_umum_1_rr               : 0),
                'pemeriksaan_umum_1_suhu'                           => (!empty($request->pemeriksaan_umum_1_suhu)          ? $request->pemeriksaan_umum_1_suhu             : 0),
                'pemeriksaan_umum_2_tensi'                          => (!empty($request->pemeriksaan_umum_2_tensi)         ? $request->pemeriksaan_umum_2_tensi            : 0),
                'pemeriksaan_umum_2_nadi'                           => (!empty($request->pemeriksaan_umum_2_nadi)          ? $request->pemeriksaan_umum_2_nadi             : 0),
                'pemeriksaan_umum_2_rr'                             => (!empty($request->pemeriksaan_umum_2_rr)            ? $request->pemeriksaan_umum_2_rr               : 0),
                'pemeriksaan_umum_2_suhu'                           => (!empty($request->pemeriksaan_umum_2_suhu)          ? $request->pemeriksaan_umum_2_suhu             : 0),
                'pemeriksaan_umum_3_tensi'                          => (!empty($request->pemeriksaan_umum_3_tensi)         ? $request->pemeriksaan_umum_3_tensi            : 0),
                'pemeriksaan_umum_3_nadi'                           => (!empty($request->pemeriksaan_umum_3_nadi)          ? $request->pemeriksaan_umum_3_nadi             : 0),
                'pemeriksaan_umum_3_rr'                             => (!empty($request->pemeriksaan_umum_3_rr)            ? $request->pemeriksaan_umum_3_rr               : 0),
                'pemeriksaan_umum_3_suhu'                           => (!empty($request->pemeriksaan_umum_3_suhu)          ? $request->pemeriksaan_umum_3_suhu             : 0),
                'pemeriksaan_extra_oral_1_laserasih_fasial'         => (!empty($request->pemeriksaan_extra_oral_1_laserasih_fasial)            ? $request->pemeriksaan_extra_oral_1_laserasih_fasial           : 'off'),
                'pemeriksaan_extra_oral_1_laserasih_pembengkakan'   => (!empty($request->pemeriksaan_extra_oral_1_laserasih_pembengkakan)      ? $request->pemeriksaan_extra_oral_1_laserasih_pembengkakan     : 'off'),
                'pemeriksaan_extra_oral_1_laserasih_pendarahan'     => (!empty($request->pemeriksaan_extra_oral_1_laserasih_pendarahan)        ? $request->pemeriksaan_extra_oral_1_laserasih_pendarahan       : 'off'),
                'pemeriksaan_extra_oral_1_laserasih_trimus'         => (!empty($request->pemeriksaan_extra_oral_1_laserasih_trimus)            ? $request->pemeriksaan_extra_oral_1_laserasih_trimus           : 'off'),
                'pemeriksaan_extra_oral_2_laserasih_fasial'         => (!empty($request->pemeriksaan_extra_oral_2_laserasih_fasial)            ? $request->pemeriksaan_extra_oral_2_laserasih_fasial           : 'off'),
                'pemeriksaan_extra_oral_2_laserasih_pembengkakan'   => (!empty($request->pemeriksaan_extra_oral_2_laserasih_pembengkakan)      ? $request->pemeriksaan_extra_oral_2_laserasih_pembengkakan     : 'off'),
                'pemeriksaan_extra_oral_3_tak'                      => (!empty($request->pemeriksaan_extra_oral_3_tak)                         ? $request->pemeriksaan_extra_oral_3_tak                        : 'off'),
                'pemeriksaan_intra_oral_1_luxasi_gigi'              => (!empty($request->pemeriksaan_intra_oral_1_luxasi_gigi)                 ? $request->pemeriksaan_intra_oral_1_luxasi_gigi                : 'off'),
                'pemeriksaan_intra_oral_1_pupul_terbuka'            => (!empty($request->pemeriksaan_intra_oral_1_pupul_terbuka)               ? $request->pemeriksaan_intra_oral_1_pupul_terbuka              : 'off'),
                'pemeriksaan_intra_oral_1_pendarahan'               => (!empty($request->pemeriksaan_intra_oral_1_pendarahan)                  ? $request->pemeriksaan_intra_oral_1_pendarahan                 : 'off'),
                'pemeriksaan_intra_oral_1_trimus'                   => (!empty($request->pemeriksaan_intra_oral_1_trimus)                      ? $request->pemeriksaan_intra_oral_1_trimus                     : 'off'),
                'pemeriksaan_intra_oral_1_lainnya'                  => (!empty($request->pemeriksaan_intra_oral_1_lainnya)                     ? $request->pemeriksaan_intra_oral_1_lainnya                    : 'off'),
                'pemeriksaan_intra_oral_1_lainnya_desc'             => (!empty($request->pemeriksaan_intra_oral_1_lainnya_desc)                ? $request->pemeriksaan_intra_oral_1_lainnya_desc               : ''),
                'pemeriksaan_intra_oral_2_luxasi_gigi'              => (!empty($request->pemeriksaan_intra_oral_2_luxasi_gigi)                 ? $request->pemeriksaan_intra_oral_2_luxasi_gigi                : 'off'),
                'pemeriksaan_intra_oral_2_pupil_terbuka'            => (!empty($request->pemeriksaan_intra_oral_2_pupil_terbuka)               ? $request->pemeriksaan_intra_oral_2_pupil_terbuka              : 'off'),
                'pemeriksaan_intra_oral_2_pendarahan'               => (!empty($request->pemeriksaan_intra_oral_2_pendarahan)                  ? $request->pemeriksaan_intra_oral_2_pendarahan                 : 'off'),
                'pemeriksaan_intra_oral_2_trauma'                   => (!empty($request->pemeriksaan_intra_oral_2_trauma)                      ? $request->pemeriksaan_intra_oral_2_trauma                     : 'off'),
                'pemeriksaan_intra_oral_2_lainnya'                  => (!empty($request->pemeriksaan_intra_oral_2_lainnya)                     ? $request->pemeriksaan_intra_oral_2_lainnya                    : 'off'),
                'pemeriksaan_intra_oral_2_lainnya_desc'             => (!empty($request->pemeriksaan_intra_oral_2_lainnya_desc)                ? $request->pemeriksaan_intra_oral_2_lainnya_desc               : ''),
                'pemeriksaan_intra_oral_3_karies'                   => (!empty($request->pemeriksaan_intra_oral_3_karies)                      ? $request->pemeriksaan_intra_oral_3_karies                     : 'off'),
                'pemeriksaan_intra_oral_3_trauma'                   => (!empty($request->pemeriksaan_intra_oral_3_trauma)                      ? $request->pemeriksaan_intra_oral_3_trauma                     : 'off'),
                'pemeriksaan_intra_oral_3_pendarahan'               => (!empty($request->pemeriksaan_intra_oral_3_pendarahan)                  ? $request->pemeriksaan_intra_oral_3_pendarahan                 : 'off'),
                'pemeriksaan_intra_oral_3_lainnya'                  => (!empty($request->pemeriksaan_intra_oral_3_lainnya)                     ? $request->pemeriksaan_intra_oral_3_lainnya                    : 'off'),
                'pemeriksaan_intra_oral_3_lainnya_desc'             => (!empty($request->pemeriksaan_intra_oral_3_lainnya_desc)                ? $request->pemeriksaan_intra_oral_3_lainnya_desc               : ''),
                'skala_nyeri_terasa'                                => (!empty($request->skala_nyeri_terasa)                                   ? $request->skala_nyeri_terasa                                  : 'Tidak'),
                'skala_nyeri_angka'                                 => (!empty($request->skala_nyeri_angka)                                    ? $request->skala_nyeri_angka                                   : 0),
                'skala_nyeri_desc'                                  => (!empty($request->skala_nyeri_desc)                                     ? $request->skala_nyeri_desc                                    : ''),
                'skala_nyeri_lokasi'                                => (!empty($request->skala_nyeri_lokasi)                                   ? $request->skala_nyeri_lokasi                                  : ''),
                'skala_nyeri_durasi'                                => (!empty($request->skala_nyeri_durasi)                                   ? $request->skala_nyeri_durasi                                  : ''),
                'skala_nyeri_frekuensi'                             => (!empty($request->skala_nyeri_frekuensi)                                ? $request->skala_nyeri_frekuensi                               : ''),
                'skala_psikologi_marah'                             => (!empty($request->skala_psikologi_marah)                                ? $request->skala_psikologi_marah                               : 'off'),
                'skala_psikologi_cemas'                             => (!empty($request->skala_psikologi_cemas)                                ? $request->skala_psikologi_cemas                               : 'off'),
                'skala_psikologi_gelisah'                           => (!empty($request->skala_psikologi_gelisah)                              ? $request->skala_psikologi_gelisah                             : 'off'),
                'skala_psikologi_takut'                             => (!empty($request->skala_psikologi_takut)                                ? $request->skala_psikologi_takut                               : 'off'),
                'skala_psikologi_tidak_masalah'                     => (!empty($request->skala_psikologi_tidak_masalah)                        ? $request->skala_psikologi_tidak_masalah                       : 'off'),
                'skala_psikologi_bunuh_diri'                        => (!empty($request->skala_psikologi_bunuh_diri)                           ? $request->skala_psikologi_bunuh_diri                          : 'off'),
                'skala_psikologi_depresi'                           => (!empty($request->skala_psikologi_depresi)                              ? $request->skala_psikologi_depresi                             : 'off'),
                'skala_psikologi_lainnya'                           => (!empty($request->skala_psikologi_lainnya)                              ? $request->skala_psikologi_lainnya                             : 'off'),
                'skala_psikologi_lainnya_desc'                      => (!empty($request->skala_psikologi_lainnya_desc)                         ? $request->skala_psikologi_lainnya_desc                        : ''),
                'resiko_jatuh'                                      => (!empty($request->resiko_jatuh)                                         ? $request->resiko_jatuh                                        : 'Rendah'),
                'resiko_jatuh_alergi'                               => (!empty($request->resiko_jatuh_alergi)                                  ? $request->resiko_jatuh_alergi                                 : ''),
                'resiko_jatuh_tinggi_badan'                         => (!empty($request->resiko_jatuh_tinggi_badan)                            ? $request->resiko_jatuh_tinggi_badan                           : 0),
                'resiko_jatuh_berat_badan'                          => (!empty($request->resiko_jatuh_berat_badan)                             ? $request->resiko_jatuh_berat_badan                            : 0),
                'status_lokalis_diagnosa'                           => (!empty($request->status_lokalis_diagnosa)                              ? $request->status_lokalis_diagnosa                             : ''),
                'status_lokalis_rencana_bekerja'                    => (!empty($request->status_lokalis_rencana_bekerja)                       ? $request->status_lokalis_rencana_bekerja                      : ''),
                'evaluasi_hasil'                                    => (!empty($request->evaluasi_hasil)                                       ? $request->evaluasi_hasil                                      : ''),
            );

            LogIgd::where('id', '=', $request->igd_id)
                ->update(
                    [
                        'information'       => json_encode($information),
                        'dokter_id'         => $request->id_dokter,
                        'keluhan_utama'     => $request->keluhan_utama,
                        'datetime'          => date('Y-m-d', strtotime($request->tanggal)) . ' ' . $request->pukul
                    ]
                );
            DB::commit();
            // all good
            // $response   = array(
            //     'status'    =>  true,
            //     'message'   =>  'Create data sukses.',
            //     'note'      =>  ''
            // );
            $response = 'Update Data Pasien IGD Sukses';
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            // $response   =   array(
            //     'status'    =>  false,
            //     'message'   =>  'Create data gagal.',
            //     'note'      =>  $e->getMessage()
            // );
            $response = 'Update Data IGD Gagal Karena' . '$e->getMessage()';
        }

        //return response()->json($response);
        return redirect('igd')->with('info', $response);
    }

    public function dataDetailPasien(Request $request)
    {
        $dataDetailPasien     = Pasien::where('id', '=', $request->id)->first();
        return response()->json($dataDetailPasien);
    }

    public function dataPasienSelectOption(Request $request)
    {
        $dataPasienSelectOption      = Pasien::select('id', 'nama', 'alamat', 'tanggal_lahir', 'telp', 'nomor_rm')
            ->where('deleted_at', '=', null)
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();

        $resultPasienSelectOption   = array(
            'total_count'             => 0,
            'incomplete_results'      => true,
            'items'                   => $dataPasienSelectOption
        );
        return response()->json($resultPasienSelectOption);
    }

    public function dataDokterSelectOption(Request $request)
    {
        $dataDokterSelectOption      = Karyawan::select('id', 'nomor_induk', 'tipe', 'nama')
            ->where('tipe', '=', 'Dokter')
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset(0)
            ->limit($request->page)
            ->get();
        $resultDokterSelectOption  = array(
            'total_count'                 => 0,
            'incomplete_results'          => true,
            'items'                       => $dataDokterSelectOption
        );
        return response()->json($resultDokterSelectOption);
    }
}
