<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Doctrine\DBAL\Types\StringType;
use Doctrine\DBAL\Types\Type;

class PasienAddColumnPasienType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Type::hasType('char')) {
            Type::addType('char', StringType::class);
        }

        Schema::table(
            'pasien', 
            function (Blueprint $table) {
                $table->string('pasien_type', 45)->after('id');
                $table->bigInteger('pendidikan_id')->nullable()->change();
                $table->bigInteger('pekerjaan_id')->nullable()->change();
                $table->char('nomor_rm', 50)->nullable()->change();
                $table->string('agama', 20)->nullable()->change();
                $table->char('golongan_darah', 10)->nullable()->change();
                $table->string('status_pernikahan', 20)->nullable()->change();
                $table->char('sim', 30)->nullable()->change();
                $table->char('passport', 30)->nullable()->change();
                $table->text('alergi')->nullable()->change();
                $table->char('kelurahan_id', 10)->nullable()->change();
            }
        );

        DB::table('pasien')
            ->update([
                "pasien_type" => "pasien"
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table(
            'pasien', 
            function (Blueprint $table) {
                $table->dropColumn('pasien_type');
            }
        );
    }
}
