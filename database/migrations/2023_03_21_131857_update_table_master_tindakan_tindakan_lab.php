<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTableMasterTindakanTindakanLab extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::update(
            "UPDATE master_tindakan
            SET master_tindakan.tindakan_lab = 1
            WHERE master_tindakan.id IN (SELECT master_spesialis_tindakan.master_tindakan_id FROM `master_spesialis_tindakan` WHERE master_spesialis_id = 8 OR master_spesialis_id = 9);"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::update(
            "UPDATE master_tindakan
            SET master_tindakan.tindakan_lab = 0;"
        );
    }
}
