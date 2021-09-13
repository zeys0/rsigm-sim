<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRadiologiImageLabelDiTabInformation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::update('update master_form set fields = ? where id = ?', ['{
            "1. Informasi": {
                "type": "normal",
                "content": [
                    [
                        {
                            "type": "input",
                            "label": "Nomor RM",
                            "name": "nomor_rm",
                            "readonly": true
                        },
                        {
                            "type": "input",
                            "label": "Nama Pasien",
                            "name": "nama",
                            "readonly": true
                        },
                        {
                            "type": "input",
                            "label": "Jenis Pemeriksaan Radiologi",
                            "name": "teknik_radiologi_nama",
                            "readonly": true
                        },
                        {
                            "type": "lists.riwayat_dosis_radiologi"
                        },
                        {
                            "type": "inputs.measurement",
                            "label": "Riwayat Dosis",
                            "name": "dosis",
                            "unit": "msv"
                        },
                        {
                            "type": "checkbox",
                            "options": [
                                {"label": "Rontgen sudah dilakukan", "name": "rontgen_done"}
                            ]
                        },
                        {
                            "type": "checkbox",
                            "options": [
                                {"label": "Foto rontgen sudah diambil", "name": "rontgen_taken"}
                            ]
                        },
                        {
                            "type": "image",
                            "label": "Gambar Radiologi (Max 8MB)",
                            "name": "radiologi_image"
                        },
                        {
                            "type": "lists.image_list_radiologi"
                        }
                    ]
                ]
            },
            "2. Interpretasi": {
                "type": "normal",
                "content": [
                    [
                        {
                            "type": "selects.dokter",
                            "label": "Dokter Interpretasi",
                            "name": "dokter_interpretasi"
                        },
                        {
                            "type": "textarea",
                            "label": "Kesan",
                            "name": "interpretasi_kesan"
                        },
                        {
                            "type": "textarea",
                            "label": "Data Interpretasi",
                            "name": "interpretasi_data"
                        },
                        {
                            "type": "textarea",
                            "label": "Radio Diagnosis",
                            "name": "interpretasi_suspek"
                        },
                        {
                            "type": "textarea",
                            "label": "Diagnosa Banding",
                            "name": "interpretasi_banding"
                        },
                        {
                            "type": "checkbox",
                            "options": [
                                {"label": "Interpretasi sudah final", "name": "interpretation_done"}
                            ]
                        }
                    ]
                ]
            },
            "3. Tindakan": {
                "type": "tindakanradiologi",
                "content": []
            }
        }', 'Radiologi-Normal-1']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::update('update master_form set fields = ? where id = ?', ['{
            "1. Informasi": {
                "type": "normal",
                "content": [
                    [
                        {
                            "type": "input",
                            "label": "Nomor RM",
                            "name": "nomor_rm",
                            "readonly": true
                        },
                        {
                            "type": "input",
                            "label": "Nama Pasien",
                            "name": "nama",
                            "readonly": true
                        },
                        {
                            "type": "input",
                            "label": "Jenis Pemeriksaan Radiologi",
                            "name": "teknik_radiologi_nama",
                            "readonly": true
                        },
                        {
                            "type": "lists.riwayat_dosis_radiologi"
                        },
                        {
                            "type": "inputs.measurement",
                            "label": "Riwayat Dosis",
                            "name": "dosis",
                            "unit": "msv"
                        },
                        {
                            "type": "checkbox",
                            "options": [
                                {"label": "Rontgen sudah dilakukan", "name": "rontgen_done"}
                            ]
                        },
                        {
                            "type": "checkbox",
                            "options": [
                                {"label": "Foto rontgen sudah diambil", "name": "rontgen_taken"}
                            ]
                        },
                        {
                            "type": "image",
                            "label": "Gambar Radiologi",
                            "name": "radiologi_image"
                        },
                        {
                            "type": "lists.image_list_radiologi"
                        }
                    ]
                ]
            },
            "2. Interpretasi": {
                "type": "normal",
                "content": [
                    [
                        {
                            "type": "selects.dokter",
                            "label": "Dokter Interpretasi",
                            "name": "dokter_interpretasi"
                        },
                        {
                            "type": "textarea",
                            "label": "Kesan",
                            "name": "interpretasi_kesan"
                        },
                        {
                            "type": "textarea",
                            "label": "Data Interpretasi",
                            "name": "interpretasi_data"
                        },
                        {
                            "type": "textarea",
                            "label": "Radio Diagnosis",
                            "name": "interpretasi_suspek"
                        },
                        {
                            "type": "textarea",
                            "label": "Diagnosa Banding",
                            "name": "interpretasi_banding"
                        },
                        {
                            "type": "checkbox",
                            "options": [
                                {"label": "Interpretasi sudah final", "name": "interpretation_done"}
                            ]
                        }
                    ]
                ]
            },
            "3. Tindakan": {
                "type": "tindakanradiologi",
                "content": []
            }
        }', 'Radiologi-Normal-1']);
    }
}
