<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSepBpjsRencanaKontrol extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'sep_bpjs_rencana_kontrol',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_pendaftaran_id')->index();
                $table->string('noSuratKontrol')->index();
                $table->date('tglRencanaKontrol');
                $table->string('namaDokter')->nullable();
                $table->string('noKartu')->nullable();
                $table->string('nama')->nullable();
                $table->string('kelamin')->nullable();
                $table->string('tglLahir')->nullable();
                $table->string('namaDiagnosa')->nullable();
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
        Schema::dropIfExists('sep_rencana_kontrol');
    }
}
