<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Menambahkan kolom `tipe` ke tabel log_farmasi_detail.
 *
 * Kode tipe mengacu pada standar SATU SEHAT (Kemenkes RI):
 * CodeSystem: https://terminology.kemkes.go.id/CodeSystem/medication-type
 * Extension : https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType
 *
 * Kode yang digunakan:
 *   NC  — Non-compound       : Obat non-racikan (paten / generik tunggal)
 *   SD  — Give of such doses : Obat racikan d.t.d (dosis per satuan)
 *   EP  — Divide equal part  : Obat racikan non-d.t.d (bagi rata / tablet dipecah)
 *
 * Pemetaan ke konteks internal sistem:
 *   NC  → obat non-racik biasa (termasuk obat dalam formularium)
 *   SD  → obat racik dengan metode d.t.d
 *   EP  → obat racik non-d.t.d / obat di luar formularium (beli sendiri)
 */
class AddTipeToLogFarmasiDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_farmasi_detail', function (Blueprint $table) {
            $table->enum('tipe', ['NC', 'SD', 'EP'])
                  ->default('NC')
                  ->after('log_farmasi_id')
                  ->comment(
                      'Tipe obat sesuai SATU SEHAT MedicationType | ' .
                      'NC=Non-compound (non-racik) | ' .
                      'SD=Give of such doses (racik d.t.d) | ' .
                      'EP=Divide equal part (racik non-d.t.d / luar formularium)'
                  );
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_farmasi_detail', function (Blueprint $table) {
            $table->dropColumn('tipe');
        });
    }
}