<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBpjsRujukKeluar extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'bpjs_rujukan',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_pendaftaran_id')->index();
                $table->string('noRujukan')->index();
                $table->string('noSep')->index();
                $table->string('namaPeserta')->nullable();
                $table->string('noKartuPeserta')->nullable();
                $table->string('noMrPeserta')->nullable();
                $table->date('tglRujukan')->nullable();
                $table->date('tglRencanaKunjungan')->nullable();
                $table->date('tglBerlakuKunjungan')->nullable();
                $table->string('kodeTujuanRujukan')->nullable();
                $table->string('namaTujuanRujukan')->nullable();
                $table->string('kodePoliTujuan')->nullable();
                $table->string('namaPoliTujuan')->nullable();
                $table->string('kodeDiagnosa')->nullable();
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
        Schema::dropIfExists('bpjs_rujukan');
    }
}
