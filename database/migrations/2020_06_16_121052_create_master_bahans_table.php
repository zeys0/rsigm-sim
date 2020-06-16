<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterBahansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('master_bahan', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kode_bahan', 50);
            $table->string('nama_bahan', 50);
            $table->decimal('harga_beli', 12, 0)->default(0);
            $table->decimal('harga_pokok', 14, 2)->default(0);
            $table->decimal('harga_jual', 12, 0)->default(0);
            $table->string('status_bahan', 50)->nullable();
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
        Schema::dropIfExists('master_bahan');
    }
}
