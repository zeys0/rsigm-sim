<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReferensiTabelToLogRekamMedis extends Migration
{
    public function up()
    {
        Schema::table('log_rekam_medis', function (Blueprint $table) {
            $table->string('referensi_tabel', 100)->nullable()->after('referensi_id');
            $table->string('pasien_type', 45)->default('pasien')->after('referensi_tabel');
        });
    }

    public function down()
    {
        Schema::table('log_rekam_medis', function (Blueprint $table) {
            $table->dropColumn(['referensi_tabel', 'pasien_type']);
        });
    }
}
