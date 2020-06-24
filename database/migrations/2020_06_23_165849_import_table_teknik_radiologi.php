<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ImportTableTeknikRadiologi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $master_teknik_radiologi = DB::table('master_teknik_radiologi')->get();
        
        foreach ( $master_teknik_radiologi as $master_teknik_radiologis ) {

            DB::table('master_tindakan')->create([
                'kode_tindakan' => $master_teknik_radiologis->kode,
                'type' => 'Radiologi',
                'tindakan' => $master_teknik_radiologis->nama,
                'master_unit_id' => '0',
                'harga' => $master_teknik_radiologis->tarif,
                'tipe' => $master_teknik_radiologis->tipe
            ]);
            
            DB::table('master_teknik_radiologi')->where('id', $master_teknik_radiologis->id)->delete();
        }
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
