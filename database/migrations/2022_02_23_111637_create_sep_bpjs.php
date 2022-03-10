<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSepBpjs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'sep_bpjs',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_pendaftaran_id')->index();
                $table->string('noSep')->index();
                $table->date('tglSep');
                $table->string('jnsPelayanan')->nullable();
                $table->string('kelasRawat')->nullable();
                $table->string('diagnosa')->nullable();
                $table->string('noRujukan')->nullable();
                $table->string('poli')->nullable();
                $table->string('poliEksekutif')->nullable();
                $table->string('catatan')->nullable();
                $table->string('noKartu')->nullable();
                $table->string('nama')->nullable();
                $table->string('tglLahir')->nullable();
                $table->string('noMr')->nullable();
                $table->string('kelamin')->nullable();
                $table->string('jnsPeserta')->nullable();
                $table->string('hakKelas')->nullable();
                $table->string('asuransi')->nullable();
                $table->text('response')->nullable();
                $table->string('status', 10)->default('Aktif')->comment('Aktif/Tidak');
                $table->timestamps();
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
        Schema::dropIfExists('sep_bpjs');
    }
}
