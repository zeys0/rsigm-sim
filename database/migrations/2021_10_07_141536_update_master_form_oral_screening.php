<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateMasterFormOralScreening extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Ubah Type data menjadi long text
        DB::update('ALTER TABLE `master_form` MODIFY COLUMN `fields` LONGTEXT;');

        // Oral Screening Umum
        DB::update(
            'update master_form set fields = ? where id = ?',
            [
                '{
                    "1. Informasi Umum": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "input",
                                    "label": "Oral Screening Terakhir",
                                    "name": "created_at",
                                    "value": "Tes",
                                    "readonly": true,
                                    "class": "form-control-plaintext"
                                },
                                {
                                    "type": "selects.dokter",
                                    "label": "Nama Dokter",
                                    "name": "dokter_id"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Keluhan Utama",
                                    "name": "keluhan_utama"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Alloanamnesa",
                                    "name": "alloanamnesa"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Riwayat Kesehatan",
                                    "name": "riwayat_kesehatan"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Riwayat Penggunaan Obat",
                                    "name": "riwayat_penggunaan_obat"
                                }
                            ]
                        ]
                    },
                    "2. Pemeriksaan Fisik": {
                        "type": "section",
                        "content": [
                            {
                                "section": "EO (Ekstra Oral)",
                                "content": [
                                    [
                                        {
                                            "label": "Wajah",
                                            "type": "radio",
                                            "name": "wajah_simetris",
                                            "options": [
                                                {
                                                    "value": "Simetris",
                                                    "label": "Simetris"
                                                },
                                                {
                                                    "value": "Asimetris",
                                                    "label": "Asimetris"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Pipi",
                                            "type": "radio",
                                            "name": "pipi_simetris",
                                            "options": [
                                                {
                                                    "value": "Simetris",
                                                    "label": "Simetris"
                                                },
                                                {
                                                    "value": "Asimetris",
                                                    "label": "Asimetris"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Bibir",
                                            "type": "radio",
                                            "name": "bibir_simetris",
                                            "options": [
                                                {
                                                    "value": "Simetris",
                                                    "label": "Simetris"
                                                },
                                                {
                                                    "value": "Asimetris",
                                                    "label": "Asimetris"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Limfenodi",
                                            "type": "radio",
                                            "name": "limfenodi_teraba",
                                            "options": [
                                                {
                                                    "value": "Teraba",
                                                    "label": "Teraba"
                                                },
                                                {
                                                    "value": "Tidak Teraba",
                                                    "label": "Tidak Teraba"
                                                }
                                            ]
                                        }
                                    ]
                                ]
                            },
                            {
                                "section": "IO (Intra Oral)",
                                "content": [
                                    [
                                        {
                                            "label": "Mukosa Pipi",
                                            "type": "radio",
                                            "name": "mukosa_pipi_sehat",
                                            "options": [
                                                {
                                                    "value": "Sehat",
                                                    "label": "Sehat"
                                                },
                                                {
                                                    "value": "Ada Kelainan",
                                                    "label": "Ada Kelainan"
                                                }
                                            ]
                                        },
                                        {
                                            "type": "input",
                                            "label": "Lidah",
                                            "name": "lidah"
                                        },
                                        {
                                            "type": "input",
                                            "label": "Mukosa dasar mulut",
                                            "name": "mukosa_dasar_mulut"
                                        }
                                    ]
                                ]
                            },
                            {
                                "section": "Mukosa Mulut",
                                "content": [
                                    [
                                        {
                                            "type": "textarea",
                                            "label": "Odontogram",
                                            "name": "odontogram"
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Deskripsi lesi / kelainan yang ditemukan :",
                                            "name": "mukosa_mulut_deskripsi"
                                        },
                                        {
                                            "label": "Oklusi",
                                            "type": "radio",
                                            "name": "oklusi",
                                            "options": [
                                                {
                                                    "value": "Normal Bite",
                                                    "label": "Normal Bite"
                                                },
                                                {
                                                    "value": "Cross Bite",
                                                    "label": "Cross Bite"
                                                },
                                                {
                                                    "value": "Steep Bite",
                                                    "label": "Steep Bite"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Torus Palatinus",
                                            "type": "radio",
                                            "name": "torus_palatinus",
                                            "options": [
                                                {
                                                    "value": "Tidak Ada",
                                                    "label": "Tidak Ada"
                                                },
                                                {
                                                    "value": "Kecil Sedang",
                                                    "label": "Kecil Sedang"
                                                },
                                                {
                                                    "value": "Besar",
                                                    "label": "Besar"
                                                },
                                                {
                                                    "value": "Multiple",
                                                    "label": "Multiple"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Torus Mandibularis",
                                            "type": "radio",
                                            "name": "torus_mandibularis",
                                            "options": [
                                                {
                                                    "value": "Tidak Ada",
                                                    "label": "Tidak Ada"
                                                },
                                                {
                                                    "value": "Sisi Kiri",
                                                    "label": "Sisi Kiri"
                                                },
                                                {
                                                    "value": "Sisi Kanan",
                                                    "label": "Sisi Kanan"
                                                },
                                                {
                                                    "value": "Kedua Sisi",
                                                    "label": "Kedua Sisi"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Palatum",
                                            "type": "radio",
                                            "name": "palatum",
                                            "options": [
                                                {
                                                    "value": "Dalam",
                                                    "label": "Dalam"
                                                },
                                                {
                                                    "value": "Sedang",
                                                    "label": "Sedang"
                                                },
                                                {
                                                    "value": "Rendah",
                                                    "label": "Rendah"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Diastema",
                                            "type": "radio",
                                            "name": "diastema",
                                            "options": [
                                                {
                                                    "value": "Tidak Ada",
                                                    "label": "Tidak Ada"
                                                },
                                                {
                                                    "value": "Ada",
                                                    "label": "Ada"
                                                }
                                            ]
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Catatan Diastema",
                                            "name": "catatan_diastema"
                                        },
                                        {
                                            "label": "Gigi Anomali",
                                            "type": "radio",
                                            "name": "gigi_anomali",
                                            "options": [
                                                {
                                                    "value": "Tidak Ada",
                                                    "label": "Tidak Ada"
                                                },
                                                {
                                                    "value": "Ada",
                                                    "label": "Ada"
                                                }
                                            ]
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Catatan Gigi Anomali",
                                            "name": "catatan_gigi_anomali"
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Catatan Lain-lain",
                                            "name": "mukosa_mulut_catatan_lain_lain"
                                        },
                                        {
                                            "type": "input",
                                            "label": "D :",
                                            "name": "d"
                                        },
                                        {
                                            "type": "input",
                                            "label": "M :",
                                            "name": "m"
                                        },
                                        {
                                            "type": "input",
                                            "label": "F :",
                                            "name": "f"
                                        },
                                        {
                                            "type": "input",
                                            "label": "d :",
                                            "name": "d"
                                        },
                                        {
                                            "type": "input",
                                            "label": "e :",
                                            "name": "m"
                                        },
                                        {
                                            "type": "input",
                                            "label": "f :",
                                            "name": "f"
                                        }
                                    ]
                                ]
                            }
                        ]
                    },
                    "3. Mukosa Mulut": {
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
                    "4. Odontogram Awal": {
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
                    "5. Pemeriksaan Penunjang": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "label": "Radiologi",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "radiologi_cbct",
                                            "label": "CBCT",
                                            "value": "CBCT"
                                        },
                                        {
                                            "name": "radiologi_panoramik",
                                            "label": "Panoramik",
                                            "value": "Panoramik"
                                        },
                                        {
                                            "name": "radiologi_sefalometri_lateral",
                                            "label": "Sefalometri Lateral",
                                            "value": "Sefalometri Lateral"
                                        },
                                        {
                                            "name": "radiologi_sefalometri_pa",
                                            "label": "Sefalometri PA",
                                            "value": "Sefalometri PA"
                                        },
                                        {
                                            "name": "radiologi_sendi_temporomandibula",
                                            "label": "Sendi Temporomandibula",
                                            "value": "Sendi Temporomandibula"
                                        },
                                        {
                                            "name": "radiologi_bitewing",
                                            "label": "Bitewing",
                                            "value": "Bitewing"
                                        },
                                        {
                                            "name": "radiologi_periapikal_regio",
                                            "label": "Periapikal, regio",
                                            "value": "Periapikal, regio"
                                        },
                                        {
                                            "name": "radiologi_lainnya",
                                            "label": "Lainnya",
                                            "value": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Radiologi",
                                    "name": "radiologi_catatan_lainnya_khusus"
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
                                            "label": "Darah Rutin",
                                            "value": "Darah Rutin"
                                        },
                                        {
                                            "name": "laboratorium_lainnya",
                                            "label": "Lainnya",
                                            "value": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Laboratorium",
                                    "name": "laboratorium_catatan_lainnya_khusus"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Hasil Laboratorium",
                                    "name": "hasil_laboratorium"
                                },
                                {
                                    "type": "column_title",
                                    "label": "Diagnosis"
                                },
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
                                    "type": "textarea",
                                    "label": "Masalah Medis",
                                    "name": "masalah_medis"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Masalah Kesehatan",
                                    "name": "masalah_kesehatan"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Rencana Asuhan (Sasaran Terukur)",
                                    "name": "rencana_asuhan"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Instruksi",
                                    "name": "instruksi"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Perencanaan Pemulangan Pasien",
                                    "name": "perencanaan_pemulangan_pasien"
                                }
                            ]
                        ]
                    },
                    "6. Perawat": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "label": "Perawat Skrining Nyeri",
                                    "type": "radio",
                                    "name": "perawat_skrining_nyeri",
                                    "options": [
                                        {
                                            "value": "Tidak Nyeri",
                                            "label": "Tidak Nyeri"
                                        },
                                        {
                                            "value": "Nyeri Kronis",
                                            "label": "Nyeri Kronis"
                                        },
                                        {
                                            "value": "Nyeri Akut",
                                            "label": "Nyeri Akut"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Skala Nyeri",
                                    "name": "skala_nyeri"
                                },
                                {
                                    "type": "input",
                                    "label": "Durasi",
                                    "name": "durasi"
                                },
                                {
                                    "type": "input",
                                    "label": "Lokasi",
                                    "name": "lokasi"
                                },
                                {
                                    "type": "input",
                                    "label": "Frekuensi",
                                    "name": "frekuensi"
                                },
                                {
                                    "label": "Nyeri Hilang Bila",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "nyeri_hilang_bila_minum_obat",
                                            "label": "Minum Obat",
                                            "value": "Minum Obat"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_mendengar_musik",
                                            "label": "Mendengar Musik",
                                            "value": "Mendengar Musik"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_istirahat",
                                            "label": "Istirahat",
                                            "value": "Istirahat"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_berubah_posisi",
                                            "label": "Berubah Posisi / Tidur",
                                            "value": "Berubah Posisi / Tidur"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_lain",
                                            "label": "Lain-lain",
                                            "value": "Lain-lain"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_pemeriksaan",
                                            "label": "Pemeriksaan intensif nyeri",
                                            "value": "Pemeriksaan intensif nyeri"
                                        }
                                    ]
                                },
                                {
                                    "label": "Perkusi",
                                    "type": "radio",
                                    "name": "perkusi",
                                    "options": [
                                        {
                                            "value": "Sakit",
                                            "label": "Sakit"
                                        },
                                        {
                                            "value": "Tidak Sakit",
                                            "label": "Tidak Sakit"
                                        }
                                    ]
                                },
                                {
                                    "label": "Tes Sensitifitas",
                                    "type": "radio",
                                    "name": "tes_sensitifitas",
                                    "options": [
                                        {
                                            "value": "Sakit",
                                            "label": "Sakit"
                                        },
                                        {
                                            "value": "Tidak Sakit",
                                            "label": "Tidak Sakit"
                                        }
                                    ]
                                },
                                {
                                    "label": "Tes Angin",
                                    "type": "radio",
                                    "name": "tes_angin_sakit",
                                    "options": [
                                        {
                                            "value": "Sakit",
                                            "label": "Sakit"
                                        },
                                        {
                                            "value": "Tidak Sakit",
                                            "label": "Tidak Sakit"
                                        }
                                    ]
                                },
                                {
                                    "label": "Status Fungsional",
                                    "type": "radio",
                                    "name": "status_fungsional",
                                    "options": [
                                        {
                                            "value": "Mandiri",
                                            "label": "Mandiri"
                                        },
                                        {
                                            "value": "Perlu bantuan, Sebutkan",
                                            "label": "Perlu bantuan, Sebutkan"
                                        },
                                        {
                                            "value": "Ketergantungan total, dilaporkan kedokter pukul",
                                            "label": "Ketergantungan total, dilaporkan kedokter pukul"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Status Fungsional (isi jika anda memilih Perlu bantuan, Sebutkan)",
                                    "name": "status_fungsional_catatan"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Ketergantungan Total dilaporkan pada pukul (isi jika terjadi ketergantungan total)",
                                    "name": "status_fungsional_pukul",
                                    "unit": "WIB"
                                },
                                {
                                    "type": "input",
                                    "label": "P (Provoke)",
                                    "name": "p"
                                },
                                {
                                    "type": "input",
                                    "label": "Q (Quality)",
                                    "name": "q"
                                },
                                {
                                    "type": "input",
                                    "label": "R (Reffered)",
                                    "name": "r"
                                },
                                {
                                    "type": "input",
                                    "label": "S (Severity)",
                                    "name": "s"
                                },
                                {
                                    "type": "input",
                                    "label": "T (Timming)",
                                    "name": "t"
                                },
                                {
                                    "type": "column_title",
                                    "label": "Kebutuhan Edukasi"
                                },
                                {
                                    "label": "a. Bahasa sehari-hari",
                                    "type": "radio",
                                    "name": "a_bahasa_sehari_hari",
                                    "options": [
                                        {
                                            "value": "Indonesia",
                                            "label": "Indonesia"
                                        },
                                        {
                                            "value": "Lainnya",
                                            "label": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Bahasa Sehari-hari",
                                    "name": "bahasa_seharihari_catatan_lainnya_khusus"
                                },
                                {
                                    "label": "b. Hambatan belajar",
                                    "type": "radio",
                                    "name": "b_hambatan_belajar",
                                    "options": [
                                        {
                                            "value": "Tidak ada"
                                        },
                                        {
                                            "value": "Lainnya: Bahasa/Penglihatan/Pendengaran/Sensori/Hilang Memori"
                                        }
                                    ]
                                },
                                {
                                    "label": "c. Tingkat Pendidikan",
                                    "type": "radio",
                                    "name": "c_tingkat_pendidikan",
                                    "options": [
                                        {
                                            "value": "SD"
                                        },
                                        {
                                            "value": "SMP"
                                        },
                                        {
                                            "value": "SMA"
                                        },
                                        {
                                            "value": "D3"
                                        },
                                        {
                                            "value": "S1"
                                        },
                                        {
                                            "value": "S2"
                                        },
                                        {
                                            "value": "S3"
                                        }
                                    ]
                                },
                                {
                                    "label": "d. Topik kebutuhan edukasi pasien",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_pengetahuan",
                                            "label": "Pengetahuan tentang penyakit/diagnosis",
                                            "value": "Pengetahuan tentang penyakit/diagnosis"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_rencana_tindakan_medis",
                                            "label": "Rencana tindakan medis",
                                            "value": "Rencana tindakan medis"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_manajemen_nyeri",
                                            "label": "Manajemen nyeri",
                                            "value": "Manajemen nyeri"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_cara_menyikat_gigi",
                                            "label": "Cara menyikat gigi",
                                            "value": "Cara menyikat gigi"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_penggunaan",
                                            "label": "Penggunaan obat",
                                            "value": "Penggunaan obat"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_lainnya",
                                            "label": "Lainnya",
                                            "value": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Kebutuhan Edukasi Pasien",
                                    "name": "kebutuhan_edukasi_pasien_catatan_lainnya_khusus"
                                }
                            ]
                        ]
                    },
                    "7. Psiko-Sosio-Spiritual-Ekonomi": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "label": "Status Psikologi",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "status_psikologi_marah",
                                            "label": "Marah",
                                            "value": "Marah"
                                        },
                                        {
                                            "name": "status_psikologi_takut",
                                            "label": "Takut",
                                            "value": "Takut"
                                        },
                                        {
                                            "name": "status_psikologi_cemas",
                                            "label": "Cemas",
                                            "value": "Cemas"
                                        },
                                        {
                                            "name": "status_psikologi_depresi",
                                            "label": "Depresi",
                                            "value": "Depresi"
                                        },
                                        {
                                            "name": "status_psikologi_gelisah",
                                            "label": "Gelisah",
                                            "value": "Gelisah"
                                        },
                                        {
                                            "name": "status_psikologi_kecenderungan",
                                            "label": "Kecenderungan Bunuh Diri",
                                            "value": "Kecenderungan Bunuh Diri"
                                        },
                                        {
                                            "name": "status_psikologi_tidak_ada_masalah",
                                            "label": "Tidak Ada Masalah",
                                            "value": "Tidak Ada Masalah"
                                        },
                                        {
                                            "name": "status_psikologi_lain",
                                            "label": "Lain - lain",
                                            "value": "Lain - lain"
                                        }
                                    ]
                                },
                                {
                                    "label": "Gangguan Jiwa",
                                    "type": "radio",
                                    "name": "gangguan_jiwa",
                                    "options": [
                                        {
                                            "value": "gangguan_jiwa_tidak",
                                            "label": "Tidak"
                                        },
                                        {
                                            "value": "gangguan_jiwa_ya",
                                            "label": "Ya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Keterangan Khusus Gangguan Jiwa:",
                                    "name": "keterangan_khusus_gangguan_jiwa"
                                },
                                {
                                    "label": "Motivasi Menerima Informasi",
                                    "type": "radio",
                                    "name": "motivasi_menerima_informasi",
                                    "options": [
                                        {
                                            "value": "motivasi_menerima_informasi_siap",
                                            "label": "Siap"
                                        },
                                        {
                                            "value": "motivasi_menerima_informasi_ragu",
                                            "label": "Ragu-ragu"
                                        },
                                        {
                                            "value": "motivasi_menerima_informasi_tidak_siap",
                                            "label": "Tidak Siap"
                                        },
                                        {
                                            "value": "motivasi_menerima_informasi_tidak_mau",
                                            "label": "Tidak Mau"
                                        }
                                    ]
                                },
                                {
                                    "label": "Status Pernikahan",
                                    "type": "radio",
                                    "name": "status_pernikahan",
                                    "options": [
                                        {
                                            "value": "status_pernikahan_lajang",
                                            "label": "Lajang"
                                        },
                                        {
                                            "value": "status_pernikahan_menikah",
                                            "label": "Menikah"
                                        },
                                        {
                                            "value": "status_pernikahan_cerai_tinggal",
                                            "label": "Cerai, tinggal Bersama Keluarga"
                                        },
                                        {
                                            "value": "status_pernikahan_cerai_tidak",
                                            "label": "Cerai, tidak tinggal Bersama Keluarga"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Cerai (isi jika status cerai)",
                                    "name": "catatan_status_pernikahan"
                                },
                                {
                                    "label": "Riwayat Kebiasaan",
                                    "type": "radio",
                                    "name": "riwayat_kebiasaan",
                                    "options": [
                                        {
                                            "value": "riwayat_kebiasaan_merokok",
                                            "label": "Merokok"
                                        },
                                        {
                                            "value": "riwayat_kebiasaan_alkohol",
                                            "label": "Alkohol"
                                        },
                                        {
                                            "value": "riwayat_kebiasaan_lainnya",
                                            "label": "Lainnya"
                                        },
                                        {
                                            "value": "riwayat_kebiasaan_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Riwayat Kebiasaan",
                                    "name": "riwayat_kebiasaan_catatan_lainnya_khusus"
                                },
                                {
                                    "type": "input",
                                    "label": "Jenis dan Jumlah perhari",
                                    "name": "jenis_dan_jumlah_perhari"
                                },
                                {
                                    "label": "Hambatan Fisik",
                                    "type": "radio",
                                    "name": "hambatan_fisik",
                                    "options": [
                                        {
                                            "value": "hambatan_fisik_pendengaran",
                                            "label": "Pendengaran"
                                        },
                                        {
                                            "value": "hambatan_fisik_bicara",
                                            "label": "Bicara"
                                        },
                                        {
                                            "value": "hambatan_fisik_penglihatan",
                                            "label": "Penglihatan"
                                        },
                                        {
                                            "value": "hambatan_fisik_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Hambatan Kognitif",
                                    "type": "radio",
                                    "name": "hambatan_kognitif",
                                    "options": [
                                        {
                                            "value": "hambatan_kognitif_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "hambatan_kognitif_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Hambatan Kognitif (isi jika ada hambatan kognitif)",
                                    "name": "hambatan_kognitif_catatan"
                                },
                                {
                                    "label": "Hambatan Sosial",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "hambatan_sosial_budaya",
                                            "label": "Budaya",
                                            "value": "Budaya"
                                        },
                                        {
                                            "name": "hambatan_sosial_kepercayaan",
                                            "label": "Kepercayaan",
                                            "value": "Kepercayaan"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Budaya",
                                    "name": "catatan_budaya"
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Kepercayaan",
                                    "name": "catatan_kepercayaan"
                                },
                                {
                                    "label": "Kebiasaan teratur beribadah",
                                    "type": "radio",
                                    "name": "kebiasaan_teratur_beribadah",
                                    "options": [
                                        {
                                            "value": "kebiasaan_teratur_beribadah_ya",
                                            "label": "Ya"
                                        },
                                        {
                                            "value": "kebiasaan_teratur_beribadah_tidak",
                                            "label": "Tidak"
                                        }
                                    ]
                                },
                                {
                                    "label": "Keyakinan dan  nilai - nilai pribadi",
                                    "type": "radio",
                                    "name": "keyakinan_dan_nilai_nilai_pribadi",
                                    "options": [
                                        {
                                            "value": "Tidak ada kebutuhan khusus"
                                        },
                                        {
                                            "value": "Ada kebutuhan khusus terkait (tandai pilihan)"
                                        }
                                    ]
                                },
                                {
                                    "label": "Perawatan dilakukan oleh dokter berjenis kelamin",
                                    "type": "radio",
                                    "name": "a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin",
                                    "options": [
                                        {
                                            "value": "a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin_perempuan",
                                            "label": "Perempuan"
                                        },
                                        {
                                            "value": "a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin_laki",
                                            "label": "Laki - laki"
                                        }
                                    ]
                                },
                                {
                                    "label": "Menolak perawatan hari tertentu",
                                    "type": "radio",
                                    "name": "b_menolak_perawatan_hari_tertentu",
                                    "options": [
                                        {
                                            "value": "b_menolak_perawatan_hari_tertentu_ya",
                                            "label": "Ya (sebutkan hari)"
                                        },
                                        {
                                            "value": "b_menolak_perawatan_hari_tertentu_tidak",
                                            "label": "Tidak"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Sebutkan Hari",
                                    "name": "catatan_sebutkan_hari"
                                },
                                {
                                    "label": "Menolak makanan tertentu",
                                    "type": "radio",
                                    "name": "menolak_makanan_tertentu",
                                    "options": [
                                        {
                                            "value": "Ya (sebutkan)",
                                            "label": "Ya (sebutkan)"
                                        },
                                        {
                                            "value": "Tidak",
                                            "label": "Tidak"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Sebutkan",
                                    "name": "catatan_sebutkan"
                                },
                                {
                                    "type": "input",
                                    "label": "Bahasa yang diakui",
                                    "name": "bahasa_yang_diakui"
                                },
                                {
                                    "label": "Ekonomi",
                                    "type": "radio",
                                    "name": "ekonomi",
                                    "options": [
                                        {
                                            "value": "ekonomi_baik",
                                            "label": "Baik"
                                        },
                                        {
                                            "value": "ekonomi_sedang",
                                            "label": "Sedang"
                                        },
                                        {
                                            "value": "ekonomi_rendah",
                                            "label": "Rendah"
                                        }
                                    ]
                                }
                            ]
                        ]
                    },
                    "8. Pemeriksaan Fisik": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "column_title",
                                    "label": "Pemeriksaan Fisik"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "TD",
                                    "name": "td",
                                    "unit": "mmHG"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Nadi",
                                    "name": "nadi",
                                    "unit": "x/mnt"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Suhu",
                                    "name": "suhu",
                                    "unit": "C"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "BB",
                                    "name": "bb",
                                    "unit": "kg"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "TB",
                                    "name": "tb",
                                    "unit": "cm"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Kesadaran",
                                    "name": "kesadaran",
                                    "unit": "GCS"
                                },
                                {
                                    "label": "Pemeriksaan Lain"
                                },
                                {
                                    "type": "input",
                                    "label": "Golongan Darah",
                                    "name": "golongan_darah"
                                },
                                {
                                    "label": "Penyakit Jantung",
                                    "type": "radio",
                                    "name": "penyakit_jantung",
                                    "options": [
                                        {
                                            "value": "penyakit_jantung_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "penyakit_jantung_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Diabetes",
                                    "type": "radio",
                                    "name": "diabetes",
                                    "options": [
                                        {
                                            "value": "diabetes_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "diabetes_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Haemophilia",
                                    "type": "radio",
                                    "name": "haemophilia",
                                    "options": [
                                        {
                                            "value": "haemophilia_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "haemophilia_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Hepatitis",
                                    "type": "radio",
                                    "name": "hepatitis",
                                    "options": [
                                        {
                                            "value": "hepatitis_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "hepatitis_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Gastritis",
                                    "type": "radio",
                                    "name": "gastritis",
                                    "options": [
                                        {
                                            "value": "gastritis_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "gastritis_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Penyakit Lainnya",
                                    "type": "radio",
                                    "name": "penyakit_lainnya",
                                    "options": [
                                        {
                                            "value": "Tidak Ada"
                                        },
                                        {
                                            "value": "Ada, Menular"
                                        },
                                        {
                                            "value": "Ada, Tidak Menular"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Penyakit Lainnya (isi jika ada penyakit lainnya)",
                                    "name": "penyakit_lainnya_catatan"
                                },
                                {
                                    "label": "Alergi terhadap obat - obatan",
                                    "type": "radio",
                                    "name": "alergi_terhadap_obat_obatan",
                                    "options": [
                                        {
                                            "value": "alergi_terhadap_obat_obatan_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "alergi_terhadap_obat_obatan_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Alergi terhadap obat - obatan (isi jika ada alergi)",
                                    "name": "alergi_terhadap_obat_obatan_catatan"
                                },
                                {
                                    "label": "Alergi terhadap makanan",
                                    "type": "radio",
                                    "name": "alergi_terhadap_makanan",
                                    "options": [
                                        {
                                            "value": "alergi_terhadap_makanan_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "alergi_terhadap_makanan_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Alergi terhadap makanan (isi jika ada alergi)",
                                    "name": "alergi_terhadap_makanan_catatan"
                                },
                                {
                                    "label": "Pasien menggunakan gigi palsu",
                                    "type": "radio",
                                    "name": "pasien_menggunakan_gigi_palsu",
                                    "options": [
                                        {
                                            "value": "pasien_menggunakan_gigi_palsu_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "pasien_menggunakan_gigi_palsu_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                }
                            ]
                        ]
                    },
                    "9. Gizi": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "column_title",
                                    "label": "Skrining Gizi Berdasarkan Nutrisional"
                                },
                                {
                                    "type": "column_title",
                                    "label": "Parameter Skor"
                                },
                                {
                                    "label": "Apakah pasien mengalami penurunan BB yang tidak diinginkan dalam 6 bulan terakhir ?",
                                    "type": "radio",
                                    "name": "apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir",
                                    "options": [
                                        {
                                            "value": "Tidak ada penurunan berat badan = Skor 0"
                                        },
                                        {
                                            "value": "Tidak yakin = Skor 2"
                                        },
                                        {
                                            "value": "Tidak tahu = Skor 2"
                                        },
                                        {
                                            "value": "Terasa baju lebih longgar = Skor 2"
                                        }
                                    ]
                                },
                                {
                                    "label": "Jika ya, berapa penurunan berat badan tersebut",
                                    "type": "radio",
                                    "name": "Jika_ya_berapa_penurunan_berat_badan_tersebut",
                                    "options": [
                                        {
                                            "value": "1 - 5 = Skor 1"
                                        },
                                        {
                                            "value": "6 - 10 = Skor 2"
                                        },
                                        {
                                            "value": "11 - 15 = Skor 3"
                                        },
                                        {
                                            "value": "16 = Skor 4"
                                        }
                                    ]
                                },
                                {
                                    "label": "Pasien dengan diagnosis khusus",
                                    "type": "radio",
                                    "name": "pasien_dengan_diagnosis_khusus",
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
                                    "label": "Total Skor",
                                    "name": "total_skor"
                                },
                                {
                                    "label": "Masalah Keperawatan",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "masalah_keperawatan_gangguan",
                                            "label": "Gangguan rasa nyaman",
                                            "value": "Gangguan rasa nyaman"
                                        },
                                        {
                                            "name": "masalah_keperawatan_nyeri",
                                            "label": "Nyeri",
                                            "value": "Nyeri"
                                        },
                                        {
                                            "name": "masalah_keperawatan_gangguan_mobilitas",
                                            "label": "Gangguan mobilitas fisik",
                                            "value": "Gangguan mobilitas fisik"
                                        },
                                        {
                                            "name": "masalah_keperawatan_risiko_jatuh",
                                            "label": "Risiko Jatuh",
                                            "value": "Risiko Jatuh"
                                        },
                                        {
                                            "name": "masalah_keperawatan_gangguan_nutrisi",
                                            "label": "Nutrisi",
                                            "value": "Nutrisi"
                                        },
                                        {
                                            "name": "masalah_keperawatan_risiko_lainnya",
                                            "label": "Lainnya",
                                            "value": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Masalah Keperawatan",
                                    "name": "catatan_masalah_keperawatan"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Rencana Asuhan",
                                    "name": "rencana_asuhan"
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
                    }
                }',
                'Oral-Screening-2'
            ]
        );

        // Oral Screening Pediatric
        DB::update(
            'update master_form set fields = ? where id = ?',
            [
                '{
                    "1. Informasi Umum": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "input",
                                    "label": "Oral Screening Terakhir",
                                    "name": "created_at",
                                    "value": "Tes",
                                    "readonly": true,
                                    "class": "form-control-plaintext"
                                },
                                {
                                    "type": "selects.dokter",
                                    "label": "Nama Dokter",
                                    "name": "dokter_id"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Keluhan Utama",
                                    "name": "keluhan_utama"
                                },
                                {
                                    "label": "Kebutuhan Khusus",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "kebutuhan_khusus_normal",
                                            "label": "Normal"
                                        },
                                        {
                                            "name": "kebutuhan_khusus_tuna_netra",
                                            "label": "Tuna Netra"
                                        },
                                        {
                                            "name": "kebutuhan_khusus_tuna_rungu",
                                            "label": "Tuna Rungu"
                                        },
                                        {
                                            "name": "kebutuhan_khusus_tuna_laras",
                                            "label": "Tuna Laras"
                                        },
                                        {
                                            "name": "kebutuhan_khusus_tuna_daksa",
                                            "label": "Tuna Daksa"
                                        },
                                        {
                                            "name": "kebutuhan_khusus_tuna_grahita",
                                            "label": "Tuna Grahita"
                                        },
                                        {
                                            "name": "kebutuhan_khusus_cerebral_palsy",
                                            "label": "Cerebral Palsy"
                                        },
                                        {
                                            "name": "kebutuhan_khusus_anak_tidak_kooperatif",
                                            "label": "Anak Tidak Kooperatif"
                                        },
                                        {
                                            "name": "kebutuhan_khusus_autisme",
                                            "label": "Autisme"
                                        },
                                        {
                                            "name": "kebutuhan_khusus_anak_tidak_adhd",
                                            "label": "ADHD"
                                        },
                                        {
                                            "name": "kebutuhan_khusus_down_syndrome",
                                            "label": "Down Syndrome"
                                        }
                                    ]
                                },
                                {
                                    "type": "textarea",
                                    "label": "Anamnesa",
                                    "name": "anamnesa"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Riwayat Kesehatan",
                                    "name": "riwayat_kesehatan"
                                }
                            ]
                        ]
                    },
                    "2. Pemeriksaan Fisik": {
                        "type": "section",
                        "content": [
                            {
                                "section": "EO (Ekstra Oral)",
                                "content": [
                                    [
                                        {
                                            "label": "Wajah",
                                            "type": "radio",
                                            "name": "wajah_simetris",
                                            "options": [
                                                {
                                                    "value": "Simetris"
                                                },
                                                {
                                                    "value": "Asimetris"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Pipi",
                                            "type": "radio",
                                            "name": "pipi_simetris",
                                            "options": [
                                                {
                                                    "value": "Simetris"
                                                },
                                                {
                                                    "value": "Asimetris"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Bibir",
                                            "type": "radio",
                                            "name": "bibir_simetris",
                                            "options": [
                                                {
                                                    "value": "Simetris"
                                                },
                                                {
                                                    "value": "Asimetris"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Limfenodi",
                                            "type": "radio",
                                            "name": "limfenodi_teraba",
                                            "options": [
                                                {
                                                    "value": "Teraba"
                                                },
                                                {
                                                    "value": "Tidak Teraba"
                                                }
                                            ]
                                        }
                                    ]
                                ]
                            },
                            {
                                "section": "IO (Intra Oral)",
                                "content": [
                                    [
                                        {
                                            "label": "Mukosa Pipi",
                                            "type": "radio",
                                            "name": "mukosa_pipi_sehat",
                                            "options": [
                                                {
                                                    "value": "Sehat"
                                                },
                                                {
                                                    "value": "Ada Kelainan"
                                                }
                                            ]
                                        },
                                        {
                                            "type": "input",
                                            "label": "Lidah",
                                            "name": "lidah"
                                        },
                                        {
                                            "type": "input",
                                            "label": "Mukosa dasar mulut",
                                            "name": "mukosa_dasar_mulut"
                                        }
                                    ]
                                ]
                            },
                            {
                                "section": "Mukosa Mulut",
                                "content": [
                                    [
                                        {
                                            "type": "textarea",
                                            "label": "Odontogram",
                                            "name": "odontogram"
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Deskripsi lesi / kelainan yang ditemukan :",
                                            "name": "mukosa_mulut_deskripsi"
                                        },
                                        {
                                            "label": "Oklusi",
                                            "type": "radio",
                                            "name": "oklusi",
                                            "options": [
                                                {
                                                    "value": "Normal Bite"
                                                },
                                                {
                                                    "value": "Cross Bite"
                                                },
                                                {
                                                    "value": "Steep Bite"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Torus Palatinus",
                                            "type": "radio",
                                            "name": "torus_palatinus",
                                            "options": [
                                                {
                                                    "value": "Tidak Ada"
                                                },
                                                {
                                                    "value": "Kecil Sedang"
                                                },
                                                {
                                                    "value": "Besar"
                                                },
                                                {
                                                    "value": "Multiple"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Torus Mandibularis",
                                            "type": "radio",
                                            "name": "torus_mandibularis",
                                            "options": [
                                                {
                                                    "value": "Tidak Ada"
                                                },
                                                {
                                                    "value": "Sisi Kiri"
                                                },
                                                {
                                                    "value": "Sisi Kanan"
                                                },
                                                {
                                                    "value": "Kedua Sisi"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Palatum",
                                            "type": "radio",
                                            "name": "palatum",
                                            "options": [
                                                {
                                                    "value": "Dalam"
                                                },
                                                {
                                                    "value": "Sedang"
                                                },
                                                {
                                                    "value": "Rendah"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Diastema",
                                            "type": "radio",
                                            "name": "diastema",
                                            "options": [
                                                {

                                                    "value": "Tidak Ada"
                                                },
                                                {

                                                    "value": "Ada"
                                                }
                                            ]
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Catatan Diastema",
                                            "name": "catatan_diastema"
                                        },
                                        {
                                            "label": "Gigi Anomali",
                                            "type": "radio",
                                            "name": "gigi_anomali",
                                            "options": [
                                                {
                                                    "value": "Tidak Ada"
                                                },
                                                {
                                                    "value": "Ada"
                                                }
                                            ]
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Catatan Gigi Anomali",
                                            "name": "catatan_gigi_anomali"
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Catatan Lain-lain",
                                            "name": "mukosa_mulut_catatan_lain_lain"
                                        },
                                        {
                                            "type": "input",
                                            "label": "D :",
                                            "name": "d"
                                        },
                                        {
                                            "type": "input",
                                            "label": "M :",
                                            "name": "m"
                                        },
                                        {
                                            "type": "input",
                                            "label": "F :",
                                            "name": "f"
                                        },
                                        {
                                            "type": "input",
                                            "label": "d :",
                                            "name": "d"
                                        },
                                        {
                                            "type": "input",
                                            "label": "e :",
                                            "name": "m"
                                        },
                                        {
                                            "type": "input",
                                            "label": "f :",
                                            "name": "f"
                                        }
                                    ]
                                ]
                            }
                        ]
                    },
                    "3. Mukosa Mulut": {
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
                    "4. Odontogram Awal": {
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
                    "5. Pemeriksaan Penunjang": {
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
                                    "label": "Catatan Lainnya Khusus Radiologi",
                                    "name": "radiologi_catatan_lainnya_khusus"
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
                                    "label": "Catatan Lainnya Khusus Laboratorium",
                                    "name": "laboratorium_catatan_lainnya_khusus"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Hasil Laboratorium",
                                    "name": "hasil_laboratorium"
                                },
                                {
                                    "type": "column_title",
                                    "label": "Diagnosis"
                                },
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
                                    "type": "textarea",
                                    "label": "Masalah Medis",
                                    "name": "masalah_medis"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Masalah Kesehatan",
                                    "name": "masalah_kesehatan"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Rencana Asuhan (Sasaran Terukur)",
                                    "name": "rencana_asuhan"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Instruksi",
                                    "name": "instruksi"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Perencanaan Pemulangan Pasien",
                                    "name": "perencanaan_pemulangan_pasien"
                                }
                            ]
                        ]
                    },
                    "6. Perawat": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "label": "Perawat Skrining Nyeri",
                                    "type": "radio",
                                    "name": "perawat_skrining_nyeri",
                                    "options": [
                                        {
                                            "value": "Tidak Nyeri"
                                        },
                                        {
                                            "value": "Nyeri Kronis"
                                        },
                                        {
                                            "value": "Nyeri Akut"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Skala Nyeri",
                                    "name": "skala_nyeri"
                                },
                                {
                                    "type": "input",
                                    "label": "Durasi",
                                    "name": "durasi"
                                },
                                {
                                    "type": "input",
                                    "label": "Lokasi",
                                    "name": "lokasi"
                                },
                                {
                                    "type": "input",
                                    "label": "Frekuensi",
                                    "name": "frekuensi"
                                },
                                {
                                    "label": "Nyeri Hilang Bila",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "nyeri_hilang_bila_minum_obat",
                                            "label": "Minum Obat"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_mendengar_musik",
                                            "label": "Mendengar Musik"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_istirahat",
                                            "label": "Istirahat"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_berubah_posisi",
                                            "label": "Berubah Posisi / Tidur"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_lain",
                                            "label": "Lain-lain"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_pemeriksaan",
                                            "label": "Pemeriksaan intensif nyeri:"
                                        }
                                    ]
                                },
                                {
                                    "label": "Perkusi",
                                    "type": "radio",
                                    "name": "perkusi",
                                    "options": [
                                        {
                                            "value": "Sakit"
                                        },
                                        {
                                            "value": "Tidak Sakit"
                                        }
                                    ]
                                },
                                {
                                    "label": "Tes Sensitifitas",
                                    "type": "radio",
                                    "name": "tes_sensitifitas",
                                    "options": [
                                        {
                                            "value": "Sakit"
                                        },
                                        {
                                            "value": "Tidak Sakit"
                                        }
                                    ]
                                },
                                {
                                    "label": "Tes Angin",
                                    "type": "radio",
                                    "name": "tes_angin_sakit",
                                    "options": [
                                        {
                                            "value": "Sakit"
                                        },
                                        {
                                            "value": "Tidak Sakit"
                                        }
                                    ]
                                },
                                {
                                    "label": "Status Fungsional",
                                    "type": "radio",
                                    "name": "status_fungsional",
                                    "options": [
                                        {
                                            "value": "Mandiri"
                                        },
                                        {
                                            "value": "Perlu bantuan, Sebutkan"
                                        },
                                        {
                                            "value": "Ketergantungan total, dilaporkan kedokter pukul"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Status Fungsional (isi jika anda memilih Perlu bantuan, Sebutkan)",
                                    "name": "status_fungsional_catatan"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Ketergantungan Total dilaporkan pada pukul (isi jika terjadi ketergantungan total)",
                                    "name": "status_fungsional_pukul",
                                    "unit": "WIB"
                                },
                                {
                                    "type": "column_title",
                                    "label": "Kebutuhan Edukasi"
                                },
                                {
                                    "label": "a. Bahasa sehari-hari",
                                    "type": "radio",
                                    "name": "a_bahasa_sehari_hari",
                                    "options": [
                                        {
                                            "value": "Indonesia"
                                        },
                                        {
                                            "value": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Bahasa Sehari-hari",
                                    "name": "bahasa_seharihari_catatan_lainnya_khusus"
                                },
                                {
                                    "label": "b. Hambatan belajar",
                                    "type": "radio",
                                    "name": "b_hambatan_belajar",
                                    "options": [
                                        {
                                            "value": "Tidak ada"
                                        },
                                        {
                                            "value": "Lainnya: Bahasa/Penglihatan/Pendengaran/Sensori/Hilang Memori"
                                        }
                                    ]
                                },
                                {
                                    "label": "c. Tingkat Pendidikan",
                                    "type": "radio",
                                    "name": "c_tingkat_pendidikan",
                                    "options": [
                                        {
                                            "value": "SD"
                                        },
                                        {
                                            "value": "SMP"
                                        },
                                        {
                                            "value": "SMA"
                                        },
                                        {
                                            "value": "D3"
                                        },
                                        {
                                            "value": "S1"
                                        },
                                        {
                                            "value": "S2"
                                        },
                                        {
                                            "value": "S3"
                                        }
                                    ]
                                },
                                {
                                    "label": "d. Topik kebutuhan edukasi pasien",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_pengetahuan",
                                            "label": "Pengetahuan tentang penyakit/diagnosis"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_rencana_tindakan_medis",
                                            "label": "Rencana tindakan medis"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_manajemen_nyeri",
                                            "label": "Manajemen nyeri"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_cara_menyikat_gigi",
                                            "label": "Cara menyikat gigi"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_penggunaan",
                                            "label": "Penggunaan obat"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_lainnya",
                                            "label": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Kebutuhan Edukasi Pasien",
                                    "name": "kebutuhan_edukasi_pasien_catatan_lainnya_khusus"
                                }
                            ]
                        ]
                    },
                    "7. Psiko-Sosio-Spiritual-Ekonomi": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "label": "Status Psikologi",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "status_psikologi_marah",
                                            "label": "Marah"
                                        },
                                        {
                                            "name": "status_psikologi_takut",
                                            "label": "Takut"
                                        },
                                        {
                                            "name": "status_psikologi_cemas",
                                            "label": "Cemas"
                                        },
                                        {
                                            "name": "status_psikologi_depresi",
                                            "label": "Depresi"
                                        },
                                        {
                                            "name": "status_psikologi_gelisah",
                                            "label": "Gelisah"
                                        },
                                        {
                                            "name": "status_psikologi_kecenderungan",
                                            "label": "Kecenderungan Bunuh Diri"
                                        },
                                        {
                                            "name": "status_psikologi_tidak_ada_masalah",
                                            "label": "Tidak Ada Masalah"
                                        },
                                        {
                                            "name": "status_psikologi_lain",
                                            "label": "Lain - lain"
                                        }
                                    ]
                                },
                                {
                                    "label": "Gangguan Jiwa",
                                    "type": "radio",
                                    "name": "gangguan_jiwa",
                                    "options": [
                                        {
                                            "value": "gangguan_jiwa_tidak",
                                            "label": "Tidak"
                                        },
                                        {
                                            "value": "gangguan_jiwa_ya",
                                            "label": "Ya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Keterangan Khusus Gangguan Jiwa:",
                                    "name": "keterangan_khusus_gangguan_jiwa"
                                },
                                {
                                    "label": "Motivasi Menerima Informasi",
                                    "type": "radio",
                                    "name": "motivasi_menerima_informasi",
                                    "options": [
                                        {
                                            "value": "motivasi_menerima_informasi_siap",
                                            "label": "Siap"
                                        },
                                        {
                                            "value": "motivasi_menerima_informasi_ragu",
                                            "label": "Ragu-ragu"
                                        },
                                        {
                                            "value": "motivasi_menerima_informasi_tidak_siap",
                                            "label": "Tidak Siap"
                                        },
                                        {
                                            "value": "motivasi_menerima_informasi_tidak_mau",
                                            "label": "Tidak Mau"
                                        }
                                    ]
                                },
                                {
                                    "label": "Status Pernikahan",
                                    "type": "radio",
                                    "name": "status_pernikahan",
                                    "options": [
                                        {
                                            "value": "status_pernikahan_lajang",
                                            "label": "Lajang"
                                        },
                                        {
                                            "value": "status_pernikahan_menikah",
                                            "label": "Menikah"
                                        },
                                        {
                                            "value": "status_pernikahan_cerai",
                                            "label": "Cerai Tinggal Bersama Keluarga :"
                                        },
                                        {
                                            "value": "status_pernikahan_ya",
                                            "label": "ya"
                                        },
                                        {
                                            "value": "status_pernikahan_tidak",
                                            "label": "tidak, jelaskan"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Jelaskan (isi jika memilih tidak)",
                                    "name": "catatan_jelaskan"
                                },
                                {
                                    "label": "Riwayat Kebiasaan",
                                    "type": "radio",
                                    "name": "riwayat_kebiasaan",
                                    "options": [
                                        {
                                            "value": "riwayat_kebiasaan_merokok",
                                            "label": "Merokok"
                                        },
                                        {
                                            "value": "riwayat_kebiasaan_alkohol",
                                            "label": "Alkohol"
                                        },
                                        {
                                            "value": "riwayat_kebiasaan_lainnya",
                                            "label": "Lainnya"
                                        },
                                        {
                                            "value": "riwayat_kebiasaan_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Riwayat Kebiasaan",
                                    "name": "riwayat_kebiasaan_catatan_lainnya_khusus"
                                },
                                {
                                    "type": "input",
                                    "label": "Jenis dan Jumlah perhari",
                                    "name": "jenis_dan_jumlah_perhari"
                                },
                                {
                                    "label": "Hambatan Fisik",
                                    "type": "radio",
                                    "name": "hambatan_fisik",
                                    "options": [
                                        {
                                            "value": "hambatan_fisik_pendengaran",
                                            "label": "Pendengaran"
                                        },
                                        {
                                            "value": "hambatan_fisik_bicara",
                                            "label": "Bicara"
                                        },
                                        {
                                            "value": "hambatan_fisik_penglihatan",
                                            "label": "Penglihatan"
                                        },
                                        {
                                            "value": "hambatan_fisik_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Hambatan Kognitif",
                                    "type": "radio",
                                    "name": "hambatan_kognitif",
                                    "options": [
                                        {
                                            "value": "hambatan_kognitif_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "hambatan_kognitif_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Hambatan Kognitif (isi jika ada hambatan kognitif)",
                                    "name": "hambatan_kognitif_catatan"
                                },
                                {
                                    "label": "Hambatan Sosial",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "hambatan_sosial_budaya",
                                            "label": "Budaya"
                                        },
                                        {
                                            "name": "hambatan_sosial_kepercayaan",
                                            "label": "Kepercayaan"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Budaya",
                                    "name": "catatan_budaya"
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Kepercayaan",
                                    "name": "catatan_kepercayaan"
                                },
                                {
                                    "label": "Kebiasaan teratur beribadah",
                                    "type": "radio",
                                    "name": "kebiasaan_teratur_beribadah",
                                    "options": [
                                        {
                                            "value": "kebiasaan_teratur_beribadah_ya",
                                            "label": "Ya"
                                        },
                                        {
                                            "value": "kebiasaan_teratur_beribadah_tidak",
                                            "label": "Tidak"
                                        }
                                    ]
                                },
                                {
                                    "label": "Keyakinan dan  nilai - nilai pribadi",
                                    "type": "radio",
                                    "name": "keyakinan_dan_nilai_nilai_pribadi",
                                    "options": [
                                        {
                                            "value": "Tidak ada kebutuhan khusus"
                                        },
                                        {
                                            "value": "Ada kebutuhan khusus terkait (tandai pilihan)"
                                        }
                                    ]
                                },
                                {
                                    "label": "a. Perawatan dilakukan oleh dokter berjenis kelamin",
                                    "type": "radio",
                                    "name": "a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin",
                                    "options": [
                                        {
                                            "value": "a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin_perempuan",
                                            "label": "Perempuan"
                                        },
                                        {
                                            "value": "a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin_laki",
                                            "label": "Laki - laki"
                                        }
                                    ]
                                },
                                {
                                    "label": "b. Menolak perawatan hari tertentu",
                                    "type": "radio",
                                    "name": "b_menolak_perawatan_hari_tertentu",
                                    "options": [
                                        {
                                            "value": "b_menolak_perawatan_hari_tertentu_ya",
                                            "label": "Ya (sebutkan hari)"
                                        },
                                        {
                                            "value": "b_menolak_perawatan_hari_tertentu_tidak",
                                            "label": "Tidak"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Sebutkan Hari",
                                    "name": "catatan_sebutkan_hari"
                                },
                                {
                                    "label": "Menolak makanan tertentu",
                                    "type": "radio",
                                    "name": "menolak_makanan_tertentu",
                                    "options": [
                                        {
                                            "value": "Ya (sebutkan)",
                                            "label": "Ya (sebutkan)"
                                        },
                                        {
                                            "value": "Tidak",
                                            "label": "Tidak"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Sebutkan",
                                    "name": "catatan_sebutkan"
                                },
                                {
                                    "type": "input",
                                    "label": "Bahasa yang diakui",
                                    "name": "bahasa_yang_diakui"
                                },
                                {
                                    "label": "Ekonomi",
                                    "type": "radio",
                                    "name": "ekonomi",
                                    "options": [
                                        {
                                            "value": "ekonomi_baik",
                                            "label": "Baik"
                                        },
                                        {
                                            "value": "ekonomi_sedang",
                                            "label": "Sedang"
                                        },
                                        {
                                            "value": "ekonomi_rendah",
                                            "label": "Rendah"
                                        }
                                    ]
                                }
                            ]
                        ]
                    },
                    "8. Pemeriksaan Fisik": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "column_title",
                                    "label": "Pemeriksaan Fisik"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "TD",
                                    "name": "td",
                                    "unit": "mmHG"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Nadi",
                                    "name": "nadi",
                                    "unit": "x/mnt"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Suhu",
                                    "name": "suhu",
                                    "unit": "C"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "BB",
                                    "name": "bb",
                                    "unit": "kg"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "TB",
                                    "name": "tb",
                                    "unit": "cm"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Kesadaran",
                                    "name": "kesadaran",
                                    "unit": "GCS"
                                },
                                {
                                    "label": "Pemeriksaan Lain"
                                },
                                {
                                    "type": "input",
                                    "label": "Golongan Darah",
                                    "name": "golongan_darah"
                                },
                                {
                                    "label": "Penyakit Jantung",
                                    "type": "radio",
                                    "name": "penyakit_jantung",
                                    "options": [
                                        {
                                            "value": "penyakit_jantung_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "penyakit_jantung_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Diabetes",
                                    "type": "radio",
                                    "name": "diabetes",
                                    "options": [
                                        {
                                            "value": "diabetes_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "diabetes_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Haemophilia",
                                    "type": "radio",
                                    "name": "haemophilia",
                                    "options": [
                                        {
                                            "value": "haemophilia_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "haemophilia_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Hepatitis",
                                    "type": "radio",
                                    "name": "hepatitis",
                                    "options": [
                                        {
                                            "value": "hepatitis_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "hepatitis_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Gastritis",
                                    "type": "radio",
                                    "name": "gastritis",
                                    "options": [
                                        {
                                            "value": "gastritis_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "gastritis_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Penyakit Lainnya",
                                    "type": "radio",
                                    "name": "penyakit_lainnya",
                                    "options": [
                                        {
                                            "value": "Tidak Ada"
                                        },
                                        {
                                            "value": "Ada, Menular"
                                        },
                                        {
                                            "value": "Ada, Tidak Menular"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Penyakit Lainnya (isi jika ada penyakit lainnya)",
                                    "name": "penyakit_lainnya_catatan"
                                },
                                {
                                    "label": "Alergi terhadap obat - obatan",
                                    "type": "radio",
                                    "name": "alergi_terhadap_obat_obatan",
                                    "options": [
                                        {
                                            "value": "alergi_terhadap_obat_obatan_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "alergi_terhadap_obat_obatan_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Alergi terhadap obat - obatan (isi jika ada alergi)",
                                    "name": "alergi_terhadap_obat_obatan_catatan"
                                },
                                {
                                    "label": "Alergi terhadap makanan",
                                    "type": "radio",
                                    "name": "alergi_terhadap_makanan",
                                    "options": [
                                        {
                                            "value": "alergi_terhadap_makanan_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "alergi_terhadap_makanan_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Alergi terhadap makanan (isi jika ada alergi)",
                                    "name": "alergi_terhadap_makanan_catatan"
                                },
                                {
                                    "label": "Pasien menggunakan gigi palsu",
                                    "type": "radio",
                                    "name": "pasien_menggunakan_gigi_palsu",
                                    "options": [
                                        {
                                            "name": "pasien_menggunakan_gigi_palsu_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "name": "pasien_menggunakan_gigi_palsu_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                }
                            ]
                        ]
                    },
                    "9. Gizi": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "column_title",
                                    "label": "Skrining Gizi Berdasarkan Nutrisional"
                                },
                                {
                                    "type": "column_title",
                                    "label": "Parameter Skor"
                                },
                                {
                                    "label": "Apakah pasien mengalami penurunan BB yang tidak diinginkan dalam 6 bulan terakhir ?",
                                    "type": "radio",
                                    "name": "apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir",
                                    "options": [
                                        {
                                            "value": "Tidak ada penurunan berat badan = Skor 0"
                                        },
                                        {
                                            "value": "Tidak yakin = Skor 2"
                                        },
                                        {
                                            "value": "Tidak tahu = Skor 2"
                                        },
                                        {
                                            "value": "Terasa baju lebih longgar = Skor 2"
                                        }
                                    ]
                                },
                                {
                                    "label": "Jika ya, berapa penurunan berat badan tersebut",
                                    "type": "radio",
                                    "name": "Jika_ya_berapa_penurunan_berat_badan_tersebut",
                                    "options": [
                                        {
                                            "value": "1 - 5 = Skor 1"
                                        },
                                        {
                                            "value": "6 - 10 = Skor 2"
                                        },
                                        {
                                            "value": "11 - 15 = Skor 3"
                                        },
                                        {
                                            "value": "16 = Skor 4"
                                        }
                                    ]
                                },
                                {
                                    "label": "Pasien dengan diagnosis khusus",
                                    "type": "radio",
                                    "name": "pasien_dengan_diagnosis_khusus",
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
                                    "label": "Total Skor",
                                    "name": "total_skor"
                                },
                                {
                                    "label": "Masalah Keperawatan",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "masalah_keperawatan_gangguan",
                                            "label": "Gangguan rasa nyaman"
                                        },
                                        {
                                            "name": "masalah_keperawatan_nyeri",
                                            "label": "Nyeri"
                                        },
                                        {
                                            "name": "masalah_keperawatan_gangguan_mobilitas",
                                            "label": "Gangguan mobilitas fisik"
                                        },
                                        {
                                            "name": "masalah_keperawatan_risiko_jatuh",
                                            "label": "Risiko Jatuh"
                                        },
                                        {
                                            "name": "masalah_keperawatan_gangguan_nutrisi",
                                            "label": "Nutrisi"
                                        },
                                        {
                                            "name": "masalah_keperawatan_risiko_lainnya",
                                            "label": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Masalah Keperawatan",
                                    "name": "catatan_masalah_keperawatan"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Rencana Asuhan",
                                    "name": "rencana_asuhan"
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
                    }
                }',
                'Oral-Screening-Pediatric-2'
            ]
        );

        // Oral Screening Geriatri
        DB::update(
            'update master_form set fields = ? where id = ?',
            [
                '{
                    "1. Informasi Umum": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "input",
                                    "label": "Oral Screening Terakhir",
                                    "name": "created_at",
                                    "value": "Tes",
                                    "readonly": true,
                                    "class": "form-control-plaintext"
                                },
                                {
                                    "type": "selects.dokter",
                                    "label": "Nama Dokter",
                                    "name": "dokter_id"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Keluhan Utama",
                                    "name": "keluhan_utama"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Obat Yang Rutin Dikonsumsi",
                                    "name": "obat_yang_rutin_dikonsumsi"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Anamnesa",
                                    "name": "anamnesa"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Riwayat Kesehatan",
                                    "name": "riwayat_kesehatan"
                                }
                            ]
                        ]
                    },
                    "2. Pemeriksaan Fisik": {
                        "type": "section",
                        "content": [
                            {
                                "section": "EO (Ekstra Oral)",
                                "content": [
                                    [
                                        {
                                            "label": "Wajah",
                                            "type": "radio",
                                            "name": "wajah_simetris",
                                            "options": [
                                                {
                                                    "value": "Simetris"
                                                },
                                                {
                                                    "value": "Asimetris"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Pipi",
                                            "type": "radio",
                                            "name": "pipi_simetris",
                                            "options": [
                                                {
                                                    "value": "Simetris"
                                                },
                                                {
                                                    "value": "Asimetris"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Bibir",
                                            "type": "radio",
                                            "name": "bibir_simetris",
                                            "options": [
                                                {
                                                    "value": "Simetris"
                                                },
                                                {
                                                    "value": "Asimetris"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Limfenodi",
                                            "type": "radio",
                                            "name": "limfenodi_teraba",
                                            "options": [
                                                {
                                                    "value": "Teraba"
                                                },
                                                {
                                                    "value": "Tidak Teraba"
                                                }
                                            ]
                                        }
                                    ]
                                ]
                            },
                            {
                                "section": "IO (Intra Oral)",
                                "content": [
                                    [
                                        {
                                            "label": "Mukosa Pipi",
                                            "type": "radio",
                                            "name": "mukosa_pipi_sehat",
                                            "options": [
                                                {
                                                    "value": "Sehat"
                                                },
                                                {
                                                    "value": "Ada Kelainan"
                                                }
                                            ]
                                        },
                                        {
                                            "type": "input",
                                            "label": "Lidah",
                                            "name": "lidah"
                                        },
                                        {
                                            "type": "input",
                                            "label": "Mukosa dasar mulut",
                                            "name": "mukosa_dasar_mulut"
                                        }
                                    ]
                                ]
                            },
                            {
                                "section": "Mukosa Mulut",
                                "content": [
                                    [
                                        {
                                            "type": "textarea",
                                            "label": "Odontogram",
                                            "name": "odontogram"
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Deskripsi lesi / kelainan yang ditemukan :",
                                            "name": "mukosa_mulut_deskripsi"
                                        },
                                        {
                                            "label": "Oklusi",
                                            "type": "radio",
                                            "name": "oklusi",
                                            "options": [
                                                {
                                                    "value": "Normal Bite"
                                                },
                                                {
                                                    "value": "Cross Bite"
                                                },
                                                {
                                                    "value": "Steep Bite"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Torus Palatinus",
                                            "type": "radio",
                                            "name": "torus_palatinus",
                                            "options": [
                                                {
                                                    "value": "Tidak Ada"
                                                },
                                                {
                                                    "value": "Kecil Sedang"
                                                },
                                                {
                                                    "value": "Besar"
                                                },
                                                {
                                                    "value": "Multiple"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Torus Mandibularis",
                                            "type": "radio",
                                            "name": "torus_mandibularis",
                                            "options": [
                                                {
                                                    "value": "Tidak Ada"
                                                },
                                                {
                                                    "value": "Sisi Kiri"
                                                },
                                                {
                                                    "value": "Sisi Kanan"
                                                },
                                                {
                                                    "value": "Kedua Sisi"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Palatum",
                                            "type": "radio",
                                            "name": "palatum",
                                            "options": [
                                                {
                                                    "value": "Dalam"
                                                },
                                                {
                                                    "value": "Sedang"
                                                },
                                                {
                                                    "value": "Rendah"
                                                }
                                            ]
                                        },
                                        {
                                            "label": "Diastema",
                                            "type": "radio",
                                            "name": "diastema",
                                            "options": [
                                                {

                                                    "value": "Tidak Ada"
                                                },
                                                {

                                                    "value": "Ada"
                                                }
                                            ]
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Catatan Diastema",
                                            "name": "catatan_diastema"
                                        },
                                        {
                                            "label": "Gigi Anomali",
                                            "type": "radio",
                                            "name": "gigi_anomali",
                                            "options": [
                                                {
                                                    "value": "Tidak Ada"
                                                },
                                                {
                                                    "value": "Ada"
                                                }
                                            ]
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Catatan Gigi Anomali",
                                            "name": "catatan_gigi_anomali"
                                        },
                                        {
                                            "type": "textarea",
                                            "label": "Catatan Lain-lain",
                                            "name": "mukosa_mulut_catatan_lain_lain"
                                        },
                                        {
                                            "type": "input",
                                            "label": "D :",
                                            "name": "d"
                                        },
                                        {
                                            "type": "input",
                                            "label": "M :",
                                            "name": "m"
                                        },
                                        {
                                            "type": "input",
                                            "label": "F :",
                                            "name": "f"
                                        },
                                        {
                                            "type": "input",
                                            "label": "d :",
                                            "name": "d"
                                        },
                                        {
                                            "type": "input",
                                            "label": "e :",
                                            "name": "m"
                                        },
                                        {
                                            "type": "input",
                                            "label": "f :",
                                            "name": "f"
                                        }
                                    ]
                                ]
                            }
                        ]
                    },
                    "3. Mukosa Mulut": {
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
                    "4. Odontogram Awal": {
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
                    "5. Pemeriksaan Penunjang": {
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
                                    "label": "Catatan Lainnya Khusus Radiologi",
                                    "name": "radiologi_catatan_lainnya_khusus"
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
                                    "label": "Catatan Lainnya Khusus Laboratorium",
                                    "name": "laboratorium_catatan_lainnya_khusus"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Hasil Laboratorium",
                                    "name": "hasil_laboratorium"
                                },
                                {
                                    "type": "column_title",
                                    "label": "Diagnosis"
                                },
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
                                    "type": "textarea",
                                    "label": "Masalah Medis",
                                    "name": "masalah_medis"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Masalah Kesehatan",
                                    "name": "masalah_kesehatan"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Rencana Asuhan (Sasaran Terukur)",
                                    "name": "rencana_asuhan"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Instruksi",
                                    "name": "instruksi"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Perencanaan Pemulangan Pasien",
                                    "name": "perencanaan_pemulangan_pasien"
                                }
                            ]
                        ]
                    },
                    "6. Perawat": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "label": "Perawat Skrining Nyeri",
                                    "type": "radio",
                                    "name": "perawat_skrining_nyeri",
                                    "options": [
                                        {
                                            "value": "Tidak Nyeri"
                                        },
                                        {
                                            "value": "Nyeri Kronis"
                                        },
                                        {
                                            "value": "Nyeri Akut"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Skala Nyeri",
                                    "name": "skala_nyeri"
                                },
                                {
                                    "type": "input",
                                    "label": "Durasi",
                                    "name": "durasi"
                                },
                                {
                                    "type": "input",
                                    "label": "Lokasi",
                                    "name": "lokasi"
                                },
                                {
                                    "type": "input",
                                    "label": "Frekuensi",
                                    "name": "frekuensi"
                                },
                                {
                                    "label": "Nyeri Hilang Bila",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "nyeri_hilang_bila_minum_obat",
                                            "label": "Minum Obat"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_mendengar_musik",
                                            "label": "Mendengar Musik"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_istirahat",
                                            "label": "Istirahat"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_berubah_posisi",
                                            "label": "Berubah Posisi / Tidur"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_lain",
                                            "label": "Lain-lain"
                                        },
                                        {
                                            "name": "nyeri_hilang_bila_pemeriksaan",
                                            "label": "Pemeriksaan intensif nyeri:"
                                        }
                                    ]
                                },
                                {
                                    "label": "Perkusi",
                                    "type": "radio",
                                    "name": "perkusi",
                                    "options": [
                                        {
                                            "value": "Sakit"
                                        },
                                        {
                                            "value": "Tidak Sakit"
                                        }
                                    ]
                                },
                                {
                                    "label": "Tes Sensitifitas",
                                    "type": "radio",
                                    "name": "tes_sensitifitas",
                                    "options": [
                                        {
                                            "value": "Sakit"
                                        },
                                        {
                                            "value": "Tidak Sakit"
                                        }
                                    ]
                                },
                                {
                                    "label": "Tes Angin",
                                    "type": "radio",
                                    "name": "tes_angin_sakit",
                                    "options": [
                                        {
                                            "value": "Sakit"
                                        },
                                        {
                                            "value": "Tidak Sakit"
                                        }
                                    ]
                                },
                                {
                                    "label": "Status Fungsional",
                                    "type": "radio",
                                    "name": "status_fungsional",
                                    "options": [
                                        {
                                            "value": "Mandiri"
                                        },
                                        {
                                            "value": "Perlu bantuan, Sebutkan"
                                        },
                                        {
                                            "value": "Ketergantungan total, dilaporkan kedokter pukul"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Status Fungsional (isi jika anda memilih Perlu bantuan, Sebutkan)",
                                    "name": "status_fungsional_catatan"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Ketergantungan Total dilaporkan pada pukul (isi jika terjadi ketergantungan total)",
                                    "name": "status_fungsional_pukul",
                                    "unit": "WIB"
                                },
                                {
                                    "type": "column_title",
                                    "label": "Kebutuhan Edukasi"
                                },
                                {
                                    "label": "a. Bahasa sehari-hari",
                                    "type": "radio",
                                    "name": "a_bahasa_sehari_hari",
                                    "options": [
                                        {
                                            "value": "Indonesia"
                                        },
                                        {
                                            "value": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Bahasa Sehari-hari",
                                    "name": "bahasa_seharihari_catatan_lainnya_khusus"
                                },
                                {
                                    "label": "b. Hambatan belajar",
                                    "type": "radio",
                                    "name": "b_hambatan_belajar",
                                    "options": [
                                        {
                                            "value": "Tidak ada"
                                        },
                                        {
                                            "value": "Lainnya: Bahasa/Penglihatan/Pendengaran/Sensori/Hilang Memori"
                                        }
                                    ]
                                },
                                {
                                    "label": "c. Tingkat Pendidikan",
                                    "type": "radio",
                                    "name": "c_tingkat_pendidikan",
                                    "options": [
                                        {
                                            "value": "SD"
                                        },
                                        {
                                            "value": "SMP"
                                        },
                                        {
                                            "value": "SMA"
                                        },
                                        {
                                            "value": "D3"
                                        },
                                        {
                                            "value": "S1"
                                        },
                                        {
                                            "value": "S2"
                                        },
                                        {
                                            "value": "S3"
                                        }
                                    ]
                                },
                                {
                                    "label": "d. Topik kebutuhan edukasi pasien",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_pengetahuan",
                                            "label": "Pengetahuan tentang penyakit/diagnosis"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_rencana_tindakan_medis",
                                            "label": "Rencana tindakan medis"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_manajemen_nyeri",
                                            "label": "Manajemen nyeri"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_cara_menyikat_gigi",
                                            "label": "Cara menyikat gigi"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_penggunaan",
                                            "label": "Penggunaan obat"
                                        },
                                        {
                                            "name": "d_topik_kebutuhan_edukasi_pasien_lainnya",
                                            "label": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Kebutuhan Edukasi Pasien",
                                    "name": "kebutuhan_edukasi_pasien_catatan_lainnya_khusus"
                                }
                            ]
                        ]
                    },
                    "7. Psiko-Sosio-Spiritual-Ekonomi": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "label": "Status Psikologi",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "status_psikologi_marah",
                                            "label": "Marah"
                                        },
                                        {
                                            "name": "status_psikologi_takut",
                                            "label": "Takut"
                                        },
                                        {
                                            "name": "status_psikologi_cemas",
                                            "label": "Cemas"
                                        },
                                        {
                                            "name": "status_psikologi_depresi",
                                            "label": "Depresi"
                                        },
                                        {
                                            "name": "status_psikologi_gelisah",
                                            "label": "Gelisah"
                                        },
                                        {
                                            "name": "status_psikologi_kecenderungan",
                                            "label": "Kecenderungan Bunuh Diri"
                                        },
                                        {
                                            "name": "status_psikologi_tidak_ada_masalah",
                                            "label": "Tidak Ada Masalah"
                                        },
                                        {
                                            "name": "status_psikologi_lain",
                                            "label": "Lain - lain"
                                        }
                                    ]
                                },
                                {
                                    "label": "Gangguan Jiwa",
                                    "type": "radio",
                                    "name": "gangguan_jiwa",
                                    "options": [
                                        {
                                            "value": "gangguan_jiwa_tidak",
                                            "label": "Tidak"
                                        },
                                        {
                                            "value": "gangguan_jiwa_ya",
                                            "label": "Ya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Keterangan Khusus Gangguan Jiwa:",
                                    "name": "keterangan_khusus_gangguan_jiwa"
                                },
                                {
                                    "label": "Motivasi Menerima Informasi",
                                    "type": "radio",
                                    "name": "motivasi_menerima_informasi",
                                    "options": [
                                        {
                                            "value": "motivasi_menerima_informasi_siap",
                                            "label": "Siap"
                                        },
                                        {
                                            "value": "motivasi_menerima_informasi_ragu",
                                            "label": "Ragu-ragu"
                                        },
                                        {
                                            "value": "motivasi_menerima_informasi_tidak_siap",
                                            "label": "Tidak Siap"
                                        },
                                        {
                                            "value": "motivasi_menerima_informasi_tidak_mau",
                                            "label": "Tidak Mau"
                                        }
                                    ]
                                },
                                {
                                    "label": "Status Pernikahan",
                                    "type": "radio",
                                    "name": "status_pernikahan",
                                    "options": [
                                        {
                                            "value": "status_pernikahan_lajang",
                                            "label": "Lajang"
                                        },
                                        {
                                            "value": "status_pernikahan_menikah",
                                            "label": "Menikah"
                                        },
                                        {
                                            "value": "status_pernikahan_cerai_tinggal",
                                            "label": "Cerai, tinggal Bersama Keluarga"
                                        },
                                        {
                                            "value": "status_pernikahan_cerai_tidak",
                                            "label": "Cerai, tidak tinggal Bersama Keluarga"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Cerai (isi jika status cerai)",
                                    "name": "catatan_status_pernikahan"
                                },
                                {
                                    "label": "Riwayat Kebiasaan",
                                    "type": "radio",
                                    "name": "riwayat_kebiasaan",
                                    "options": [
                                        {
                                            "value": "riwayat_kebiasaan_merokok",
                                            "label": "Merokok"
                                        },
                                        {
                                            "value": "riwayat_kebiasaan_alkohol",
                                            "label": "Alkohol"
                                        },
                                        {
                                            "value": "riwayat_kebiasaan_lainnya",
                                            "label": "Lainnya"
                                        },
                                        {
                                            "value": "riwayat_kebiasaan_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Khusus Riwayat Kebiasaan",
                                    "name": "riwayat_kebiasaan_catatan_lainnya_khusus"
                                },
                                {
                                    "type": "input",
                                    "label": "Jenis dan Jumlah perhari",
                                    "name": "jenis_dan_jumlah_perhari"
                                },
                                {
                                    "label": "Hambatan Fisik",
                                    "type": "radio",
                                    "name": "hambatan_fisik",
                                    "options": [
                                        {
                                            "value": "hambatan_fisik_pendengaran",
                                            "label": "Pendengaran"
                                        },
                                        {
                                            "value": "hambatan_fisik_bicara",
                                            "label": "Bicara"
                                        },
                                        {
                                            "value": "hambatan_fisik_penglihatan",
                                            "label": "Penglihatan"
                                        },
                                        {
                                            "value": "hambatan_fisik_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Hambatan Kognitif",
                                    "type": "radio",
                                    "name": "hambatan_kognitif",
                                    "options": [
                                        {
                                            "value": "hambatan_kognitif_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "hambatan_kognitif_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Hambatan Kognitif (isi jika ada hambatan kognitif)",
                                    "name": "hambatan_kognitif_catatan"
                                },
                                {
                                    "label": "Hambatan Sosial",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "hambatan_sosial_budaya",
                                            "label": "Budaya"
                                        },
                                        {
                                            "name": "hambatan_sosial_kepercayaan",
                                            "label": "Kepercayaan"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Budaya",
                                    "name": "catatan_budaya"
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Kepercayaan",
                                    "name": "catatan_kepercayaan"
                                },
                                {
                                    "label": "Kebiasaan teratur beribadah",
                                    "type": "radio",
                                    "name": "kebiasaan_teratur_beribadah",
                                    "options": [
                                        {
                                            "value": "kebiasaan_teratur_beribadah_ya",
                                            "label": "Ya"
                                        },
                                        {
                                            "value": "kebiasaan_teratur_beribadah_tidak",
                                            "label": "Tidak"
                                        }
                                    ]
                                },
                                {
                                    "label": "Keyakinan dan  nilai - nilai pribadi",
                                    "type": "radio",
                                    "name": "keyakinan_dan_nilai_nilai_pribadi",
                                    "options": [
                                        {
                                            "value": "Tidak ada kebutuhan khusus"
                                        },
                                        {
                                            "value": "Ada kebutuhan khusus terkait (tandai pilihan)"
                                        }
                                    ]
                                },
                                {
                                    "label": "a. Perawatan dilakukan oleh dokter berjenis kelamin",
                                    "type": "radio",
                                    "name": "a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin",
                                    "options": [
                                        {
                                            "value": "a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin_perempuan",
                                            "label": "Perempuan"
                                        },
                                        {
                                            "value": "a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin_laki",
                                            "label": "Laki - laki"
                                        }
                                    ]
                                },
                                {
                                    "label": "b. Menolak perawatan hari tertentu",
                                    "type": "radio",
                                    "name": "b_menolak_perawatan_hari_tertentu",
                                    "options": [
                                        {
                                            "value": "b_menolak_perawatan_hari_tertentu_ya",
                                            "label": "Ya (sebutkan hari)"
                                        },
                                        {
                                            "value": "b_menolak_perawatan_hari_tertentu_tidak",
                                            "label": "Tidak"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Sebutkan Hari",
                                    "name": "catatan_sebutkan_hari"
                                },
                                {
                                    "label": "Menolak makanan tertentu",
                                    "type": "radio",
                                    "name": "menolak_makanan_tertentu",
                                    "options": [
                                        {
                                            "value": "Ya (sebutkan)",
                                            "label": "Ya (sebutkan)"
                                        },
                                        {
                                            "value": "Tidak",
                                            "label": "Tidak"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Sebutkan",
                                    "name": "catatan_sebutkan"
                                },
                                {
                                    "type": "input",
                                    "label": "Bahasa yang diakui",
                                    "name": "bahasa_yang_diakui"
                                },
                                {
                                    "label": "Ekonomi",
                                    "type": "radio",
                                    "name": "ekonomi",
                                    "options": [
                                        {
                                            "value": "ekonomi_baik",
                                            "label": "Baik"
                                        },
                                        {
                                            "value": "ekonomi_sedang",
                                            "label": "Sedang"
                                        },
                                        {
                                            "value": "ekonomi_rendah",
                                            "label": "Rendah"
                                        }
                                    ]
                                }
                            ]
                        ]
                    },
                    "8. Pemeriksaan Fisik": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "column_title",
                                    "label": "Pemeriksaan Fisik"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "TD",
                                    "name": "td",
                                    "unit": "mmHG"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Nadi",
                                    "name": "nadi",
                                    "unit": "x/mnt"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Suhu",
                                    "name": "suhu",
                                    "unit": "C"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "BB",
                                    "name": "bb",
                                    "unit": "kg"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "TB",
                                    "name": "tb",
                                    "unit": "cm"
                                },
                                {
                                    "type": "inputs.measurement",
                                    "label": "Kesadaran",
                                    "name": "kesadaran",
                                    "unit": "GCS"
                                },
                                {
                                    "label": "Pemeriksaan Lain"
                                },
                                {
                                    "type": "input",
                                    "label": "Golongan Darah",
                                    "name": "golongan_darah"
                                },
                                {
                                    "label": "Penyakit Jantung",
                                    "type": "radio",
                                    "name": "penyakit_jantung",
                                    "options": [
                                        {
                                            "value": "penyakit_jantung_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "penyakit_jantung_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Diabetes",
                                    "type": "radio",
                                    "name": "diabetes",
                                    "options": [
                                        {
                                            "value": "diabetes_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "diabetes_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Haemophilia",
                                    "type": "radio",
                                    "name": "haemophilia",
                                    "options": [
                                        {
                                            "value": "haemophilia_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "haemophilia_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Hepatitis",
                                    "type": "radio",
                                    "name": "hepatitis",
                                    "options": [
                                        {
                                            "value": "hepatitis_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "hepatitis_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Gastritis",
                                    "type": "radio",
                                    "name": "gastritis",
                                    "options": [
                                        {
                                            "value": "gastritis_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "gastritis_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "label": "Penyakit Lainnya",
                                    "type": "radio",
                                    "name": "penyakit_lainnya",
                                    "options": [
                                        {
                                            "value": "Tidak Ada"
                                        },
                                        {
                                            "value": "Ada, Menular"
                                        },
                                        {
                                            "value": "Ada, Tidak Menular"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Penyakit Lainnya (isi jika ada penyakit lainnya)",
                                    "name": "penyakit_lainnya_catatan"
                                },
                                {
                                    "label": "Alergi terhadap obat - obatan",
                                    "type": "radio",
                                    "name": "alergi_terhadap_obat_obatan",
                                    "options": [
                                        {
                                            "value": "alergi_terhadap_obat_obatan_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "alergi_terhadap_obat_obatan_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Alergi terhadap obat - obatan (isi jika ada alergi)",
                                    "name": "alergi_terhadap_obat_obatan_catatan"
                                },
                                {
                                    "label": "Alergi terhadap makanan",
                                    "type": "radio",
                                    "name": "alergi_terhadap_makanan",
                                    "options": [
                                        {
                                            "value": "alergi_terhadap_makanan_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "value": "alergi_terhadap_makanan_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Alergi terhadap makanan (isi jika ada alergi)",
                                    "name": "alergi_terhadap_makanan_catatan"
                                },
                                {
                                    "label": "Pasien menggunakan gigi palsu",
                                    "type": "radio",
                                    "name": "pasien_menggunakan_gigi_palsu",
                                    "options": [
                                        {
                                            "name": "pasien_menggunakan_gigi_palsu_ada",
                                            "label": "Ada"
                                        },
                                        {
                                            "name": "pasien_menggunakan_gigi_palsu_tidak_ada",
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                }
                            ]
                        ]
                    },
                    "9. Gizi": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "column_title",
                                    "label": "Skrining Gizi Berdasarkan Nutrisional"
                                },
                                {
                                    "type": "column_title",
                                    "label": "Parameter Skor"
                                },
                                {
                                    "label": "Apakah pasien mengalami penurunan BB yang tidak diinginkan dalam 6 bulan terakhir ?",
                                    "type": "radio",
                                    "name": "apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir",
                                    "options": [
                                        {
                                            "value": "Tidak ada penurunan berat badan = Skor 0"
                                        },
                                        {
                                            "value": "Tidak yakin = Skor 2"
                                        },
                                        {
                                            "value": "Tidak tahu = Skor 2"
                                        },
                                        {
                                            "value": "Terasa baju lebih longgar = Skor 2"
                                        }
                                    ]
                                },
                                {
                                    "label": "Jika ya, berapa penurunan berat badan tersebut",
                                    "type": "radio",
                                    "name": "Jika_ya_berapa_penurunan_berat_badan_tersebut",
                                    "options": [
                                        {
                                            "value": "1 - 5 = Skor 1"
                                        },
                                        {
                                            "value": "6 - 10 = Skor 2"
                                        },
                                        {
                                            "value": "11 - 15 = Skor 3"
                                        },
                                        {
                                            "value": "16 = Skor 4"
                                        }
                                    ]
                                },
                                {
                                    "label": "Pasien dengan diagnosis khusus",
                                    "type": "radio",
                                    "name": "pasien_dengan_diagnosis_khusus",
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
                                    "label": "Total Skor",
                                    "name": "total_skor"
                                },
                                {
                                    "label": "Masalah Keperawatan",
                                    "type": "checkbox",
                                    "options": [
                                        {
                                            "name": "masalah_keperawatan_gangguan",
                                            "label": "Gangguan rasa nyaman"
                                        },
                                        {
                                            "name": "masalah_keperawatan_nyeri",
                                            "label": "Nyeri"
                                        },
                                        {
                                            "name": "masalah_keperawatan_gangguan_mobilitas",
                                            "label": "Gangguan mobilitas fisik"
                                        },
                                        {
                                            "name": "masalah_keperawatan_risiko_jatuh",
                                            "label": "Risiko Jatuh"
                                        },
                                        {
                                            "name": "masalah_keperawatan_gangguan_nutrisi",
                                            "label": "Nutrisi"
                                        },
                                        {
                                            "name": "masalah_keperawatan_risiko_lainnya",
                                            "label": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Masalah Keperawatan",
                                    "name": "catatan_masalah_keperawatan"
                                },
                                {
                                    "type": "textarea",
                                    "label": "Rencana Asuhan",
                                    "name": "rencana_asuhan"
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
                    }
                }
                ',
                'Oral-Screening-Geriatri-2'
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
