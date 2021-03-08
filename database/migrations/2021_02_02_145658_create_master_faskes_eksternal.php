<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterFaskesEksternal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    
    public function up()
    {
        Schema::create('master_faskes_eksternal', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama', 100);
            $table->text('alamat');
            $table->string('telepon', 50);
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
        Schema::dropIfExists('master_faskes_eksternal');
    }
}
