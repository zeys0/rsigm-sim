<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterSpesialisTindakan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create(
            'master_spesialis_tindakan', 
            function (Blueprint $table) {
                $table->bigInteger('master_spesialis_id');
                $table->bigInteger('master_tindakan_id');
                $table->timestamps();
                $table->softDeletes();

                $table->index('master_spesialis_id');
                $table->index('master_tindakan_id');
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
        Schema::dropIfExists('master_spesialis_tindakan');
    }
}
