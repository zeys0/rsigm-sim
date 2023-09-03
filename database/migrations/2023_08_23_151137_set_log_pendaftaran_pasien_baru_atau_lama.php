<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class SetLogPendaftaranPasienBaruAtauLama extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::update(
            "UPDATE log_pendaftaran lp
            INNER JOIN pasien p ON lp.pasien_id=p.id
            SET status_pasien='Pasien Baru'
            WHERE LEFT(lp.created_at,10)=LEFT(p.created_at,10);"
        );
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
