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

        Schema::table('log_radiologi', function (Blueprint $table) {
            // $table->bigInteger('teknik_radiologi_id')->unsigned()->after('pasien_id');
        });

        DB::insert(
            "INSERT INTO master_tindakan 
            (kode_tindakan, type, tindakan, tipe, master_unit_id, harga, created_at, updated_at, deleted_at)
            VALUES
            ( '4525671', 'Radiologi' , 'Dental: Pariapikal/Witewing, gigi/regio:', 'normal', 0 , 100000, '2020-03-02 14:47:55', '2020-03-02 14:47:55', Null ),
            ( '4525671', 'Radiologi' , 'Oklusal: RA/RB', 'normal', 0 , 0, '2020-03-02 14:47:55', '2020-03-02 14:47:55', Null ),
            ( '4525671', 'Radiologi' , 'Panoramik', 'normal', 0 , 100000, '2020-03-02 14:47:55', '2020-03-02 14:47:55', Null ),
            ( '4525671', 'Radiologi' , 'Chephalometro', 'normal', 0 , 100000, '2020-03-02 14:47:55', '2020-03-02 14:47:55', Null ),
            ( '4525671', 'Radiologi' , 'Lateral', 'normal', 0 , 0, '2020-03-02 14:47:55', '2020-03-02 14:47:55', Null ),

            ( '4525671', 'Radiologi' , 'Karpal', 'normal', 0 , 100000, '2020-03-02 14:47:55', '2020-03-02 14:47:55', Null ),
            ( '4525672', 'Radiologi' , 'Eissler/Lateral oblique: Body/Ramus', 'normal', 0 , 0, '2020-03-03 14:47:55', '2020-03-03 14:47:55', Null ),
            ( '4525673', 'Radiologi' , 'Antero Posterior (AP) / Postero Anterior (PA)', 'normal', 0 , 0, '2020-03-04 14:47:55', '2020-03-04 14:47:55', Null ),
            ( '4525674', 'Radiologi' , 'Waters', 'normal', 0 , 100000, '2020-03-05 14:47:55', '2020-03-06 14:47:55', Null ),
            ( '4525675', 'Radiologi' , 'TMJ (Transcranial)', 'normal', 0 , 0, '2020-03-06 14:47:55', '2020-03-06 14:47:55', Null ),
            ( '4525676', 'Radiologi' , 'SMV', 'normal', 0 , 0, '2020-03-07 14:47:55', '2020-03-07 14:47:55',Null ),
            ( '4525677', 'Radiologi' , 'Reverse Towne', 'normal', 0 , 0, '2020-03-07 14:47:55', '2020-03-07 14:47:55', Null ),
            ( '4525678', 'Radiologi' , 'CBCT TMJ (Dextra/Sinistra) (Close, Open)', 'cbct', 0 , 0, '2020-03-02 14:47:55', '2020-03-02 14:47:55', Null ),
            ( '4525679', 'Radiologi' , 'CBCT Sinus Max', 'cbct', 0 , 0, '2020-03-02 14:47:55', '2020-03-02 14:47:55', Null ),
            ( '4525610', 'Radiologi' , 'CBCY : RA/RB/Oklusi/gigi/regio', 'cbct', 0 , 0, '2020-03-02 14:47:55', '2020-03-02 14:47:55', Null );"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_radiologi', function (Blueprint $table) {
            $table->dropColumn('teknik_radiologi_id');
        });
    }
}
