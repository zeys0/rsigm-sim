<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterTindakan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'master_tindakan', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('log_type', 45);
                $table->string('tindakan', 155);
                $table->bigInteger('master_unit_id')->default(0);
                $table->decimal('harga', 12, 0)->default(0);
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
        Schema::dropIfExists('master_tindakan');
    }
}
