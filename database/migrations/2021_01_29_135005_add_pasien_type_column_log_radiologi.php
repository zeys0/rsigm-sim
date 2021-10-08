<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPasienTypeColumnLogRadiologi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_radiologi', function (Blueprint $table) {
            $table->string('pasien_type', 45)->after('dokter_id')->default('pasien')->comment('pasien/pasien_luar (pasien berarti terelasi dengan pasien, pasien luar terelasi dengan master_pasien_luar)');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_radiologi', function (Blueprint $table) {
            $table->dropColumn('pasien_type');
        });
    }
}
