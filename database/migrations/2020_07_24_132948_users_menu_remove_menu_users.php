<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuRemoveMenuUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::update("UPDATE users_menu SET deleted_at=now() WHERE id=10;");
        DB::update("UPDATE users_menu SET deleted_at=now() WHERE id=59;");
        DB::update("UPDATE users_menu SET menu_name='Hak Akses' WHERE id=42;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
