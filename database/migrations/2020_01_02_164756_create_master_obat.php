<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterObat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'master_obat', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('kategori_id')->unsigned(0)->nullable();
                $table->bigInteger('satuan_id')->unsigned(0)->nullable();
                $table->bigInteger('supplier_id')->unsigned(0)->nullable();
                $table->string('nama_obat', 155);
                $table->decimal('harga_jual', 12, 0)->default(0);
                $table->timestamps();
                $table->softdeletes();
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
        Schema::dropIfExists('master_obat');
    }
}
