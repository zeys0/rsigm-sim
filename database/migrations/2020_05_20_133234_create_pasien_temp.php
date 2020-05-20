<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePasienTemp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->create(
            'pasien_temp', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('pendidikan_id');
                $table->bigInteger('pekerjaan_id');
                $table->char('nomor_rm', 50)->nullable();           // Belum mendapat Nomor Rekam Medis
                $table->string('nama', 200);
                $table->text('alamat');
                $table->string('agama', 20);
                $table->char('golongan_darah', 10);
                $table->date('tanggal_lahir');
                $table->string('kelamin', 20);
                $table->string('status_pernikahan', 20);
                $table->char('telp', 20);
                $table->char('ktp', 30);
                $table->char('sim', 30);
                $table->char('passport', 30);
                $table->text('alergi');
                $table->char('kelurahan_id', 10);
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
        Schema::dropIfExists('pasien_temp');
    }
}
