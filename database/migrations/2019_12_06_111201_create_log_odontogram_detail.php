<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogOdontogramDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_odontogram_detail', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('log_odontogram_id')->unsigned()->comment('ID relasi sesuai log_table');
            $table->string('posisi_gigi', 50);
            $table->bigInteger('diagnosa_id')->unsigned(0)->nullable();
            $table->bigInteger('tindakan_id')->unsigned(0)->nullable();
            $table->text('keterangan_odontogram_detail')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_odontogram_detail');
    }
}
