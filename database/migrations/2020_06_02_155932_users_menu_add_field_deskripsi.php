<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuAddFieldDeskripsi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'users_menu', 
            function (Blueprint $table) {
                $table->string('menu_description', 255)->nullable()->after('menu_name');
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
        Schema::table(
            'users_menu',
            function (Blueprint $table) {
                $table->dropColumn('menu_description');
            }
        );
    }
}
