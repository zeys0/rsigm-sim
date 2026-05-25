<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLogTableAddLogControlId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('log_spesialis')) {
            Schema::table('log_spesialis', function (Blueprint $table) {
                $table->unsignedBigInteger('log_kontrol_id')->nullable();
            });
        }

        if (Schema::hasTable('log_igd')) {
            Schema::table('log_igd', function (Blueprint $table) {
                $table->unsignedBigInteger('log_kontrol_id')->nullable();
            });
        }

        if (Schema::hasTable('log_klinik_integrasi')) {
            Schema::table('log_klinik_integrasi', function (Blueprint $table) {
                $table->unsignedBigInteger('log_kontrol_id')->nullable();
            });
        }

        if (Schema::hasTable('log_rekam_medis')) {
            Schema::table('log_rekam_medis', function (Blueprint $table) {
                $table->unsignedBigInteger('log_kontrol_id')->nullable();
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
        if (Schema::hasTable('log_spesialis')) {
            Schema::table('log_spesialis', function (Blueprint $table) {
                $table->dropColumn('log_kontrol_id');
            });
        }

        if (Schema::hasTable('log_igd')) {
            Schema::table('log_igd', function (Blueprint $table) {
                $table->dropColumn('log_kontrol_id');
            });
        }

        if (Schema::hasTable('log_klinik_integrasi')) {
            Schema::table('log_klinik_integrasi', function (Blueprint $table) {
                $table->dropColumn('log_kontrol_id');
            });
        }

        if (Schema::hasTable('log_rekam_medis')) {
            Schema::table('log_rekam_medis', function (Blueprint $table) {
                $table->dropColumn('log_kontrol_id');
            });
        }
    }
}
