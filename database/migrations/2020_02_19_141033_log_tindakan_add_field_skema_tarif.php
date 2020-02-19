<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogTindakanAddFieldSkemaTarif extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_tindakan',
            function (Blueprint $table) {
                $table->string('kode_tindakan', 45)->after('tindakan_id')->nullable()->comment('Untuk history rekam medis dibuat statis');
                $table->string('nama_tindakan', 45)->after('kode_tindakan')->nullable()->comment('Untuk history rekam medis dibuat statis');
                $table->bigInteger('tarif_jenis_id')->after('nama_tindakan')->nullable();
                $table->string('nama_tarif_jenis', 45)->after('tarif_jenis_id')->nullable()->comment('Untuk history rekam medis dibuat statis');
                $table->decimal('fixed_cost', 12, 0)->default(0)->after('keterangan');
                $table->decimal('variable_cost', 12, 0)->default(0)->after('fixed_cost');
                $table->decimal('total_cost', 12, 0)->default(0)->after('variable_cost');
                $table->decimal('laba', 12, 0)->default(0)->after('total_cost');
                $table->decimal('harga_jual', 12, 0)->default(0)->after('laba');
                $table->decimal('jasa_medis', 12, 0)->default(0)->after('harga_jual');
                $table->decimal('tarif', 12, 0)->default(0)->after('jasa_medis');
                $table->decimal('tarif_pembulatan', 12, 0)->default(0)->after('tarif_pembulatan');

                $table->$table->dropColumn('harga');

                $table->index(['tindakan_id', 'tarif_jenis_id', 'user_id']);
            }
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table(
            'log_tindakan',
            function (Blueprint $table) {
                $table->dropColumn(
                    [
                        'kode_tindakan',
                        'nama_tindakan',
                        'tarif_jenis_id',
                        'nama_tarif_jenis',
                        'fixed_cost',
                        'laba',
                        'harga_jual',
                        'jasa_medis',
                        'tarif',
                        'tarif_pembulatan'
                    ]
                );
                $table->decimal('harga', 12, 0)->default(0);
            }
        );
    }
}
