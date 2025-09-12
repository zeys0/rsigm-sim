<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableLogRekamMedisCppt extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_rekam_medis_cppt', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('rekam_medis_id');
            $table->unsignedBigInteger('log_pendaftaran_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('dokter_id')->nullable();
            $table->dateTime('datetime');
            $table->text('information')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_verified')->default(false);
            $table->datetime('verified_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_rekam_medis_cppt');
    }
}
