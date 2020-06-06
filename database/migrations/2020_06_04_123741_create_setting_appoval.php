<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSettingAppoval extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'setting_appoval', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('jabatan', 200);
                $table->integer('tingkat');
                $table->bigInteger('karyawan_id');        // Belum mendapat Nomor Rekam Medis
                $table->string('keterangan', 200);
                $table->bigInteger('updated_by'); 
                $table->timestamps();
                $table->softDeletes();

                $table->index('karyawan_id');
                $table->index('updated_by');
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
        Schema::dropIfExists('setting_appoval');
    }
}
