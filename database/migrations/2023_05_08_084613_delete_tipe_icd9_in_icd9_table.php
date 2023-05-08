<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DeleteTipeIcd9InIcd9Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('log_icd9', 'tipe_icd9')) {
            Schema::table('log_icd9', function (Blueprint $table) {
                $table->dropColumn('tipe_icd9');
            });
        }
        if (!Schema::hasColumn('log_icd10', 'tipe_icd10')) {
            Schema::table('log_icd10', function (Blueprint $table) {
                $table->integer('tipe_icd10')->nullable()->after('nama_icd10');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Not required because we set if statement
    }
}
