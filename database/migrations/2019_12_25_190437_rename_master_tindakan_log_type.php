<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RenameMasterTindakanLogType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'master_tindakan', 
            function (Blueprint $table) {
                $table->renameColumn('log_type', 'type');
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
            'master_tindakan', 
            function (Blueprint $table) {
                $table->renameColumn('type', 'log_type');
            }
        );
    }
}
