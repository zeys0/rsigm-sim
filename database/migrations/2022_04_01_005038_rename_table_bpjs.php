<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RenameTableBpjs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(Schema::hasTable('sep_bpjs')) {
            DB::statement(
                "ALTER TABLE `sep_bpjs` RENAME TO `bpjs_sep`;"
            );
        }

        if(Schema::hasTable('sep_bpjs_rencana_kontrol')) {
            DB::statement(
                "ALTER TABLE `sep_bpjs_rencana_kontrol` RENAME TO `bpjs_rencana_kontrol`;"
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement(
            "ALTER TABLE `bpjs_sep` RENAME TO `sep_bpjs`;"
        );

        DB::statement(
            "ALTER TABLE `bpjs_rencana_kontrol` RENAME TO `sep_bpjs_rencana_kontrol`;"
        );
    }
}
