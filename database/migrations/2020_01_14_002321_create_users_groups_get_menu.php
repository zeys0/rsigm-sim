<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersGroupsGetMenu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'users_groups_get_menu', 
            function (Blueprint $table) {
                $table->unsignedBigInteger('users_groups_id');
                $table->unsignedBigInteger('users_menu_id');
                $table->timestamps();
                $table->softdeletes();

                // $table->foreign('users_groups_id')->references('id')->on('users_groups')->onDelete('cascade')->onUpdate('cascade');
                // $table->foreign('users_menu_id')->references('id')->on('users_menu')->onDelete('cascade')->onUpdate('cascade');
            }
        );
    }

    /**
     * Reverse the migrations.
     *git
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users_groups_get_menu');
    }
}
