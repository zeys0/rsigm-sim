<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'notifications', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('from_id');
                $table->bigInteger('to_id');
                $table->bigInteger('log_id');
                $table->string('log_type');
                $table->string('log_table');
                $table->string('title');
                $table->text('deskripsi');
                $table->string('url');
                $table->bigInteger('read_by')->nullable();
                $table->string('status')->default('Ready');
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
        Schema::dropIfExists('notifications');
    }
}
