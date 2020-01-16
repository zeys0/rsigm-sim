<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRilisNotes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'rilis_notes', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('rilis_version', 50);
                $table->string('rilis_name', 50);
                $table->text('rilis_notes');
                $table->date('rilis_date');
                $table->unsignedBigInteger('user_id');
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
        Schema::dropIfExists('rilis_notes');
    }
}
