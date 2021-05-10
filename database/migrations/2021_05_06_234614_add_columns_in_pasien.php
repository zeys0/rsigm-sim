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
            $table->string('kelurahan_nama')->after('kelurahan_id')->nullable();
            $table->char('kecamatan_id', 7)->after('kelurahan_nama')->nullable();
            $table->string('kecamatan_nama')->after('kecamatan_id')->nullable();
            $table->char('kota_id', 4)->after('kecamatan_nama')->nullable();
            $table->string('kota_nama')->after('kota_id')->nullable();
            $table->char('provinsi_id', 2)->after('kota_nama')->nullable();
            $table->string('provinsi_nama')->after('provinsi_id')->nullable();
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
            $table->dropColumn('kelurahan_nama');
            $table->dropColumn('kecamatan_nama');
            $table->dropColumn('kota_nama');
            $table->dropColumn('provinsi_nama');
            $table->dropColumn('kecamatan_id');
            $table->dropColumn('kota_id');
            $table->dropColumn('provinsi_id');
        });
    }
}
