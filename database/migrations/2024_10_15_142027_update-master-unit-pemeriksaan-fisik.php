<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateMasterUnitPemeriksaanFisik extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement(
            "UPDATE master_unit SET unit='Pemeriksaan Ulang'
            WHERE unit='Pemeriksaan Fisik';"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement(
            "UPDATE master_unit SET unit='Pemeriksaan Fisik'
            WHERE unit='Pemeriksaan Ulang';"
        );
    }
}
