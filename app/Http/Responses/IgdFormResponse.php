<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use App\LogIgd;

class IgdFormResponse implements Responsable
{
    private $igd;
    private $information;

    /**
     * Create new instances for dependencies.
     *
     * @param $igd
     */
    public function __construct(LogIgd $igd)
    {
        $this->igd = $igd;
        $this->information = json_decode($igd->information);
    }
    
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function toResponse($request)
    {
        $data = [];
        $data = array_merge($data, json_decode(json_encode($this->igd), true));
        $data = array_merge($data, json_decode(json_encode($this->information), true));
        $data = array_merge($data, json_decode(json_encode($this->igd->pasien), true));
        dd($data);
        $form = [
            '1. Data Pasien' => [
                'type' => 'normal',
                'content' => [
                    [
                        [
                            'type' => 'input',
                            'label' => 'Nomor RM',
                            'name' => 'nomor_rm',
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'Nama Pasien',
                            'name' => 'nama',
                            'readonly' => true,
                        ], [
                            'type' => 'textarea',
                            'label' => 'Alamat Lengkap',
                            'name' => 'nomor_rm',
                            'readonly' => true,
                        ], [
                            'type' => 'selects.agama',
                            'label' => 'Agama',
                            'name' => 'agama',
                            'readonly' => true,
                        ], [
                            'type' => 'radios.golongan_darah',
                            'label' => 'Golongan Darah',
                            'name' => 'golongan_darah',
                            'readonly' => true,
                        ], [
                            'type' => 'inputs.date',
                            'label' => 'Tanggal Lahir',
                            'name' => 'tanggal_lahir',
                            'readonly' => true,
                        ], [
                            'type' => 'radios.kelamin',
                            'label' => 'Jenis Kelamin',
                            'name' => 'kelamin',
                            'readonly' => true,
                        ]
                    ], [
                        [
                            'type' => 'radios.status_pernikahan',
                            'label' => 'Status Pernikahan',
                            'name' => 'status_pernikahan',
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'Pekerjaan',
                            'name' => 'pekerjaan',
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'Telepon',
                            'name' => 'telp',
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'KTP',
                            'name' => 'ktp',
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'SIM',
                            'name' => 'sim',
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'Passport',
                            'name' => 'passport',
                            'readonly' => true,
                        ], [
                            'type' => 'input',
                            'label' => 'Alergi',
                            'name' => 'alergi',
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
                                    'unit' => 'mmgh',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Nade',
                                    'name' => 'pemeriksaan_umum_1_nadi',
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'RR',
                                    'name' => 'pemeriksaan_umum_1_rr',
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Suhu',
                                    'name' => 'pemeriksaan_umum_1_suhu',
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
                                    'unit' => 'mmgh',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Nade',
                                    'name' => 'pemeriksaan_umum_2_nadi',
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'RR',
                                    'name' => 'pemeriksaan_umum_2_rr',
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Suhu',
                                    'name' => 'pemeriksaan_umum_2_suhu',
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
                                    'unit' => 'mmgh',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Nade',
                                    'name' => 'pemeriksaan_umum_3_nadi',
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'RR',
                                    'name' => 'pemeriksaan_umum_3_rr',
                                    'unit' => 'x/mnt',
                                ], [
                                    'type' => 'inputs.measurement',
                                    'label' => 'Suhu',
                                    'name' => 'pemeriksaan_umum_3_suhu',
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
                            'options' => [
                                ['value' => 'Ya'],
                                ['value' => 'Tidak'],
                            ]
                        ], [
                            'type' => 'input',
                            'label' => 'Tingkat Nyeri (1 s/d 10)',
                            'placeholder' => 'Tingkat Nyeri',
                            'name' => 'skala_nyeri_angka',
                        ], [
                            'type' => 'input',
                            'label' => 'Lokasi',
                            'name' => 'skala_nyeri_lokasi',
                        ], [
                            'type' => 'input',
                            'label' => 'Durasi',
                            'name' => 'skala_nyeri_durasi',
                        ], [
                            'type' => 'input',
                            'label' => 'Frekuensi',
                            'name' => 'skala_nyeri_frekuensi',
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
                        ], [
                            'type' => 'input',
                            'label' => 'Alergi',
                            'name' => 'resiko_jatuh_alergi',
                        ], [
                            'type' => 'input',
                            'label' => 'Tinggi Badan',
                            'name' => 'resiko_jatuh_tinggi_badan',
                        ], [
                            'type' => 'input',
                            'label' => 'Berat Badan',
                            'name' => 'resiko_jatuh_berat_badan',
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
                        ], [
                            'type' => 'textarea',
                            'label' => 'Berat Badan',
                            'name' => 'status_lokalis_rencana_bekerja',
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
                        ]
                    ]
                ],
            ],
        ];
        return view('pages.igd.form_igd', $data);
    }
}