<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateMasterUnitIbsLogType extends Migration
{
    public function up()
    {
        DB::table('master_unit')
            ->where('log_type', 'Instalasi Bedah Sentral')
            ->update(['log_type' => 'IBS']);

        DB::table('riwayat_pasien')
            ->where('log_type', 'Instalasi Bedah Sentral')
            ->update(['log_type' => 'IBS']);
    }

    public function down()
    {
        DB::table('master_unit')
            ->where('log_type', 'IBS')
            ->update(['log_type' => 'Instalasi Bedah Sentral']);

        DB::table('riwayat_pasien')
            ->where('log_type', 'IBS')
            ->update(['log_type' => 'Instalasi Bedah Sentral']);
    }
}
