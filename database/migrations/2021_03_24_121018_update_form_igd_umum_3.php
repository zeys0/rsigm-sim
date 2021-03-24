<?php

use App\MasterForm;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFormIgdUmum3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $check = MasterForm::where('id', 'IGD-Umum-3')->count();
        if ($check == 0) {
            DB::insert('INSERT INTO master_form (id, fields) values (?, ?)', ['IGD-Umum-3', '{
                "1. Informasi Umum": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "selects.dokter",
                                "label": "Nama Dokter",
                                "name": "dokter_id"
                            },
                            {
                                "type": "selects.perawat",
                                "label": "Nama Perawat",
                                "name": "perawat_id"
                            },
                            {
                                "type": "textarea",
                                "label": "Keluhan Utama",
                                "name": "keluhan_utama"
                            }
                        ]
                    ]
                },
                "2. Keluhan Utama": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "checkboxes.keluhan",
                                "label": "Keluhan"
                            },
                            {
                                "type": "input",
                                "placeholder": "Kepada",
                                "label": "Keluhan Kepada",
                                "name": "keluhan_kepada"
                            },
                            {
                                "type": "textarea",
                                "label": "Keluhan Utama",
                                "name": "keluhan_utama"
                            }
                        ]
                    ]
                },
                "3. Riwayat Penyakit": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "checkboxes.riwayat_penyakit",
                                "label": "Riwayat Penyakit"
                            },
                            {
                                "type": "textarea",
                                "label": "Riwayat Penyakit Sekarang",
                                "name": "riwayat_penyakit_sekarang"
                            },
                            {
                                "type": "textarea",
                                "label": "Riwayat Penyakit Terdahulu",
                                "name": "riwayat_penyakit_terdahulu"
                            },
                            {
                                "type": "textarea",
                                "label": "Riwayat Penyakit Keluarga",
                                "name": "riwayat_penyakit_keluarga"
                            },
                            {
                                "type": "textarea",
                                "label": "Riwayat Alergi",
                                "name": "riwayat_alergi"
                            }
                        ]
                    ]
                },
                "4. Pemeriksaan": {
                    "type": "section",
                    "content": [
                        {
                            "section": "UMUM",
                            "content": [
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE I - EMERGENCY"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Tensi",
                                        "name": "pemeriksaan_umum_1_tensi",
                                        "unit": "mmgh"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Nade",
                                        "name": "pemeriksaan_umum_1_nadi",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "RR",
                                        "name": "pemeriksaan_umum_1_rr",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Suhu",
                                        "name": "pemeriksaan_umum_1_suhu",
                                        "unit": "°C"
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE II - URGENTS"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Tensi",
                                        "name": "pemeriksaan_umum_2_tensi",
                                        "unit": "mmgh"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Nade",
                                        "name": "pemeriksaan_umum_2_nadi",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "RR",
                                        "name": "pemeriksaan_umum_2_rr",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Suhu",
                                        "name": "pemeriksaan_umum_2_suhu",
                                        "unit": "°C"
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE III - ROUTINE CARE"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Tensi",
                                        "name": "pemeriksaan_umum_3_tensi",
                                        "unit": "mmgh"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Nade",
                                        "name": "pemeriksaan_umum_3_nadi",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "RR",
                                        "name": "pemeriksaan_umum_3_rr",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Suhu",
                                        "name": "pemeriksaan_umum_3_suhu",
                                        "unit": "°C"
                                    }
                                ]
                            ]
                        },
                        {
                            "section": "EXTRA ORAL",
                            "content": [
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE I - EMERGENCY"
                                    },
                                    {
                                        "type": "checkbox",
                                        "options": [
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_fasial",
                                                "label": "Laserasih fasial"
                                            },
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_pembengkakan",
                                                "label": "Pembengkakan"
                                            },
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_pendarahan",
                                                "label": "Pendarahan"
                                            },
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_trimus",
                                                "label": "Trimus >1 jari"
                                            }
                                        ]
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE II - URGENTS"
                                    },
                                    {
                                        "type": "checkbox",
                                        "options": [
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_fasial",
                                                "label": "Laserasih fasial"
                                            },
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_pembengkakan",
                                                "label": "Pembengkakan"
                                            }
                                        ]
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE III - ROUTINE CARE"
                                    },
                                    {
                                        "type": "checkbox",
                                        "options": [
                                            {
                                                "name": "pemeriksaan_extra_oral_3_tak",
                                                "label": "TAK"
                                            }
                                        ]
                                    }
                                ]
                            ]
                        },
                        {
                            "section": "INTRA ORAL",
                            "content": [
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE I - EMERGENCY"
                                    },
                                    {
                                        "type": "checkbox",
                                        "options": [
                                            {
                                                "name": "pemeriksaan_intra_oral_1_luxasi_gigi",
                                                "label": "Luxasi gigi"
                                            },
                                            {
                                                "name": "pemeriksaan_intra_oral_1_pupul_terbuka",
                                                "label": "Pupil Terbuka"
                                            },
                                            {
                                                "name": "pemeriksaan_intra_oral_1_pendarahan",
                                                "label": "Pendarahan"
                                            },
                                            {
                                                "name": "pemeriksaan_intra_oral_1_trimus",
                                                "label": "Trimus >1 jari"
                                            },
                                            {
                                                "name": "pemeriksaan_intra_oral_1_lainnya",
                                                "label": "Lainnya"
                                            }
                                        ],
                                        "checkboxEtcName": "pemeriksaan_intra_oral_1_lainnya_desc"
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE II - URGENTS"
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE III - ROUTINE CARE"
                                    }
                                ]
                            ]
                        }
                    ]
                },
                "5. Skala Nyeri": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "radio",
                                "label": "Apakah merasa nyeri?",
                                "name": "skala_nyeri_terasa",
                                "options": [
                                    {
                                        "value": "Ya"
                                    },
                                    {
                                        "value": "Tidak"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Tingkat Nyeri (1 s/d 10)",
                                "placeholder": "Tingkat Nyeri",
                                "name": "skala_nyeri_angka"
                            },
                            {
                                "type": "input",
                                "label": "Lokasi",
                                "name": "skala_nyeri_lokasi"
                            },
                            {
                                "type": "input",
                                "label": "Durasi",
                                "name": "skala_nyeri_durasi"
                            },
                            {
                                "type": "input",
                                "label": "Frekuensi",
                                "name": "skala_nyeri_frekuensi"
                            }
                        ]
                    ]
                },
                "6. Skala Psikologi": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "checkboxes.psikologi",
                                "label": "Psikologi"
                            }
                        ]
                    ]
                },
                "7. Resiko Jatuh": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "radios.resiko_jatuh",
                                "label": "Resiko Jatuh",
                                "name": "resiko_jatuh"
                            },
                            {
                                "type": "input",
                                "label": "Alergi",
                                "name": "resiko_jatuh_alergi"
                            },
                            {
                                "type": "input",
                                "label": "Tinggi Badan",
                                "name": "resiko_jatuh_tinggi_badan"
                            },
                            {
                                "type": "input",
                                "label": "Berat Badan",
                                "name": "resiko_jatuh_berat_badan"
                            }
                        ]
                    ]
                },
                "8. Status Lokalis": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Tinggi Badan",
                                "name": "status_lokalis_diagnosa"
                            },
                            {
                                "type": "textarea",
                                "label": "Berat Badan",
                                "name": "status_lokalis_rencana_bekerja"
                            }
                        ]
                    ]
                },
                "9. Evaluasi": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Evaluasi",
                                "name": "evaluasi_hasil"
                            }
                        ]
                    ]
                },
                "10. Tindakan": {
                    "type": "table",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Tindakan",
                                "name": "tindakan"
                            }
                        ]
                    ]
                },
                "11. Resep": {
                    "type": "resep",
                    "content": []
                }
            }
            ']);
        } else {
            DB::update('UPDATE master_form SET fields = ? where id = ?', ['{
                "1. Informasi Umum": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "selects.dokter",
                                "label": "Nama Dokter",
                                "name": "dokter_id"
                            },
                            {
                                "type": "selects.perawat",
                                "label": "Nama Perawat",
                                "name": "perawat_id"
                            },
                            {
                                "type": "textarea",
                                "label": "Keluhan Utama",
                                "name": "keluhan_utama"
                            }
                        ]
                    ]
                },
                "2. Keluhan Utama": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "checkboxes.keluhan",
                                "label": "Keluhan"
                            },
                            {
                                "type": "input",
                                "placeholder": "Kepada",
                                "label": "Keluhan Kepada",
                                "name": "keluhan_kepada"
                            },
                            {
                                "type": "textarea",
                                "label": "Keluhan Utama",
                                "name": "keluhan_utama"
                            }
                        ]
                    ]
                },
                "3. Riwayat Penyakit": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "checkboxes.riwayat_penyakit",
                                "label": "Riwayat Penyakit"
                            },
                            {
                                "type": "textarea",
                                "label": "Riwayat Penyakit Sekarang",
                                "name": "riwayat_penyakit_sekarang"
                            },
                            {
                                "type": "textarea",
                                "label": "Riwayat Penyakit Terdahulu",
                                "name": "riwayat_penyakit_terdahulu"
                            },
                            {
                                "type": "textarea",
                                "label": "Riwayat Penyakit Keluarga",
                                "name": "riwayat_penyakit_keluarga"
                            },
                            {
                                "type": "textarea",
                                "label": "Riwayat Alergi",
                                "name": "riwayat_alergi"
                            }
                        ]
                    ]
                },
                "4. Pemeriksaan": {
                    "type": "section",
                    "content": [
                        {
                            "section": "UMUM",
                            "content": [
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE I - EMERGENCY"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Tensi",
                                        "name": "pemeriksaan_umum_1_tensi",
                                        "unit": "mmgh"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Nade",
                                        "name": "pemeriksaan_umum_1_nadi",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "RR",
                                        "name": "pemeriksaan_umum_1_rr",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Suhu",
                                        "name": "pemeriksaan_umum_1_suhu",
                                        "unit": "°C"
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE II - URGENTS"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Tensi",
                                        "name": "pemeriksaan_umum_2_tensi",
                                        "unit": "mmgh"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Nade",
                                        "name": "pemeriksaan_umum_2_nadi",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "RR",
                                        "name": "pemeriksaan_umum_2_rr",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Suhu",
                                        "name": "pemeriksaan_umum_2_suhu",
                                        "unit": "°C"
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE III - ROUTINE CARE"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Tensi",
                                        "name": "pemeriksaan_umum_3_tensi",
                                        "unit": "mmgh"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Nade",
                                        "name": "pemeriksaan_umum_3_nadi",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "RR",
                                        "name": "pemeriksaan_umum_3_rr",
                                        "unit": "x/mnt"
                                    },
                                    {
                                        "type": "inputs.measurement",
                                        "label": "Suhu",
                                        "name": "pemeriksaan_umum_3_suhu",
                                        "unit": "°C"
                                    }
                                ]
                            ]
                        },
                        {
                            "section": "EXTRA ORAL",
                            "content": [
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE I - EMERGENCY"
                                    },
                                    {
                                        "type": "checkbox",
                                        "options": [
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_fasial",
                                                "label": "Laserasih fasial"
                                            },
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_pembengkakan",
                                                "label": "Pembengkakan"
                                            },
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_pendarahan",
                                                "label": "Pendarahan"
                                            },
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_trimus",
                                                "label": "Trimus >1 jari"
                                            }
                                        ]
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE II - URGENTS"
                                    },
                                    {
                                        "type": "checkbox",
                                        "options": [
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_fasial",
                                                "label": "Laserasih fasial"
                                            },
                                            {
                                                "name": "pemeriksaan_extra_oral_1_laserasih_pembengkakan",
                                                "label": "Pembengkakan"
                                            }
                                        ]
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE III - ROUTINE CARE"
                                    },
                                    {
                                        "type": "checkbox",
                                        "options": [
                                            {
                                                "name": "pemeriksaan_extra_oral_3_tak",
                                                "label": "TAK"
                                            }
                                        ]
                                    }
                                ]
                            ]
                        },
                        {
                            "section": "INTRA ORAL",
                            "content": [
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE I - EMERGENCY"
                                    },
                                    {
                                        "type": "checkbox",
                                        "options": [
                                            {
                                                "name": "pemeriksaan_intra_oral_1_luxasi_gigi",
                                                "label": "Luxasi gigi"
                                            },
                                            {
                                                "name": "pemeriksaan_intra_oral_1_pupul_terbuka",
                                                "label": "Pupil Terbuka"
                                            },
                                            {
                                                "name": "pemeriksaan_intra_oral_1_pendarahan",
                                                "label": "Pendarahan"
                                            },
                                            {
                                                "name": "pemeriksaan_intra_oral_1_trimus",
                                                "label": "Trimus >1 jari"
                                            },
                                            {
                                                "name": "pemeriksaan_intra_oral_1_lainnya",
                                                "label": "Lainnya"
                                            }
                                        ],
                                        "checkboxEtcName": "pemeriksaan_intra_oral_1_lainnya_desc"
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE II - URGENTS"
                                    }
                                ],
                                [
                                    {
                                        "type": "column_title",
                                        "label": "TRIAGE III - ROUTINE CARE"
                                    }
                                ]
                            ]
                        }
                    ]
                },
                "5. Skala Nyeri": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "radio",
                                "label": "Apakah merasa nyeri?",
                                "name": "skala_nyeri_terasa",
                                "options": [
                                    {
                                        "value": "Ya"
                                    },
                                    {
                                        "value": "Tidak"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Tingkat Nyeri (1 s/d 10)",
                                "placeholder": "Tingkat Nyeri",
                                "name": "skala_nyeri_angka"
                            },
                            {
                                "type": "input",
                                "label": "Lokasi",
                                "name": "skala_nyeri_lokasi"
                            },
                            {
                                "type": "input",
                                "label": "Durasi",
                                "name": "skala_nyeri_durasi"
                            },
                            {
                                "type": "input",
                                "label": "Frekuensi",
                                "name": "skala_nyeri_frekuensi"
                            }
                        ]
                    ]
                },
                "6. Skala Psikologi": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "checkboxes.psikologi",
                                "label": "Psikologi"
                            }
                        ]
                    ]
                },
                "7. Resiko Jatuh": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "radios.resiko_jatuh",
                                "label": "Resiko Jatuh",
                                "name": "resiko_jatuh"
                            },
                            {
                                "type": "input",
                                "label": "Alergi",
                                "name": "resiko_jatuh_alergi"
                            },
                            {
                                "type": "input",
                                "label": "Tinggi Badan",
                                "name": "resiko_jatuh_tinggi_badan"
                            },
                            {
                                "type": "input",
                                "label": "Berat Badan",
                                "name": "resiko_jatuh_berat_badan"
                            }
                        ]
                    ]
                },
                "8. Status Lokalis": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Tinggi Badan",
                                "name": "status_lokalis_diagnosa"
                            },
                            {
                                "type": "textarea",
                                "label": "Berat Badan",
                                "name": "status_lokalis_rencana_bekerja"
                            }
                        ]
                    ]
                },
                "9. Evaluasi": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Evaluasi",
                                "name": "evaluasi_hasil"
                            }
                        ]
                    ]
                },
                "10. Tindakan": {
                    "type": "table",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Tindakan",
                                "name": "tindakan"
                            }
                        ]
                    ]
                },
                "11. Resep": {
                    "type": "resep",
                    "content": []
                }
            }
            ', 'IGD-Umum-3']);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::insert("DELETE FROM master_form WHERE id = 'IGD-Umum-3'");
    }
}
