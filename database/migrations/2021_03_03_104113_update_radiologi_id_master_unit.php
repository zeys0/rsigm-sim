<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRadiologiIdMasterUnit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $getUnitRadiologi       = DB::table('master_unit')->where('unit', 'Radiologi')->first();
        $getDepartemenRadiologi = DB::table('master_departemen')->where('nama', 'Radiologi')->first();
        $getTarifRadiologi      = DB::table('master_tarif_jenis')->where('nama_tarif_jenis', 'Tarif Radiologi')->first();

        if ($getUnitRadiologi && $getDepartemenRadiologi && $getTarifRadiologi) {
            DB::statement(
                "UPDATE master_unit SET departemen_id=$getDepartemenRadiologi->id, tarif_jenis_id=$getTarifRadiologi->id, updated_at=NOW() WHERE id=$getUnitRadiologi->id;"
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
        $getUnitRadiologi = DB::table('master_unit')->where('unit', 'Radiologi')->first();

        if ($getUnitRadiologi) {
            DB::statement(
                "UPDATE master_unit SET departemen_id=6, tarif_jenis_id=6, updated_at=NOW() WHERE id=$getUnitRadiologi->id;"
            );
        }
    }
}
