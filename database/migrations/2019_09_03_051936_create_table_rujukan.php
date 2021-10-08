<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableRujukan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'rujukan',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('riwayat_pasien_asal_id')->unsigned();
                $table->bigInteger('dokter_asal_id')->nullable();
                $table->bigInteger('riwayat_pasien_rujukan_id')->unsigned();
                $table->bigInteger('dokter_id')->unsigned()->nullable();
                $table->string('description')->nullable();
                $table->bigInteger('created_by')->unsigned();
                $table->timestamps();
                $table->softDeletes();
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
        Schema::dropIfExists('rujukan');
    }
}
