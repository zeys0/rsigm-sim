<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBpjsRujukBalik extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'bpjs_rujuk_balik',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_pendaftaran_id')->index();
                $table->string('noSEP')->nullable()->index();
                $table->string('noSEB')->nullable()->index();
                $table->date('tglSRB')->nullable();
                $table->string('noKartu')->nullable()->index();
                $table->string('nama')->nullable();
                $table->text('request')->nullable();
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
        Schema::dropIfExists('bpjs_rujuk_balik');
    }
}
