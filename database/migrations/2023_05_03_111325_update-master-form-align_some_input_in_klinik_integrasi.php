<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateMasterFormAlignSomeInputInKlinikIntegrasi extends Migration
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
                    "1. Assesment Awal": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "selects.mahasiswa",
                                    "label": "Mahasiswa",
                                    "name": "mahasiswa_id",
                                    "readonly": true
                                },
                                {
                                    "type": "selects.dokter",
                                    "label": "Supervisor",
                                    "name": "supervisor_id"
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
                                    "label": "Assesment / Diagnosa Primer",
                                    "name": "assesment"
                                },
                                {
                                    "type": "selects.diagnosa",
                                    "label": "Assesment / Diagnosa Sekunder",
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
                    "8. Jadwal Kontrol": {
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
                'Klinik-Integrasi'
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
                    "1. Assesment Awal": {
                        "type": "normal",
                        "content": [
                            [
                                {
                                    "type": "selects.mahasiswa",
                                    "label": "Mahasiswa",
                                    "name": "mahasiswa_id",
                                    "readonly": true
                                },
                                {
                                    "type": "selects.dokter",
                                    "label": "Supervisor",
                                    "name": "supervisor_id"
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
                    "5. Planning": {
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
                    }
                }',
                'Klinik-Integrasi'
            ]
        );
    }
}
