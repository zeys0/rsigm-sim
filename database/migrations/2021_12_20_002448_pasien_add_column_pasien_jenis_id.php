<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class PasienAddColumnPasienJenisId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'pasien',
            function (Blueprint $table) {
                $table->bigInteger('pasien_jenis_id')->nullable()->index()->after('id');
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
            'pasien',
            function (Blueprint $table) {
                $table->dropColumn('pasien_jenis_id');
            }
        );
    }
}
