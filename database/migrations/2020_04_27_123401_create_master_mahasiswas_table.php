<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterMahasiswasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'master_mahasiswas', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('username');
                $table->string('name');
                $table->string('email');
                $table->string('password');
                $table->string('user_groups_id');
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
        Schema::dropIfExists('master_mahasiswas');
    }
}
