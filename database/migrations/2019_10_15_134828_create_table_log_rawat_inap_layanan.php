<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableLogRawatInapLayanan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_rawat_inap_layanan', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('log_rawat_inap_id')->unsigned();
            $table->bigInteger('layanan_id')->unsigned();
            $table->text('keterangan')->nullable();
            $table->decimal('harga', 12, 0)->default(0);
            $table->bigInteger('user_id')->unsigned();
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
        Schema::dropIfExists('log_rawat_inap_layanan');
    }
}
