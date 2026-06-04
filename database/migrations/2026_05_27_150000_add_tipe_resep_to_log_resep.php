<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTipeResepToLogResep extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_resep', function (Blueprint $table) {
            $table->enum('tipe_resep', ['tunggal', 'racikan', 'campuran'])
                  ->default('tunggal')
                  ->after('log_id')
                  ->comment('Tipe resep: tunggal, racikan, atau campuran');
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
            $table->dropColumn('tipe_resep');
        });
    }
}