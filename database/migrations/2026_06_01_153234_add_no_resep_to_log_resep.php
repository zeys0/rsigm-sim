<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNoResepToLogResep extends Migration
{

     /**
     * Run the migrations.
     *
     * @return void
     */   
    public function up()
    {
        Schema::table('log_resep', function (Blueprint $table) {
            if (!Schema::hasColumn('log_resep', 'no_resep')) {
                $table->string('no_resep', 20)
                      ->nullable()
                      ->after('log_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_resep', function (Blueprint $table) {
            if (Schema::hasColumn('log_resep', 'no_resep')) {
                $table->dropColumn('no_resep');
            }
        });
    }
}