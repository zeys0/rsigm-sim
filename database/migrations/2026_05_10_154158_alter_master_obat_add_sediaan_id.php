<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterMasterObatAddSediaanId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('master_obat', function (Blueprint $table) {
            if (!Schema::hasColumn('master_obat', 'sediaan_id')) {
                $table->bigInteger('sediaan_id')->unsigned()->nullable()->after('kategori_id');
                $table->foreign('sediaan_id')->references('id')->on('master_sediaan')->onDelete('set null');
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
       Schema::table('master_obat', function (Blueprint $table) {
            if (Schema::hasColumn('master_obat', 'sediaan_id')) {
                $table->dropForeign(['sediaan_id']);
                $table->dropColumn('sediaan_id');
            }
        });
    }
}

