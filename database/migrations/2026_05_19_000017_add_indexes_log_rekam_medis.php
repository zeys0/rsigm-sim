<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesLogRekamMedis extends Migration
{
    public function up()
    {
        Schema::table('log_rekam_medis', function (Blueprint $table) {
            $table->index('log_pendaftaran_id');
            $table->index('tipe');
            $table->index('unit_id');
            $table->index('pasien_id');
            $table->index('deleted_at');
            // composite index untuk idempotency check di migration data
            $table->index(['referensi_id', 'referensi_tabel'], 'idx_referensi');
        });
    }

    public function down()
    {
        Schema::table('log_rekam_medis', function (Blueprint $table) {
            $table->dropIndex(['log_pendaftaran_id']);
            $table->dropIndex(['tipe']);
            $table->dropIndex(['unit_id']);
            $table->dropIndex(['pasien_id']);
            $table->dropIndex(['deleted_at']);
            $table->dropIndex('idx_referensi');
        });
    }
}
