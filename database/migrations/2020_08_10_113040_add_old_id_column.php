<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddOldIdColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('pasien', 'old_id')) {
            Schema::table(
                'pasien', 
                function (Blueprint $table) {
                    $table->bigInteger('old_id')->nullable()->after('kelurahan_id');
                }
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
        if (Schema::hasColumn('pasien', 'old_id')) {
            Schema::table(
                'pasien',
                function (Blueprint $table) {
                    $table->dropColumn('old_id');
                }
            );
        }
    }
}
