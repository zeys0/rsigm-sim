<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TableRujukanAddColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'rujukan',
            function (Blueprint $table) {
                $table->string('riwayat_pasien_asal_type', 45)->after('id')->default('riwayat_pasien');
                $table->string('riwayat_pasien_rujukan_type', 45)->after('dokter_asal_id')->default('riwayat_pasien');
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
            'rujukan',
            function (Blueprint $table) {
                $table->dropColumn('riwayat_pasien_asal_type');
                $table->dropColumn('riwayat_pasien_rujukan_type');
            }
        );
    }
}
