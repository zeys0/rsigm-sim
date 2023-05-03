<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnIcdTableMasterDiagnosa extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::table(
        //     'master_diagnosa',
        //     function (Blueprint $table) {
        //         $table->integer('icd9_id')->after('kode_diagnosa')->nullable();
        //         $table->integer('icd10_id')->after('icd9_id')->nullable();
        //     }
        // );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table(
        //     'master_diagnosa',
        //     function (Blueprint $table) {
        //         $table->dropColumn('icd9_id');
        //         $table->dropColumn('icd10_id');
        //     }
        // );
    }
}
