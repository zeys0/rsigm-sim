<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddMasterFormLabDentalOrthodontikLepasan extends Migration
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
                            "type": "description_image",
                            "options": [
                                {
                                    "src": "/images/othododonik_upper.png",
                                    "col": "6"
                                },
                                {
                                    "src": "/images/othododonik_lower.png",
                                    "col": "6"
                                }
                            ]
                        },
                        {
                            "type": "textarea",
                            "label": "Color for Upper",
                            "name": "form_order_color_upper"
                        },
                        {
                            "type": "textarea",
                            "label": "Color for Lower",
                            "name": "form_order_color_lower"
                        },
                        {
                            "label": "Jenis Pekerjaan",
                            "type": "radio",
                            "name": "form_order_jenis_pekerjaan",
                            "options": [
                                {
                                    "label": "Hawley Retainer",
                                    "value": "Hawley Retainer"
                                },
                                {
                                    "label": "Palatal Expantion",
                                    "value": "Palatal Expantion"
                                },
                                {
                                    "label": "Lower Holding",
                                    "value": "Lower Holding"
                                },
                                {
                                    "label": "OSSIX",
                                    "value": "OSSIX"
                                },
                                {
                                    "label": "Lainnya",
                                    "value": "Lainnya"
                                }
                            ]
                        },
                        {
                            "label": "Catatan Lainnya Khusus Jenis Pekerjaan",
                            "type": "input",
                            "name": "jenis_pekerjaan_lainnya"
                        },
                        {
                            "type": "textarea",
                            "label": "Instruksi Khusus",
                            "name": "form_order_instruksi_khusus"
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
        }', 'LabDental Orthodontik Lepasan']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('master_form')->where('id', '=', 'LabDental Orthodontik Lepasan')->delete();
    }
}
