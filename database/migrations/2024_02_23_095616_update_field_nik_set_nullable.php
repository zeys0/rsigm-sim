<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateFieldNikSetNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement(
            'ALTER TABLE `users` CHANGE COLUMN
                `nik` `nik` VARCHAR(255) NULL AFTER `name`;'
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement(
            'ALTER TABLE `users` CHANGE COLUMN
                `nik` `nik` VARCHAR(255) NOT NULL  AFTER `name`;'
        );
    }
}
