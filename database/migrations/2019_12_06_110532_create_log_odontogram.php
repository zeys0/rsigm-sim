<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogOdontogram extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_odontogram', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('log_type', 45)->comment('Informasi Type Transaksi');
                $table->string('log_table', 45)->comment('Informasi Tabel Relasi');
                $table->bigInteger('log_id')->unsigned()->comment('ID relasi sesuai log_table');
                $table->bigInteger('pasien_id')->unsigned(0);
                $table->bigInteger('dokter_id')->unsigned(0);
                $table->text('keterangan')->nullable();
                $table->bigInteger('user_id')->unsigned();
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
        Schema::dropIfExists('log_odontogram');
    }
}
