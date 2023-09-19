<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogIcdAddFieldTipe extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_icd9',
            function (Blueprint $table) {
                $table->boolean('is_operasi')->after('nama_icd9')->default(false);
            }
        );

        Schema::table(
            'log_icd10',
            function (Blueprint $table) {
                $table->boolean('is_operasi')->after('tipe_icd10')->default(false);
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
            'log_icd9',
            function (Blueprint $table) {
                $table->dropColumn('is_operasi');
            }
        );

        Schema::table(
            'log_icd10',
            function (Blueprint $table) {
                $table->dropColumn('is_operasi');
            }
        );
    }
}
