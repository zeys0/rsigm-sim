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
        Schema::table(
            'master_diagnosa',
            function (Blueprint $table) {
                $table->text('kode_icd9', 12)->after('kode_diagnosa')->default('-');
                $table->text('kode_icd10', 12)->after('kode_icd9')->default('-');
            }
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table(
            'master_diagnosa',
            function (Blueprint $table) {
                $table->dropColumn('kode_icd9');
                $table->dropColumn('kode_icd10');
            }
        );
    }
}
