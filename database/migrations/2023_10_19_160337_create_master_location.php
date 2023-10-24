<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterLocation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('master_location', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('resourceType');
            $table->string('name');
            $table->string('status');
            $table->text('description');
            $table->json('physicalType');
            $table->json('managingOrganization');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('master_location');
    }
}
