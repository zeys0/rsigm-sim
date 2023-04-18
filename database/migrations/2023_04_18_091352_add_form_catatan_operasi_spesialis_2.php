<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddFormCatatanOperasiSpesialis2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::update('UPDATE master_form SET fields = ? WHERE id = ?', [
            '{
                "1. Assesment Awal": {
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
                                "name": "keluhan_utama_spesialis"
                            }
                        ]
                    ]
                },
                "2. Mukosa Mulut": {
                    "type": "mukosa",
                    "content": []
                },
                "3. Odontogram": {
                    "type": "odontogram",
                    "content": []
                },
                "4. CPPT": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Subjective",
                                "name": "subjective"
                            },
                            {
                                "type": "textarea",
                                "label": "Objective",
                                "name": "objective"
                            },
                            {
                                "type": "selects.diagnosa",
                                "label": "Assesment / Diagnosa Utama",
                                "name": "assesment"
                            },
                            {
                                "type": "selects.diagnosa",
                                "label": "Assesment / Diagnosa Tambahan",
                                "name": "assesment_tambahan"
                            },
                            {
                                "type": "textarea",
                                "label": "Planning",
                                "name": "planning"
                            },
                            {
                                "type": "textarea",
                                "label": "DD",
                                "name": "dd"
                            }
                        ]
                    ]
                },
                "5. Tindakan": {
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
                "6. Resep": {
                    "type": "resep",
                    "content": []
                },
                "7. Jadwal Kontrol": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "input",
                                "label": "Tanggal Kontrol",
                                "name": "tanggal_kontrol",
                                "class": "tanggal"
                            },
                            {
                                "type": "input",
                                "label": "Jam Kontrol",
                                "name": "jam_kontrol",
                                "class": ""
                            },
                            {
                                "type": "textarea",
                                "label": "Keterangan",
                                "name": "kontrol_keterangan"
                            }
                        ]
                    ]
                },
                "8. Catatan Operasi": {
                    "type": "catatanoperasispesialis",
                    "content": [
                        {
                            "Informasi Umum": [
                                {
                                    "type": "input",
                                    "label": "Nomor RM",
                                    "name": "catatan_operasi_nomor_rm_informasi_umum",
                                    "readonly": true
                                },
                                {
                                    "type": "input",
                                    "label": "Nama",
                                    "name": "catatan_operasi_name_informasi_umum",
                                    "readonly": true
                                },
                                {
                                    "type": "input",
                                    "label": "Tanggal Lahir",
                                    "name": "catatan_operasi_tanggal_lahir_infromasi_umum",
                                    "readonly": true
                                }
                            ]
                        },
                        {
                            "Laporan Operasi Minor": [
                                {
                                    "type": "input",
                                    "label": "Tanggal",
                                    "name": "catatan_operasi_tanggal_laporan_operasi_minor",
                                    "class": "tanggal"
                                },
                                {
                                    "type": "input",
                                    "label": "Diagnosa Pra Bedah",
                                    "name": "catatan_operasi_diagnosa_pra_bedah_laporan_operasi_minor"
                                },
                                {
                                    "type": "input",
                                    "label": "Tindakan Bedah",
                                    "name": "catatan_operasi_tindakan_bedah_laporan_operasi_minor"
                                },
                                {
                                    "type": "input",
                                    "label": "Diagnosa Post Bedah",
                                    "name": "catatan_operasi_diagnosa_post_bedah_laporan_operasi_minor"
                                },
                                {
                                    "type": "selects.dokter",
                                    "label": "Dokter",
                                    "name": "catatan_operasi_dokter_laporan_operasi_minor"
                                },
                                {
                                    "type": "selects.perawat",
                                    "label": "Perawat",
                                    "name": "catatan_operasi_perawat_laporan_operasi_minor"
                                },
                                {
                                    "type": "input",
                                    "label": "Sirkaler",
                                    "name": "catatan_operasi_sirkaler_laporan_operasi_minor"
                                }
                            ]
                        },
                        {
                            "PRA Bedah (Assesmen)": [
                                {
                                    "type": "input",
                                    "label": "Data Subyektif",
                                    "name": "catatan_operasi_data_subyektif_pra_bedah"
                                },
                                {
                                    "type": "input",
                                    "label": "Data Obyektif",
                                    "name": "catatan_operasi_data_obyektif_pra_bedah"
                                },
                                {
                                    "type": "input",
                                    "label": "Diagnosa Pre Bedah",
                                    "name": "catatan_operasi_diagnosa_pre_bedah_pra_bedah"
                                },
                                {
                                    "type": "input",
                                    "label": "Rencana Tindakan Bedah",
                                    "name": "catatan_operasi_rencana_tindakan_bedah_pra_bedah"
                                },
                                {
                                    "type": "input",
                                    "label": "Tanggal",
                                    "name": "catatan_operasi_tanggal_pra_bedah",
                                    "class": "tanggal"
                                },
                                {
                                    "type": "time",
                                    "label": "Jam",
                                    "name": "catatan_operasi_jam_pra_bedah"
                                },
                                {
                                    "type": "number",
                                    "label": "Estimasi Lama Tindakan (menit)",
                                    "name": "catatan_operasi_estimasi_lama_tindakan_pra_bedah"
                                },
                                {
                                    "type": "checkbox",
                                    "label": "Ruang Tindakan",
                                    "options": [
                                        {
                                            "name": "catatan_operasi_checkbox_ruang_tindakan_pra_bedah",
                                            "label": "Ok Minor"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Ruang Tindakan",
                                    "name": "catatan_operasi_ruang_tindakan_pra_bedah"
                                }
                            ]
                        },
                        {
                            "Post Bedah (Assesment)": [
                                {
                                    "type": "checkbox",
                                    "label": "Jenis Operasi",
                                    "options": [
                                        {
                                            "name": "catatan_operasi_cb_jenis_operasi_cito_post_bedah",
                                            "label": "Cito"
                                        },
                                        {
                                            "name": "catatan_operasi_cb_jenis_operasi_elektif_post_bedah",
                                            "label": "Elektif"
                                        },
                                        {
                                            "name": "catatan_operasi_cb_jenis_operasi_lainnya_post_bedah",
                                            "label": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Jenis Operasi Khusus Lainnya",
                                    "name": "catatan_operasi_jenis_operasi_lainnya_post_bedah"
                                },
                                {
                                    "type": "input",
                                    "label": "Ruang Tindakan",
                                    "name": "catatan_operasi_ruang_tindakan_post_bedah"
                                },
                                {
                                    "type": "time",
                                    "label": "Jam Tindakan Dimulai",
                                    "name": "catatan_operasi_jam_tindakan_dimulai_post_bedah"
                                },
                                {
                                    "type": "time",
                                    "label": "Jam Tindakan Selesai",
                                    "name": "catatan_operasi_jam_tindakan_selesai_post_bedah"
                                },
                                {
                                    "type": "number",
                                    "label": "Lama Tindakan (menit)",
                                    "name": "catatan_operasi_lama_tindakan_post_bedah"
                                },
                                {
                                    "type": "checkbox",
                                    "label": "Spesimen Yang Diambil",
                                    "options": [
                                        {
                                            "name": "catatan_operasi_cb_spesimen_yang_diambil_jaringan_post_bedah",
                                            "label": "Jaringan"
                                        },
                                        {
                                            "name": "catatan_operasi_cb_spesimen_yang_diambil_cairan_post_bedah",
                                            "label": "Cairan"
                                        },
                                        {
                                            "name": "catatan_operasi_cb_spesimen_yang_diambil_lainnya_post_bedah",
                                            "label": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Spesimen Yang Diambil",
                                    "name": "catatan_operasi_spesimen_yang_diambil_ke_post_bedah"
                                },
                                {
                                    "type": "checkbox",
                                    "label": "Spesimen Dikirim ke",
                                    "options": [
                                        {
                                            "name": "catatan_operasi_cb_spesimen_dikirim_ke_patologi_anatomi_post_bedah",
                                            "label": "Patologi Anatomi"
                                        },
                                        {
                                            "name": "catatan_operasi_cb_spesimen_dikirim_ke_lainnya_post_bedah",
                                            "label": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan Lainnya Spesimen Dikirim ke",
                                    "name": "catatan_operasi_spesimen_dikirim_ke_post_bedah"
                                },
                                {
                                    "type": "input",
                                    "label": "No. Reg / Stiker Implan",
                                    "name": "catatan_operasi_no_reg_stiker_implan_post_bedah"
                                },
                                {
                                    "type": "input",
                                    "label": "Prosedur Operasi",
                                    "name": "catatan_operasi_prosedur_operasi_post_bedah"
                                },
                                {
                                    "type": "radio",
                                    "label": "Komplikasi Selama Operasi",
                                    "name": "catatan_operasi_cb_komplikasi_selama_operasi_post_bedah",
                                    "options": [
                                        {
                                            "label": "Tidak ada"
                                        },
                                        {
                                            "label": "Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Komplikasi Selama Operasi (Jika ada)",
                                    "name": "catatan_operasi_komplikasi_selama_operasi_post_bedah"
                                },
                                {
                                    "type": "number",
                                    "label": "Jumlah Pendarahan (ml)",
                                    "name": "catatan_operasi_jumlah_pendarahan_post_bedah"
                                }
                            ]
                        },
                        {
                            "Informasi Umum (Hal. 2)": [
                                {
                                    "type": "input",
                                    "label": "Tanggal",
                                    "name": "catatan_operasi_tanggal_informasi_umum_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Diagnosa Pra Bedah",
                                    "name": "catatan_operasi_diagnosa_pra_bedah_informasi_umum_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Tindakan Bedah",
                                    "name": "catatan_operasi_tindakan_bedah_informasi_umum_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Diagnosa Post Bedah",
                                    "name": "catatan_operasi_diagnosa_post_bedah_informasi_umum_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Dokter",
                                    "name": "catatan_operasi_dokter_informasi_umum_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Assisten",
                                    "name": "catatan_operasi_assisten_informasi_umum_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Asisten Operator 2",
                                    "name": "catatan_operasi_assisten_operator_2_informasi_umum_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Sirkuler",
                                    "name": "catatan_operasi_sirkuler_informasi_umum_hal_2"
                                },
                                {
                                    "type": "time",
                                    "label": "Pre Anestesi (jam)",
                                    "name": "catatan_operasi_pre_anestesi_informasi_umum_hal_2"
                                }
                            ]
                        },
                        {
                            "Riwayat Pasien (Hal. 2)": [
                                {
                                    "type": "radio",
                                    "label": "Riwayat Operasi",
                                    "name": "catatan_operasi_cb_riwayat_operasi_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Iya"
                                        },
                                        {
                                            "label": "Tidak"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Penyakit Yang Pernah Diderita",
                                    "name": "catatan_operasi_penyakit_yang_pernah_didertia_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "radio",
                                    "label": "Asma",
                                    "name": "catatan_operasi_cb_asma_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Tidak"
                                        },
                                        {
                                            "label": "Iya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Keterangan Asma Jika Iya",
                                    "name": "catatan_operasi_asma_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "radio",
                                    "label": "Alergi",
                                    "name": "catatan_operasi_cb_alergi_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Tidak"
                                        },
                                        {
                                            "label": "Iya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Keterangan Alergi Jika Iya",
                                    "name": "catatan_operasi_alergi_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "radio",
                                    "label": "Angina",
                                    "name": "catatan_operasi_cb_angina_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Tidak"
                                        },
                                        {
                                            "label": "Iya"
                                        }
                                    ]
                                },
                                {
                                    "type": "radio",
                                    "label": "Kejang",
                                    "name": "catatan_operasi_cb_kejang_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Tidak"
                                        },
                                        {
                                            "label": "Iya"
                                        }
                                    ]
                                },
                                {
                                    "type": "radio",
                                    "label": "Diabetes",
                                    "name": "catatan_operasi_cb_diabetes_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Tidak"
                                        },
                                        {
                                            "label": "Iya"
                                        }
                                    ]
                                },
                                {
                                    "type": "number",
                                    "label": "Nilai GDS",
                                    "name": "catatan_operasi_nilai_gds_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "radio",
                                    "label": "Hipertensi",
                                    "name": "catatan_operasi_cb_hipertensi_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Tidak"
                                        },
                                        {
                                            "label": "Iya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Keterangan Hipertensi Jika Iya",
                                    "name": "catatan_operasi_hipertensi_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "radio",
                                    "label": "Alkohol",
                                    "name": "catatan_operasi_cb_alkohol_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Tidak"
                                        },
                                        {
                                            "label": "Iya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Keterangan Alkohol Jika Iya",
                                    "name": "catatan_operasi_alkohol_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "radio",
                                    "label": "Merokok",
                                    "name": "catatan_operasi_cb_merokok_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Tidak"
                                        },
                                        {
                                            "label": "Iya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Keterangan Merokok Jika Iya",
                                    "name": "catatan_operasi_merokok_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "radio",
                                    "label": "Gastritis",
                                    "name": "catatan_operasi_cb_gastritis_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Tidak"
                                        },
                                        {
                                            "label": "Iya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Keterangan Gastritis Jika Iya",
                                    "name": "catatan_operasi_gastritis_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Lain-lain",
                                    "name": "catatan_operasi_lain_lain_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Kesadaran E",
                                    "name": "catatan_operasi_kesadaran_e_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Kesadaran M",
                                    "name": "catatan_operasi_kesadaran_m_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Kesadaran V",
                                    "name": "catatan_operasi_kesadaran_v_riwayat_pasien_hal_2"
                                },
                                {
                                    "type": "select",
                                    "label": "Skor Nyeri",
                                    "name": "catatan_operasi_skor_nyeri_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "value": 0
                                        },
                                        {
                                            "value": 1
                                        },
                                        {
                                            "value": 2
                                        },
                                        {
                                            "value": 3
                                        },
                                        {
                                            "value": 4
                                        },
                                        {
                                            "value": 5
                                        },
                                        {
                                            "value": 6
                                        },
                                        {
                                            "value": 7
                                        },
                                        {
                                            "value": 8
                                        },
                                        {
                                            "value": 9
                                        },
                                        {
                                            "value": 10
                                        }
                                    ]
                                },
                                {
                                    "type": "radio",
                                    "label": "Keterangan Nyeri",
                                    "name": "catatan_operasi_cb_keterangan_nyeri_riwayat_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Tidak Nyeri"
                                        },
                                        {
                                            "label": "Nyeri Ringan"
                                        },
                                        {
                                            "label": "Nyeri Sedang"
                                        },
                                        {
                                            "label": "Nyeri Berat"
                                        }
                                    ]
                                }
                            ]
                        },
                        {
                            "Tanda Vital (Hal. 2)": [
                                {
                                    "type": "input",
                                    "label": "TD (mmhg)",
                                    "name": "catatan_operasi_td_tanda_vital_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "HR (x/mnt)",
                                    "name": "catatan_operasi_hr_tanda_vital_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "RR (x/menit)",
                                    "name": "catatan_operasi_rr_tanda_vital_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Berat Badan (kg)",
                                    "name": "catatan_operasi_berat_badan_tanda_vital_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Tinggi Badan (cm)",
                                    "name": "catatan_operasi_tinggi_badan_tanda_vital_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Buka Mulut",
                                    "name": "catatan_operasi_buka_mulut_tanda_vital_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Gigi",
                                    "name": "catatan_operasi_gigi_tanda_vital_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Leher",
                                    "name": "catatan_operasi_leher_tanda_vital_hal_2"
                                }
                            ]
                        },
                        {
                            "Pemeriksaan Penunjang (Hal. 2)": [
                                {
                                    "type": "radio",
                                    "label": "Laboratorium",
                                    "name": "catatan_operasi_laboratorium_pemeriksaan_penunjang_hal_2",
                                    "options": [
                                        {
                                            "label": "Ada dan Terlampir"
                                        },
                                        {
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "radio",
                                    "label": "Rontgen",
                                    "name": "catatan_operasi_rontgen_pemeriksaan_penunjang_hal_2",
                                    "options": [
                                        {
                                            "label": "Ada dan Terlampir"
                                        },
                                        {
                                            "label": "Tidak Ada"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Lain-lain",
                                    "name": "catatan_operasi_lain_lain_pemeriksaan_penunjang_hal_2"
                                },
                                {
                                    "type": "radio",
                                    "label": "ASA",
                                    "name": "catatan_operasi_asa_pemeriksaan_penunjang_hal_2",
                                    "options": [
                                        {
                                            "label": "ASA I"
                                        },
                                        {
                                            "label": "ASA II"
                                        },
                                        {
                                            "label": "ASA III"
                                        },
                                        {
                                            "label": "ASA IV"
                                        },
                                        {
                                            "label": "ASA V"
                                        },
                                        {
                                            "label": "ASA VI"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Pre - Premedikasi",
                                    "name": "catatan_operasi_pre_premedikasi_pemeriksaan_penunjang_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Intra - Jenis Anestesi Lokal",
                                    "name": "catatan_operasi_intra_jenis_anestesi_lokal_pemeriksaan_penunjang_hal_2"
                                },
                                {
                                    "type": "radio",
                                    "label": "Pos - Rencana Perawatan",
                                    "name": "catatan_operasi_pos_rencana_perawatan_pemeriksaan_penunjang_hal_2",
                                    "options": [
                                        {
                                            "label": "Rawat Jalan"
                                        },
                                        {
                                            "label": "Rawat Inap"
                                        },
                                        {
                                            "label": "Highcare Unit"
                                        },
                                        {
                                            "label": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Pos - Rencana Perawatan Lainnya",
                                    "name": "catatan_operasi_pos_rencana_perawatan_lainnya_pemeriksaan_penunjang_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan",
                                    "name": "catatan_operasi_catatan_pemeriksaan_penunjang_hal_2"
                                },
                                {
                                    "type": "time",
                                    "label": "Intra Anestesi (jam)",
                                    "name": "catatan_operasi_intra_anestesi_pemeriksaan_penunjang_hal_2"
                                }
                            ]
                        },
                        {
                            "Kondisi Pasien (Hal. 2)": [
                                {
                                    "type": "radio",
                                    "label": "Posisi Pasien",
                                    "name": "catatan_operasi_posisi_pasien_kondisi_pasien_hal_2",
                                    "options": [
                                        {
                                            "label": "Semi fowler"
                                        },
                                        {
                                            "label": "Fowler"
                                        },
                                        {
                                            "label": "Supine"
                                        },
                                        {
                                            "label": "Lainnya"
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Posisi Pasien Lainnya",
                                    "name": "catatan_operasi_posisi_pasien_lainnya_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Obat, Dosis, Teknik",
                                    "name": "catatan_operasi_obat_dosis_teknik_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "number",
                                    "label": "Pendarahan (cc)",
                                    "name": "catatan_operasi_pendarahan_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "number",
                                    "label": "TD (mmhg)",
                                    "name": "catatan_operasi_td_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "number",
                                    "label": "HR (x/mnt)",
                                    "name": "catatan_operasi_hr_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "number",
                                    "label": "RR (x/menit)",
                                    "name": "catatan_operasi_rr_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "number",
                                    "label": "S (oC)",
                                    "name": "catatan_operasi_s_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan",
                                    "name": "catatan_operasi_catatan_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Bila Konversi Anestesi",
                                    "name": "catatan_operasi_bila_konversi_anestesi_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Bila Konversi Anestesi - Ke",
                                    "name": "catatan_operasi_bila_konversi_anestesi_ke_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "time",
                                    "label": "Bila Konversi Anestesi - Pada Jam",
                                    "name": "catatan_operasi_bila_konversi_anestesi_pada_jam_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Bila Konversi Anestesi - Oleh Dokter",
                                    "name": "catatan_operasi_bila_konversi_anestesi_oleh_dokter_kondisi_pasien_hal_2"
                                },
                                {
                                    "type": "time",
                                    "label": "Post Anestesi (jam)",
                                    "name": "catatan_operasi_post_anestesi_kondisi_pasien_hal_2"
                                }
                            ]
                        },
                        {
                            "Tanda Vital (Hal. 2)": [
                                {
                                    "type": "number",
                                    "label": "TD (mmhg)",
                                    "name": "catatan_operasi_td_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "number",
                                    "label": "HR (x/mnt)",
                                    "name": "catatan_operasi_hr_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "number",
                                    "label": "RR (x/menit)",
                                    "name": "catatan_operasi_rr_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "number",
                                    "label": "S (oC)",
                                    "name": "catatan_operasi_s_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Instruksi: Posisi Pasien",
                                    "name": "catatan_operasi_intruksi_posisi_pasien_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Instruksi: Antibiotik",
                                    "name": "catatan_operasi_instruksi_antibiotik_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Instruksi: Analgetik",
                                    "name": "catatan_operasi_instruksi_analgetik_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Instruksi: Antiemetik",
                                    "name": "catatan_operasi_instruksi_antiemetik_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "input",
                                    "label": "Instruksi: Lain-lain",
                                    "name": "catatan_operasi_instruksi_lain_lain_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "radio",
                                    "label": "Keterangan Tingkat Pain",
                                    "name": "catatan_operasi_keterangan_tanda_vital_2_hal_2",
                                    "options": [
                                        {
                                            "value": 0
                                        },
                                        {
                                            "value": 1
                                        },
                                        {
                                            "value": 2
                                        },
                                        {
                                            "value": 3
                                        },
                                        {
                                            "value": 4
                                        },
                                        {
                                            "value": 5
                                        },
                                        {
                                            "value": 6
                                        },
                                        {
                                            "value": 7
                                        },
                                        {
                                            "value": 8
                                        },
                                        {
                                            "value": 9
                                        },
                                        {
                                            "value": 10
                                        }
                                    ]
                                },
                                {
                                    "type": "input",
                                    "label": "Catatan",
                                    "name": "catatan_operasi_catatan_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "selects.dokter",
                                    "label": "Dokter",
                                    "name": "catatan_operasi_dokter_tanda_vital_2_hal_2"
                                },
                                {
                                    "type": "selects.perawat",
                                    "label": "Perawat",
                                    "name": "catatan_operasi_perawat_tanda_vital_2_hal_2"
                                }
                            ]
                        }
                    ]
                }
            }',
            'Spesialis-2'
        ]);
    }
    
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::update('UPDATE master_form SET fields = ? WHERE id = ?', [
            '{
                "1. Assesment Awal": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "label": "Spesialis",
                                "type": "radio",
                                "name": "poli_spesialis",
                                "options": [
                                    {
                                        "value": "Poli Dokter Gigi Umum",
                                        "label": "Poli Dokter Gigi Umum"
                                    },
                                    {
                                        "value": "Poli Penodonsia",
                                        "label": "Poli Penodonsia"
                                    },
                                    {
                                        "value": "Poli Prostodonsia",
                                        "label": "Poli Prostodonsia"
                                    },
                                    {
                                        "value": "Poli Bedah Mulut",
                                        "label": "Poli Bedah Mulut"
                                    },
                                    {
                                        "value": "Poli Penyakit Mulut",
                                        "label": "Poli Penyakit Mulut"
                                    },
                                    {
                                        "value": "Poli Orthodonsia",
                                        "label": "Poli Orthodonsia"
                                    },{
                                        "value": "Poli Konservasi Gigi",
                                        "label": "Poli Konservasi Gigi"
                                    },
                                    {
                                        "value": "Poli Kedokteran Gigi",
                                        "label": "Poli Kedokteran Gigi"
                                    },
                                    {
                                        "value": "Poli Anak",
                                        "label": "Poli Anak"
                                    }
                                ]
                            },
                            {
                                "type": "selects.dokter",
                                "label": "Nama Dokter",
                                "name": "spesialis_dokterid"
                            },
                            {
                                "type": "selects.dokter",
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
                "2. Mukosa Mulut": {
                    "type": "mukosa",
                    "content": [
                    ]
                },
                "3. Odontogram": {
                    "type": "odontogram",
                    "content": [
                    ]
                },
                "4. Pengkajian Medis": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "textarea",
                                "label": "Subjective",
                                "name": "subjective"
                            },
                            {
                                "type": "textarea",
                                "label": "Objective",
                                "name": "objective"
                            },
                            {
                                "type": "select",
                                "label": "Assesment",
                                "name": "assesment",
                                "multiple": true,
                                "options": [
                                    {
                                        "value": "Pilihan 1"
                                    },
                                    {
                                        "value": "Pilihan 2"
                                    }
                                ]
                            },
                            {
                                "type": "select",
                                "label": "Planning",
                                "name": "planning",
                                "multiple": true,
                                "options": [
                                    {
                                        "value": "Pilihan 1"
                                    },
                                    {
                                        "value": "Pilihan 2"
                                    }
                                ]
                            }
                        ]
                    ]
                },
                "5. Resep": {
                    "type": "resep",
                    "content": []
                },
                "6. Jadwal Kontrol": {
                    "type": "normal",
                    "content": [
                        [
                            {
                                "type": "input",
                                "label": "Tanggal Kontrol",
                                "name": "tanggal_kontrol",
                                "class": "tanggal"
                            },
                            {
                                "type": "input",
                                "label": "Jam Kontrol",
                                "name": "jam_kontrol",
                                "class": "jam"
                            },
                            {
                                "type": "textarea",
                                "label": "Keterangan",
                                "name": "kontrol_keterangan"
                            }
                        ]
                    ]
                }
            }',
            'Spesialis-2'
        ]);
    }
}
