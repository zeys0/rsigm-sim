<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterObatSupplier extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'master_obat_supplier', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('nama_supplier', 155);
                $table->string('npwp_supplier', 155);
                $table->text('alamat_supplier')->nullable();
                $table->string('telepon_supplier', 155);
                $table->string('email_supplier', 155);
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
        Schema::dropIfExists('master_obat_supplier');
    }
}
