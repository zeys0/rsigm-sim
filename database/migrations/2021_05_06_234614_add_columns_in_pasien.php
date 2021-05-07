<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsInPasien extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pasien', function (Blueprint $table) {
            //
            $table->string('kecamatan_id', 7)->after('kelurahan_id')->nullable();
            $table->string('kota_id', 4)->after('kecamatan_id')->nullable();
            $table->string('provinsi_id', 2)->after('kota_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pasien', function (Blueprint $table) {
            //
            $table->dropColumn('kecamatan_id');
            $table->dropColumn('kota_id');
            $table->dropColumn('provinsi_id');
        });
    }
}
