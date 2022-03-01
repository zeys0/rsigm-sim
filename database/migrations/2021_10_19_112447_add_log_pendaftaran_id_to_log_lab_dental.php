<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLogPendaftaranIdToLogLabDental extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_lab_dental', function (Blueprint $table) {
            $table->bigInteger('log_pendaftaran_id')->after('id')->unsigned()->nullable();
            $table->foreign('log_pendaftaran_id')->references('id')->on('log_pendaftaran');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::table('log_lab_dental', function (Blueprint $table) {
            $table->dropForeign('log_lab_dental_log_pendaftaran_id_foreign');
            $table->dropColumn('log_pendaftaran_id');
        });
        Schema::enableForeignKeyConstraints();
    }
}
