<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateMasterFormSpesialis2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::update('UPDATE master_form SET fields = ? where id = ?',
            [
                '{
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
                    "4. CPPT": {
                        "type": "normal",
                        "content":[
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
                                "type": "textarea",
                                "label": "Assesment",
                                "name": "assesment"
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
                    "7. Kontrol": {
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
                    }
                }',
                'Spesialis-2'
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
        DB::update('UPDATE master_form SET fields = ? where id = ?',
            [
                '{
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
                    "2. Mukosa Mulut": {
                        "type": "mukosa",
                        "content": []
                    },
                    "3. Odontogram": {
                        "type": "odontogram",
                        "content": []
                    },
                    "4. Subjective": {
                        "type": "normal",
                        "content":[
                            [
                                {
                                    "type": "textarea",
                                    "label": "Subjective",
                                    "name": "subjective"
                                }
                            ]
                        ]
                    },
                    "5. Objective": {
                        "type": "normal",
                        "content":[
                                [
                                    {
                                        "type": "textarea",
                                        "label": "Objective",
                                        "name": "objective"
                                    }
                                ]
                        ]
                    },
                    "5. Assesment": {
                        "type": "normal",
                        "content":[
                            [
                                {
                                    "type": "textarea",
                                    "label": "Assesment",
                                    "name": "assesment"
                                }
                            ]
                        ]
                    },
                    "5. Diagnosa": {
                        "type": "normal",
                        "content":[
                            [
                                {
                                    "type": "textarea",
                                    "label": "Diagnosa",
                                    "name": "dd"
                                }
                            ]
                        ]
                    },
                    "6. Planning": {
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
                    "7. Resep": {
                        "type": "resep",
                        "content": []
                    },
                    "8. Kontrol": {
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
                    }
                }',
                'Spesialis-2'
            ]
        );
    }
}
