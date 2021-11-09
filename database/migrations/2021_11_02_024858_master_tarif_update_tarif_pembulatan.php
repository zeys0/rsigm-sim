<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterTarifUpdateTarifPembulatan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // migrasi untuk merubah pembulatan tarif ke ribuan pada master tarif
        DB::table('master_tarif')->update([
            'tarif_pembulatan' => DB::raw('ceil((harga_jual+jasa_medis) / 1000) * 1000')
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
