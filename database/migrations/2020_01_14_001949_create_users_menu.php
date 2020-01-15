<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersMenu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'users_menu', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('menu_number')->unique();
                $table->string('menu_name', 150)->unique();
                $table->string('menu_icon', 50);
                $table->string('menu_link', 150);
                $table->bigInteger('menu_sort')->default(0);
                $table->bigInteger('menu_is_main')->default(0);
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
        Schema::dropIfExists('users_menu');
    }
}
