<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogRujukanEksternal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_rujukan_eksternal', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('faskes_tujuan', 150);
            $table->datetime('datetime');
            $table->bigInteger('pasien_id')->unsigned(0);
            $table->bigInteger('user_id')->unsigned();
            $table->text('information')->nullable();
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
        Schema::dropIfExists('log_rujukan_eksternal');
    }
}
