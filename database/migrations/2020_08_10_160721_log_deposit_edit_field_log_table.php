<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogDepositEditFieldLogTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement(
            "ALTER TABLE `log_deposit` 
            MODIFY COLUMN `log_type` VARCHAR(45) CHARACTER SET utf8 COLLATE utf8_general_ci COMMENT 'Informasi Type Transaksi',
            MODIFY COLUMN `log_table` VARCHAR(45) CHARACTER SET utf8 COLLATE utf8_general_ci COMMENT 'Informasi Tabel Relasi',
            MODIFY COLUMN `log_id` BIGINT(20) UNSIGNED COMMENT 'ID relasi sesuai log_table';"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Nothing
    }
}
