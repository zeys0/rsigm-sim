<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableMasterForm extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'master_form',
            function (Blueprint $table) {
                $table->string('id', 45);
                // $table->json('fields')->nullable();
                $table->text('fields')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->primary('id');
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
        Schema::dropIfExists('master_form');
    }
}
