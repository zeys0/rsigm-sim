<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogResponBundleSatuSehat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_respon_bundle_satu_sehat', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('log_pendaftaran_id');
            $table->json('response_bundle')->default(null);
            $table->string('status_post')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_respon_bundle_satu_sehat');
    }
}
