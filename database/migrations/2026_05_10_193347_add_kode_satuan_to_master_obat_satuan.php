<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddKodeSatuanToMasterObatSatuan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('master_obat_satuan', function (Blueprint $table) {
            if (!Schema::hasColumn('master_obat_satuan', 'kode_satuan')) {
                $table->string('kode_satuan', 50)->nullable()->after('nama_satuan');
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
        Schema::table('master_obat_satuan', function (Blueprint $table) {
            if (Schema::hasColumn('master_obat_satuan', 'kode_satuan')) {
                $table->dropColumn('kode_satuan');
            }
        });
    }
}

