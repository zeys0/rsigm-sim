<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableRiwayatPasien extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->create(
            'riwayat_pasien',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('pasien_id')->unsigned();
                $table->char('nomor_rm', 50);
                $table->string('log', 50);
                $table->bigInteger('log_id');
                $table->string('nomor_referensi', 50);
                $table->datetime('datetime');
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
        Schema::connection('mysql')->dropIfExists('riwayat_pasien');
    }
}
