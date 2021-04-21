<?php

use App\MasterForm;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFormIgdDental3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $check = MasterForm::where('id', 'IGD-Dental-3')->count();
        if ($check == 0) {
            DB::insert('INSERT INTO master_form (id, fields) values (?, ?)', ['IGD-Dental-3', '{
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
                "2. Waktu Datang": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "label": "Cara Datang",
                                "type": "radio",
                                "name": "cara_datang",
                                "options": [
                                    {
                                        "value": "cara_datang_sendiri",
                                        "label": "Sendiri"
                                    },
                                    {
                                        "value": "cara_datang_ambulance",
                                        "label": "Ambulance"
                                    },
                                    {
                                        "value": "cara_datang_polisi",
                                        "label": "Diantar Polisi"
                                    },
                                    {
                                        "value": "cara_datang_lainnya",
                                        "label": "Lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "No. ID Polisi (isi jika diantar oleh polisi)",
                                "name": "no_id_polisi"
                            },
                            {
                                "type": "input",
                                "label": "Cara Datang Lainnya (isi jika datang dengan cara lainnya)",
                                "name": "cara_datang_lainnya_catatan"
                            },
                            {
                                "label": "Asal Rujukan",
                                "type": "radio",
                                "name": "asal_rujukan",
                                "options": [
                                    {
                                        "value": "asal_rujukan_rs",
                                        "label": "RS"
                                    },
                                    {
                                        "value": "asal_rujukan_puskesmas",
                                        "label": "Puskesmas"
                                    },
                                    {
                                        "value": "asal_rujukan_lainnya",
                                        "label": "Lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Asal Rujukan Lainnya",
                                "name": "asal_rujukan_lainnya_catatan"
                            }
                        ]
                    ]
                },
                "3. Keluhan Utama": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Keluhan Utama",
                                "name": "keluhan_utama"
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
                            },
                            {
                                "label": "Riwayat Perawatan Gigi dan Mulut",
                                "type": "radio",
                                "name": "riwayat_perawatan_gigi_dan_mulut",
                                "options": [
                                    {
                                        "value": "riwayat_perawatan_gigi_dan_mulut_belum",
                                        "label": "Belum Pernah"
                                    },
                                    {
                                        "value": "riwayat_perawatan_gigi_dan_mulut_pernah",
                                        "label": "Pernah"
                                    }
                                ]
                            }
                        ]
                    ]
                },
                "4. Pemeriksaan Ekstra Oral": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "label": "Wajah:",
                                "type": "radio",
                                "name": "wajah",
                                "options": [
                                    {
                                        "value": "wajah_simetri",
                                        "label": "Simetri"
                                    },
                                    {
                                        "value": "wajah_asimetri",
                                        "label": "Asimetri"
                                    }
                                ]
                            },
                            {
                                "label": "Bibir:",
                                "type": "radio",
                                "name": "bibir",
                                "options": [
                                    {
                                        "value": "bibir_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "value": "bibir_lainnya",
                                        "label": "Lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Lainnya",
                                "name": "ekstra_oral_lainnya"
                            },
                            {
                                "type": "input",
                                "label": "Lokasi Kelenjar Getah Bening",
                                "name": "lokasi_getah_bening"
                            },
                            {
                                "label": "Kelenjar Getah Bening:",
                                "type": "radio",
                                "name": "kelenjar_getah_bening",
                                "options": [
                                    {
                                        "value": "kelenjar_getah_bening_teraba",
                                        "label": "Teraba(Lunak/Kenyal/Keras)"
                                    },
                                    {
                                        "value": "kelenjar_getah_bening_tidak",
                                        "label": "Tidak Teraba"
                                    },
                                    {
                                        "value": "kelenjar_getah_bening_sakit",
                                        "label": "Sakit"
                                    },
                                    {
                                        "value": "kelenjar_getah_bening_tidak_sakit",
                                        "label": "Tidak Sakit"
                                    }
                                ]
                            },
                            {
                                "label": "Sendi Temporomandibula:",
                                "type": "radio",
                                "name": "sendi_temporomandibula",
                                "options": [
                                    {
                                        "value": "sendi_temporomandibula_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "value": "sendi_temporomandibula_lainnya",
                                        "label": "Lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Sendi Temporomandibula",
                                "name": "sendi_temporomandibula_catatan"
                            },
                            {
                                "label": "Kelenjar Saliva:",
                                "type": "radio",
                                "name": "kelenjar_saliva",
                                "options": [
                                    {
                                        "value": "kelenjar_saliva_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "value": "kelenjar_saliva_lainnya",
                                        "label": "Lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Kelenjar Saliva",
                                "name": "kelenjar_saliva_catatan"
                            }
                        ]
                    ]
                },
                "5. Pemeriksaan Intra Oral": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "label": "Gingiva:",
                                "type": "radio",
                                "name": "gingiva",
                                "options": [
                                    {
                                        "value": "gingiva_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "value": "gingiva_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Gingiva (isi jika ada kelainan)",
                                "name": "gingiva_catatan"
                            },
                            {
                                "label": "Debris, Stain, Kalkulus:",
                                "type": "radio",
                                "name": "debris_stain_kalkulus",
                                "options": [
                                    {
                                        "value": "debris_stain_kalkulus_ada",
                                        "label": "Ada"
                                    },
                                    {
                                        "value": "debris_stain_kalkulus_tidak_ada",
                                        "label": "Tidak Ada"
                                    }
                                ]
                            },
                            {
                                "label": "Mukosa:",
                                "type": "radio",
                                "name": "mukosa",
                                "options": [
                                    {
                                        "value": "mukosa_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "value": "mukosa_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Mukosa (isi jika ada kelainan)",
                                "name": "mukosa_catatan"
                            },
                            {
                                "label": "Palatum:",
                                "type": "radio",
                                "name": "palatum",
                                "options": [
                                    {
                                        "name": "palatum_normal",  
                                        "value": "palatum_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "name": "palatum_ada_kelainan",  
                                        "value": "palatum_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Palatum (isi jika ada kelainan)",
                                "name": "palatum_catatan"
                            },
                            {
                                "label": "Lidah:",
                                "type": "radio",
                                "name": "lidah",
                                "options": [
                                    {
                                        "name": "lidah_normal",
                                        "value": "lidah_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "name": "lidah_ada_kelainan",
                                        "value": "lidah_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Lidah (isi jika ada kelainan)",
                                "name": "lidah_catatan"
                            },
                            {
                                "label": "Dasar Mulut:",
                                "type": "radio",
                                "name": "dasar_mulut",
                                "options": [
                                    {
                                        "name": "dasar_mulut_normal",
                                        "value": "dasar_mulut_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "name": "dasar_mulut_ada_kelainan",
                                        "value": "dasar_mulut_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Dasar Mulut (isi jika ada kelainan)",
                                "name": "dasar_mulut_catatan"
                            },
                            {
                                "label": "Oklusi:",
                                "type": "radio",
                                "name": "oklusi",
                                "options": [
                                    {
                                        "name": "oklusi_normal",
                                        "value": "oklusi_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "name": "oklusi_ada_kelainan",
                                        "value": "oklusi_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Oklusi (isi jika ada kelainan)",
                                "name": "oklusi_catatan"
                            },
                            {
                                "label": "Kelainan Gigi geligi:",
                                "type": "radio",
                                "name": "kelainan_gigi_geligi",
                                "options": [
                                    {
                                        "name": "kelainan_gigi_geligi_normal",
                                        "value": "kelainan_gigi_geligi_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "name": "kelainan_gigi_geligi_ada_kelainan",
                                        "value": "kelainan_gigi_geligi_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Kelaianan Gigi Geligi (isi jika ada kelainan)",
                                "name": "gigi_geligi_catatan"
                            },
                            {
                                "type": "input",
                                "label": "Lainnya",
                                "name": "lainnya"
                            }
                        ]
                    ]
                },
                "6. Mukosa Mulut": {
                    "type": "mukosa",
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
                "7. Odontogram": {
                    "type": "odontogram",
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
                "8. Pemeriksaan Penunjang": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "label": "Radiologi",
                                "type": "checkbox",
                                "options": [
                                        {
                                                "name": "radiologi_cbct",
                                                "label": "CBCT"
                                        },
                                        {
                                                "name": "radiologi_panoramik",
                                                "label": "Panoramik"
                                        },
                                        {
                                                "name": "radiologi_sefalometri_lateral",
                                                "label": "Sefalometri Lateral"
                                        },
                                        {
                                                "name": "radiologi_sefalometri_pa",
                                                "label": "Sefalometri PA"
                                        },
                                        {
                                                "name": "radiologi_sendi_temporomandibula",
                                                "label": "Sendi Temporomandibula"
                                        },
                                        {
                                                "name": "radiologi_bitewing",
                                                "label": "Bitewing"
                                        },
                                        {
                                                "name": "radiologi_periapikal_regio",
                                                "label": "Periapikal, regio"
                                        },
                                        {
                                                "name": "radiologi_lainnya",
                                                "label": "Lainnya"
                                        }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Khusus Radiologi",
                                "name": "radiologi_catatan_khusus"
                            },
                            {
                                "type": "textarea",
                                "label": "Hasil Interpretasi Foto",
                                "name": "hasil_interpretasi_foto"
                            },
                            {
                                    "label": "Laboratorium",
                                    "type": "checkbox",
                                    "options": [
                                            {
                                                    "name": "laboratorium_darah_rutin",
                                                    "label": "Darah Rutin"
                                            },
                                            {
                                                    "name": "laboratorium_lainnya",
                                                    "label": "Lainnya"
                                            }
                                    ]
                            },
                            {
                                    "type": "input",
                                    "label": "Catatan Khusus Laboratorium",
                                    "name": "laboratorium_catatan_khusus"
                            },
                            {
                                    "type": "textarea",
                                    "label": "Hasil Laboratorium",
                                    "name": "hasil_laboratorium"
                            }
                        ]
                    ]
                },
                "9.Diagnosis": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Diagnosis Utama",
                                "name": "diagnosis_utama"
                            },
                            {
                                "type": "textarea",
                                "label": "Diagnosis Tambahan",
                                "name": "diagnosis_tambahan"
                            },
                            {
                                "label": "VI. MASALAH"
                            },
                            {
                                "type": "textarea",
                                "label": "Masalah Medis",
                                "name": "masalah_medis"
                            },
                            {
                                "type": "textarea",
                                "label": "Masalah Keperawatan",
                                "name": "masalah_keperawatan"
                            },
                            {
                                "label": "VII. RENCANA ASUHAN (SASARAN TERUKUR)"
                            },
                            {
                                "type": "textarea",
                                "label": "Rencana Asuhan",
                                "name": "rencana_asuhan"
                            },
                            {
                                "label": "VIII. INSTRUKSI"
                            },
                            {
                                "type": "textarea",
                                "label": "Instruksi",
                                "name": "instruksi"
                            },
                            {
                                "label": "IX. RENCANA PULANG"
                            },
                            {
                                "type": "textarea",
                                "label": "Rencana Pulang",
                                "name": "rencana_pulang"
                            }
                        ]
                    ]
                },
                "10. Tindakan": {
                    "type": "table",
                    "content": []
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
                "2. Waktu Datang": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "label": "Cara Datang",
                                "type": "radio",
                                "name": "cara_datang",
                                "options": [
                                    {
                                        "value": "cara_datang_sendiri",
                                        "label": "Sendiri"
                                    },
                                    {
                                        "value": "cara_datang_ambulance",
                                        "label": "Ambulance"
                                    },
                                    {
                                        "value": "cara_datang_polisi",
                                        "label": "Diantar Polisi"
                                    },
                                    {
                                        "value": "cara_datang_lainnya",
                                        "label": "Lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "No. ID Polisi (isi jika diantar oleh polisi)",
                                "name": "no_id_polisi"
                            },
                            {
                                "type": "input",
                                "label": "Cara Datang Lainnya (isi jika datang dengan cara lainnya)",
                                "name": "cara_datang_lainnya_catatan"
                            },
                            {
                                "label": "Asal Rujukan",
                                "type": "radio",
                                "name": "asal_rujukan",
                                "options": [
                                    {
                                        "value": "asal_rujukan_rs",
                                        "label": "RS"
                                    },
                                    {
                                        "value": "asal_rujukan_puskesmas",
                                        "label": "Puskesmas"
                                    },
                                    {
                                        "value": "asal_rujukan_lainnya",
                                        "label": "Lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Asal Rujukan Lainnya",
                                "name": "asal_rujukan_lainnya_catatan"
                            }
                        ]
                    ]
                },
                "3. Keluhan Utama": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Keluhan Utama",
                                "name": "keluhan_utama"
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
                            },
                            {
                                "label": "Riwayat Perawatan Gigi dan Mulut",
                                "type": "radio",
                                "name": "riwayat_perawatan_gigi_dan_mulut",
                                "options": [
                                    {
                                        "value": "riwayat_perawatan_gigi_dan_mulut_belum",
                                        "label": "Belum Pernah"
                                    },
                                    {
                                        "value": "riwayat_perawatan_gigi_dan_mulut_pernah",
                                        "label": "Pernah"
                                    }
                                ]
                            }
                        ]
                    ]
                },
                "4. Pemeriksaan Ekstra Oral": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "label": "Wajah:",
                                "type": "radio",
                                "name": "wajah",
                                "options": [
                                    {
                                        "value": "wajah_simetri",
                                        "label": "Simetri"
                                    },
                                    {
                                        "value": "wajah_asimetri",
                                        "label": "Asimetri"
                                    }
                                ]
                            },
                            {
                                "label": "Bibir:",
                                "type": "radio",
                                "name": "bibir",
                                "options": [
                                    {
                                        "value": "bibir_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "value": "bibir_lainnya",
                                        "label": "Lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Lainnya",
                                "name": "ekstra_oral_lainnya"
                            },
                            {
                                "type": "input",
                                "label": "Lokasi Kelenjar Getah Bening",
                                "name": "lokasi_getah_bening"
                            },
                            {
                                "label": "Kelenjar Getah Bening:",
                                "type": "radio",
                                "name": "kelenjar_getah_bening",
                                "options": [
                                    {
                                        "value": "kelenjar_getah_bening_teraba",
                                        "label": "Teraba(Lunak/Kenyal/Keras)"
                                    },
                                    {
                                        "value": "kelenjar_getah_bening_tidak",
                                        "label": "Tidak Teraba"
                                    },
                                    {
                                        "value": "kelenjar_getah_bening_sakit",
                                        "label": "Sakit"
                                    },
                                    {
                                        "value": "kelenjar_getah_bening_tidak_sakit",
                                        "label": "Tidak Sakit"
                                    }
                                ]
                            },
                            {
                                "label": "Sendi Temporomandibula:",
                                "type": "radio",
                                "name": "sendi_temporomandibula",
                                "options": [
                                    {
                                        "value": "sendi_temporomandibula_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "value": "sendi_temporomandibula_lainnya",
                                        "label": "Lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Sendi Temporomandibula",
                                "name": "sendi_temporomandibula_catatan"
                            },
                            {
                                "label": "Kelenjar Saliva:",
                                "type": "radio",
                                "name": "kelenjar_saliva",
                                "options": [
                                    {
                                        "value": "kelenjar_saliva_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "value": "kelenjar_saliva_lainnya",
                                        "label": "Lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Kelenjar Saliva",
                                "name": "kelenjar_saliva_catatan"
                            }
                        ]
                    ]
                },
                "5. Pemeriksaan Intra Oral": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "label": "Gingiva:",
                                "type": "radio",
                                "name": "gingiva",
                                "options": [
                                    {
                                        "value": "gingiva_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "value": "gingiva_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Gingiva (isi jika ada kelainan)",
                                "name": "gingiva_catatan"
                            },
                            {
                                "label": "Debris, Stain, Kalkulus:",
                                "type": "radio",
                                "name": "debris_stain_kalkulus",
                                "options": [
                                    {
                                        "value": "debris_stain_kalkulus_ada",
                                        "label": "Ada"
                                    },
                                    {
                                        "value": "debris_stain_kalkulus_tidak_ada",
                                        "label": "Tidak Ada"
                                    }
                                ]
                            },
                            {
                                "label": "Mukosa:",
                                "type": "radio",
                                "name": "mukosa",
                                "options": [
                                    {
                                        "value": "mukosa_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "value": "mukosa_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Mukosa (isi jika ada kelainan)",
                                "name": "mukosa_catatan"
                            },
                            {
                                "label": "Palatum:",
                                "type": "radio",
                                "name": "palatum",
                                "options": [
                                    {
                                        "name": "palatum_normal",  
                                        "value": "palatum_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "name": "palatum_ada_kelainan",  
                                        "value": "palatum_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Palatum (isi jika ada kelainan)",
                                "name": "palatum_catatan"
                            },
                            {
                                "label": "Lidah:",
                                "type": "radio",
                                "name": "lidah",
                                "options": [
                                    {
                                        "name": "lidah_normal",
                                        "value": "lidah_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "name": "lidah_ada_kelainan",
                                        "value": "lidah_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Lidah (isi jika ada kelainan)",
                                "name": "lidah_catatan"
                            },
                            {
                                "label": "Dasar Mulut:",
                                "type": "radio",
                                "name": "dasar_mulut",
                                "options": [
                                    {
                                        "name": "dasar_mulut_normal",
                                        "value": "dasar_mulut_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "name": "dasar_mulut_ada_kelainan",
                                        "value": "dasar_mulut_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Dasar Mulut (isi jika ada kelainan)",
                                "name": "dasar_mulut_catatan"
                            },
                            {
                                "label": "Oklusi:",
                                "type": "radio",
                                "name": "oklusi",
                                "options": [
                                    {
                                        "name": "oklusi_normal",
                                        "value": "oklusi_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "name": "oklusi_ada_kelainan",
                                        "value": "oklusi_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Oklusi (isi jika ada kelainan)",
                                "name": "oklusi_catatan"
                            },
                            {
                                "label": "Kelainan Gigi geligi:",
                                "type": "radio",
                                "name": "kelainan_gigi_geligi",
                                "options": [
                                    {
                                        "name": "kelainan_gigi_geligi_normal",
                                        "value": "kelainan_gigi_geligi_normal",
                                        "label": "Normal"
                                    },
                                    {
                                        "name": "kelainan_gigi_geligi_ada_kelainan",
                                        "value": "kelainan_gigi_geligi_ada_kelainan",
                                        "label": "Ada Kelainan"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Kelaianan Gigi Geligi (isi jika ada kelainan)",
                                "name": "gigi_geligi_catatan"
                            },
                            {
                                "type": "input",
                                "label": "Lainnya",
                                "name": "lainnya"
                            }
                        ]
                    ]
                },
                "6. Mukosa Mulut": {
                    "type": "mukosa",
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
                "7. Odontogram": {
                    "type": "odontogram",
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
                "8. Pemeriksaan Penunjang": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "label": "Radiologi",
                                "type": "checkbox",
                                "options": [
                                        {
                                                "name": "radiologi_cbct",
                                                "label": "CBCT"
                                        },
                                        {
                                                "name": "radiologi_panoramik",
                                                "label": "Panoramik"
                                        },
                                        {
                                                "name": "radiologi_sefalometri_lateral",
                                                "label": "Sefalometri Lateral"
                                        },
                                        {
                                                "name": "radiologi_sefalometri_pa",
                                                "label": "Sefalometri PA"
                                        },
                                        {
                                                "name": "radiologi_sendi_temporomandibula",
                                                "label": "Sendi Temporomandibula"
                                        },
                                        {
                                                "name": "radiologi_bitewing",
                                                "label": "Bitewing"
                                        },
                                        {
                                                "name": "radiologi_periapikal_regio",
                                                "label": "Periapikal, regio"
                                        },
                                        {
                                                "name": "radiologi_lainnya",
                                                "label": "Lainnya"
                                        }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Khusus Radiologi",
                                "name": "radiologi_catatan_khusus"
                            },
                            {
                                "type": "textarea",
                                "label": "Hasil Interpretasi Foto",
                                "name": "hasil_interpretasi_foto"
                            },
                            {
                                    "label": "Laboratorium",
                                    "type": "checkbox",
                                    "options": [
                                            {
                                                    "name": "laboratorium_darah_rutin",
                                                    "label": "Darah Rutin"
                                            },
                                            {
                                                    "name": "laboratorium_lainnya",
                                                    "label": "Lainnya"
                                            }
                                    ]
                            },
                            {
                                    "type": "input",
                                    "label": "Catatan Khusus Laboratorium",
                                    "name": "laboratorium_catatan_khusus"
                            },
                            {
                                    "type": "textarea",
                                    "label": "Hasil Laboratorium",
                                    "name": "hasil_laboratorium"
                            }
                        ]
                    ]
                },
                "9.Diagnosis": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Diagnosis Utama",
                                "name": "diagnosis_utama"
                            },
                            {
                                "type": "textarea",
                                "label": "Diagnosis Tambahan",
                                "name": "diagnosis_tambahan"
                            },
                            {
                                "label": "VI. MASALAH"
                            },
                            {
                                "type": "textarea",
                                "label": "Masalah Medis",
                                "name": "masalah_medis"
                            },
                            {
                                "type": "textarea",
                                "label": "Masalah Keperawatan",
                                "name": "masalah_keperawatan"
                            },
                            {
                                "label": "VII. RENCANA ASUHAN (SASARAN TERUKUR)"
                            },
                            {
                                "type": "textarea",
                                "label": "Rencana Asuhan",
                                "name": "rencana_asuhan"
                            },
                            {
                                "label": "VIII. INSTRUKSI"
                            },
                            {
                                "type": "textarea",
                                "label": "Instruksi",
                                "name": "instruksi"
                            },
                            {
                                "label": "IX. RENCANA PULANG"
                            },
                            {
                                "type": "textarea",
                                "label": "Rencana Pulang",
                                "name": "rencana_pulang"
                            }
                        ]
                    ]
                },
                "10. Tindakan": {
                    "type": "table",
                    "content": []
                },
                "11. Resep": {
                    "type": "resep",
                    "content": []
                }
            }
            ', 'IGD-Dental-3']);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::insert("DELETE FROM master_form WHERE id = 'IGD-Dental-3'");
    }
}
