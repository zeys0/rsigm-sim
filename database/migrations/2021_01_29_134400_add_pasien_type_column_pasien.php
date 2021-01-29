<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPasienTypeColumnPasien extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_pendaftaran', function (Blueprint $table) {
            $table->string('pasien_type', 45)->after('nomor_pendaftaran')->default('pasien')->comment('pasien/pasien_luar (pasien berarti terelasi dengan pasien, pasien luar terelasi dengan master_pasien_luar)');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_pendaftaran', function (Blueprint $table) {
            $table->dropColumn('pasien_type');
        });
    }
}
