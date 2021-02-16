<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFieldRadiologiMasterUnit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement(
            "UPDATE master_unit SET departemen_id=7, tarif_jenis_id=5, unit='Radiologi', deskripsi='Radiologi', log_type='Radiologi', log_table='log_radiologi', created_at=NOW(), updated_at=NOW(), deleted_at=NULL, sort_master_unit=0, rujukan='Aktif' WHERE id=1;"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement(
            "UPDATE master_unit SET departemen_id=6, tarif_jenis_id=6, unit='Radiologi', deskripsi='Radiologi', log_type='Radiologi', log_table='log_radiologi', created_at=NOW(), updated_at=NOW(), deleted_at=NULL, sort_master_unit=0, rujukan='Aktif' WHERE id=1;"
        );
    }
}
