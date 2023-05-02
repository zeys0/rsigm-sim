<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class DeleteDdInputFromSpesialis2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::update('UPDATE master_form SET fields = ? where id = ?', [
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
          'Spesialis-1'
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::update('UPDATE master_form SET fields = ? where id = ?', [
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
                                "type": "textarea",
                                "label": "DD",
                                "name": "dd"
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
                "6. Kontrol": {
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
          'Spesialis-1'
        ]);
    }
}
