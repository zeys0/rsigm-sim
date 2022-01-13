<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddMasterFormLabDentalCekat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::insert('insert into master_form (fields, id) values (?, ?)', ['{
            "1. Form Order": {
                "type": "normal",
                "content": [
                    [
                        {
                            "type": "tabs.tab_content_odontogram_lab_dental"
                        },
                        {
                            "label": "Type of work",
                            "type": "checkbox",
                            "options": [
                                {
                                    "label": "Crown",
                                    "name": "type_of_work_crown",
                                    "value": "type_of_work_crown"
                                },
                                {
                                    "label": "Briged",
                                    "name": "type_of_work_briged",
                                    "value": "type_of_work_briged"
                                },
                                {
                                    "label": "Inlay",
                                    "name": "type_of_work_inlay",
                                    "value": "type_of_work_inlay"
                                },
                                {
                                    "label": "Onlay",
                                    "name": "type_of_work_onlay",
                                    "value": "type_of_work_onlay"
                                },
                                {
                                    "label": "Veneer",
                                    "name": "type_of_work_veneer",
                                    "value": "type_of_work_veneer"
                                },
                                {
                                    "label": "Maryland bridge",
                                    "name": "type_of_work_marryland_bridge",
                                    "value": "type_of_work_marryland_bridge"
                                }
                            ]
                        },
                        {
                            "type": "textarea",
                            "label": "Deskripsi singkat",
                            "name": "type_of_work_deskripsi_singkat"
                        },
                        {
                            "label": "Temporary Reconstruction PMMA",
                            "type": "checkbox",
                            "options": [
                                {
                                    "label": "Acryl Crown/Bridge",
                                    "name": "temporary_acryl_crown",
                                    "value": "temporary_acryl_crown"
                                }
                            ]
                        },
                        {
                            "label": "Reconstruction",
                            "type": "checkbox",
                            "options": [
                                {
                                    "label": "Full Contour Zirconia",
                                    "name": "reconstruction_full_contour",
                                    "value": "reconstruction_full_contour"
                                },
                                {
                                    "label": "Zirconia Inlay/Onlay",
                                    "name": "reconstruction_zirconia_inlay",
                                    "value": "reconstruction_zirconia_inlay"
                                },
                                {
                                    "label": "Zirconia Maryland Bridge",
                                    "name": "reconstruction_zirconia_maryland",
                                    "value": "reconstruction_zirconia_maryland"
                                },
                                {
                                    "label": "Porcelain Fused to Zirconia",
                                    "name": "reconstruction_porcelain_fused_zirconia",
                                    "value": "reconstruction_porcelain_fused_zirconia"
                                },
                                {
                                    "label": "Porcelain Fused to Titanium",
                                    "name": "reconstruction_porcelain_fused_titanium",
                                    "value": "reconstruction_porcelain_fused_titanium"
                                },
                                {
                                    "label": "E-Max Inlay/Onlay",
                                    "name": "reconstruction_emax_inlay",
                                    "value": "reconstruction_emax_inlay"
                                },
                                {
                                    "label": "E-Max Crown",
                                    "name": "reconstruction_emax_crown",
                                    "value": "reconstruction_emax_crown"
                                },
                                {
                                    "label": "E-Max Veneer",
                                    "name": "reconstruction_emax_veneer",
                                    "value": "reconstruction_emax_veneer"
                                }
                            ]
                        },
                        {
                            "type": "textarea",
                            "label": "Instruksi",
                            "name": "form_order_instruksi"
                        },
                        {
                            "label": "Value",
                            "type": "checkbox",
                            "options": [
                                {
                                    "label": "High",
                                    "name": "value_high",
                                    "value": "value_high"
                                },
                                {
                                    "label": "Medium",
                                    "name": "value_medium",
                                    "value": "value_medium"
                                },
                                {
                                    "label": "Low",
                                    "name": "value_low",
                                    "value": "value_low"
                                }
                            ]
                        },
                        {
                            "label": "Occlusal Staining",
                            "type": "checkbox",
                            "options": [
                                {
                                    "label": "None",
                                    "name": "occlusal_high",
                                    "value": "occlusal_high"
                                },
                                {
                                    "label": "Light",
                                    "name": "occlusal_medium",
                                    "value": "occlusal_medium"
                                },
                                {
                                    "label": "Medium",
                                    "name": "occlusal_low",
                                    "value": "occlusal_low"
                                }
                            ]
                        },
                        {
                            "label": "Pontic Design",
                            "type": "checkbox_image",
                            "options": [
                                {
                                    "src": "atlantis/img/doctor_male.png",
                                    "name": "pontic_design_1",
                                    "value": "pontic_design_1"
                                },
                                {
                                    "src": "atlantis/img/doctor_male.png",
                                    "name": "pontic_design_2",
                                    "value": "pontic_design_2"
                                },
                                {
                                    "src": "atlantis/img/doctor_male.png",
                                    "name": "pontic_design_3",
                                    "value": "pontic_design_3"
                                },
                                {
                                    "src": "atlantis/img/doctor_male.png",
                                    "name": "pontic_design_4",
                                    "value": "pontic_design_4"
                                }
                            ]
                        },
                        {
                            "label": "Porcelain Design",
                            "type": "checkbox_image",
                            "options": [
                                {
                                    "src": "atlantis/img/doctor_male.png",
                                    "name": "porcelain_design_1",
                                    "value": "porcelain_design_1"
                                },
                                {
                                    "src": "atlantis/img/doctor_male.png",
                                    "name": "porcelain_design_2",
                                    "value": "porcelain_design_2"
                                },
                                {
                                    "src": "atlantis/img/doctor_male.png",
                                    "name": "porcelain_design_3",
                                    "value": "porcelain_design_3"
                                },
                                {
                                    "src": "atlantis/img/doctor_male.png",
                                    "name": "porcelain_design_4",
                                    "value": "porcelain_design_4"
                                }
                            ]
                        },
                        {
                            "label": "Attached",
                            "type": "checkbox",
                            "options": [
                                {
                                    "label": "Impression",
                                    "name": "attached_impression",
                                    "value": "attached_impression"
                                },
                                {
                                    "label": "Lainnya",
                                    "name": "atached_lainnya",
                                    "value": "attached_lainnya"
                                }
                            ]
                        },
                        {
                            "type": "input",
                            "label": "Catatan Lainnya Khusus Attached",
                            "name": "form_order_instruksi"
                        }
                    ]
                ]
            },
            "2. Pengerjaan": {
                "type": "normal",
                "content": [
                    [
                        {
                            "label": "",
                            "type": "radio",
                            "name": "pengerjaan",
                            "options": [
                                {
                                    "label": "Internal",
                                    "value": "Internal"
                                }
                            ]
                        },
                        {
                            "type": "input",
                            "label": "Tanggal Selesai",
                            "name": "pengerjaan_in_tanggal_selesai",
                            "class": "tanggal"
                        },
                        {
                            "label": "",
                            "type": "radio",
                            "name": "pengerjaan",
                            "options": [
                                {
                                    "label": "Eksternal",
                                    "value": "Eksternal"
                                }
                            ]
                        },
                        {
                            "type": "input",
                            "label": "Tanggal Order",
                            "name": "pengerjaan_tanggal_order",
                            "class": "tanggal"
                        },
                        {
                            "type": "input",
                            "label": "Tanggal Selesai",
                            "name": "pengerjaan_eks_tanggal_selesai",
                            "class": "tanggal"
                        },
                        {
                            "type": "input",
                            "label": "Tanggal Pengambilan",
                            "name": "pengerjaan_tanggal_pengambilan",
                            "class": "tanggal"
                        },
                        {
                            "type": "textarea",
                            "label": "Keterangan",
                            "name": "pengerjaan_keterangan"
                        }
        
                    ]
                ]
            },
            "3. Bahan": {
                "type": "bahan",
                "content": [
                    [
                        {
                            "data": "dataBahan"
                        }
                    ]
                ]
            },
            "4. Tindakan": {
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
            "5. Pembayaran": {
                "type": "normal",
                "content": [
                    [
                        {
                            "type": "image",
                            "label": "Gambar Radiologi (Max 8MB)",
                            "name": "lab_dental_image"
                        },
                        {
                            "type": "lists.image_list_radiologi"
                        }
                    ]
                ]
            },
            "6. Pengambilan": {
                "type": "normal",
                "content": [
                    [
                        {
                            "type": "input",
                            "label": "Tanggal Ambil",
                            "name": "tanggal_ambil",
                            "class":"tanggal"
                        },
                        {
                            "type": "input",
                            "label": "NIK Pengambil",
                            "name": "nik_pengambil"
                        },
                        {
                            "type": "input",
                            "label": "Nama Pengambil",
                            "name": "nama_pengambil"
                        },
                        {
                            "type": "textarea",
                            "label": "Keterangan",
                            "name": "pengambilan_keterangan"
                        }
                    ]
                ]
            },
            "7. Revisi": {
                "type": "normal",
                "content": [
                    [
                        {
                            "type": "input",
                            "label": "Tanggal Revisi",
                            "name": "tanggal_revisi",
                            "class":"tanggal"
                        },
                        {
                            "type": "input",
                            "label": "Keluhan Yang Dialami",
                            "name": "keluhan_yang_dialami"
                        },
                        {
                            "type": "input",
                            "label": "Jenis Revisi",
                            "name": "jenis_revisi"
                        },
                        {
                            "type": "textarea",
                            "label": "Keterangan",
                            "name": "revisi_keterangan"
                        }
                    ]
                ]
            }
        }', 'LabDental Tiruan Cekat']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('master_form')->where('id', '=', 'LabDental Tiruan Cekat')->delete();
    }
}
