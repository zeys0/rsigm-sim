<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogDeposit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_deposit', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('mahasiswa_id')->unsigned(0);
                $table->string('log_type', 45)->comment('Informasi Type Transaksi');
                $table->string('log_table', 45)->comment('Informasi Tabel Relasi');
                $table->bigInteger('log_id')->unsigned()->comment('ID relasi sesuai log_table');
                $table->dateTime('tanggal');
                $table->text('keterangan')->nullable();
                $table->decimal('deposit_in', 12, 0)->default(0);
                $table->decimal('deposit_out', 12, 0)->default(0);
                $table->bigInteger('user_id')->unsigned();
                $table->timestamps();
                $table->softdeletes();

                $table->index('mahasiswa_id');
                $table->index('user_id');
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
        Schema::dropIfExists('log_deposit');
    }
}
