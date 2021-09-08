<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogTindakanKaryawanModifyKaryawanId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_tindakan_karyawan', function (Blueprint $table) {
            $table->bigInteger('karyawan_id')->unsigned()->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_tindakan_karyawan', function (Blueprint $table) {
            $table->bigInteger('karyawan_id')->unsigned()->change();
        });
    }
}
