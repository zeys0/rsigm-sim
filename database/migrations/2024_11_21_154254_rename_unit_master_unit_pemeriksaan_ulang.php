<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class RenameUnitMasterUnitPemeriksaanUlang extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement(
            "UPDATE master_unit SET unit='Assessment Ulang', deskripsi='Assessment Uang'
            WHERE unit='Pemeriksaan Ulang';"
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
            "UPDATE master_unit SET unit='Pemeriksaan Ulang', deskripsi='Pemeriksaan Ulang'
            WHERE unit='Assessment Ulang';"
        );
    }
}
