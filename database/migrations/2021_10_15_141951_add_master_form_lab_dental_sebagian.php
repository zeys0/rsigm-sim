<?php

use App\MasterForm;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddMasterFormLabDentalSebagian extends Migration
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
                                "type": "column_title",
                                "label": "Type of work"
                            },
                            {
                                "label": "Removable Prosthesis",
                                "type": "checkbox",
                                "options": [
                                    {
                                        "label": "Acrylic",
                                        "name": "removable_prosthesis_acrylic",
                                        "value": "removable_prosthesis_acrylic"
                                    },
                                    {
                                        "label": "Casted",
                                        "name": "removable_prosthesis_casted",
                                        "value": "removable_prosthesis_casted"
                                    }
                                ]
                            },
                            {
                                "label": "Splint",
                                "type": "checkbox",
                                "options": [
                                    {
                                        "label": "Michigan",
                                        "name": "splint_michigan",
                                        "value": "splint_michigan"
                                    },
                                    {
                                        "label": "Sport guard",
                                        "name": "splint_sport_guard",
                                        "value": "splint_sport_guard"
                                    },
                                    {
                                        "label": "Bleaching tray",
                                        "name": "splint_bleaching_tray",
                                        "value": "splint_bleaching_tray"
                                    }
                                ]
                            },
                            {
                                "label": "Relign/Repair",
                                "type": "checkbox",
                                "options": [
                                    {
                                        "label": "Full Denture",
                                        "name": "repair_full",
                                        "value": "repair_full"
                                    },
                                    {
                                        "label": "Partial Denture",
                                        "name": "repair_partial",
                                        "value": "repair_partial"
                                    },
                                    {
                                        "label": "Over Denture",
                                        "name": "repair_over",
                                        "value": "repair_over"
                                    }
                                ]
                            },
                            {
                                "label": "Special tray",
                                "type": "checkbox",
                                "options": [
                                    {
                                        "label": "Special tray",
                                        "name": "special_tray",
                                        "value": "special_tray"
                                    },
                                    {
                                        "label": "Open",
                                        "name": "special_tray_open",
                                        "value": "special_tray_open"
                                    },
                                    {
                                        "label": "Closed",
                                        "name": "special_tray_closed",
                                        "value": "special_tray_closed"
                                    }
                                ]
                            },
                            {
                                "label": "Other",
                                "type": "checkbox",
                                "options": [
                                    {
                                        "label": "Wax rim",
                                        "name": "other_wax_rim",
                                        "value": "other_wax_rim"
                                    },
                                    {
                                        "label": "Sleep apnoe device",
                                        "name": "other_sleep_apnoe",
                                        "value": "other_sleep_apnoe"
                                    },
                                    {
                                        "label": "Locator incorporation",
                                        "name": "other_locator",
                                        "value": "other_locator"
                                    },
                                    {
                                        "label": "Lainnya",
                                        "name": "lainnya",
                                        "value": "lainnya"
                                    }
                                ]
                            },
                            {
                                "type": "input",
                                "label": "Catatan Lainnya Khusus Other",
                                "name": "type_of_work_other"
                            },
                            {
                                "type": "textarea",
                                "label": "Keterangan",
                                "name": "form_order_keterangan"
                            },
                            {
                                "label": "",
                                "type": "checkbox",
                                "options": [
                                    {
                                        "label": "Set-up only",
                                        "name": "setup_only",
                                        "value": "setup_only"
                                    },
                                    {
                                        "label": "Finish",
                                        "name": "finish",
                                        "value": "finish"
                                    }
                                ]
                            },
                            {
                                "label": "Framework Selection",
                                "type": "checkbox",
                                "options": [
                                    {
                                        "label": "CrCo(frame work)",
                                        "name": "framework_crco",
                                        "value": "framework_crco"
                                    },
                                    {
                                        "label": "Fiberglass",
                                        "name": "framework_fiberglass",
                                        "value": "framework_fiberglass"
                                    },
                                    {
                                        "label": "Titanium",
                                        "name": "framework_titanium",
                                        "value": "framework_titanium"
                                    }
                                ]
                            },
                            {
                                "label": "Abutment/Retention Selection",
                                "type": "checkbox",
                                "options": [
                                    {
                                        "label": "Locators",
                                        "name": "abutment_locators",
                                        "value": "abutment_locators"
                                    },
                                    {
                                        "label": "Ball Anchors",
                                        "name": "abutment_ball_anchors",
                                        "value": "abutment_ball_anchors"
                                    },
                                    {
                                        "label": "Telescopes (Zr)",
                                        "name": "abutment_telescopes",
                                        "value": "abutment_telescopes"
                                    },
                                    {
                                        "label": "Bar/klamer",
                                        "name": "abutment_bar",
                                        "value": "abutment_bar"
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
                                        "label": "Model",
                                        "name": "attached_model",
                                        "value": "attached_model"
                                    },
                                    {
                                        "label": "Bite index",
                                        "name": "attached_bite_index",
                                        "value": "attached_bite_index"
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
                            },
                            {
                                "type": "textarea",
                                "label": "Instruksi",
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
            }', 'LabDental Tiruan Sebagian']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('master_form')->where('id', '=', 'LabDental Tiruan Sebagian')->delete();
    }
}
