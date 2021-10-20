<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTableLogOralScreening extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $logId = DB::table('log_tindakan')->select('log_id')->where('log_type', 'Oral Screening')->get();
        foreach ($logId as $logId) {
            $logOralScreening = DB::table('log_oral_screening')->where('id', $logId->log_id)->first();
            DB::table('log_tindakan')
                ->where([
                    ['log_id', $logId->log_id],
                    ['log_type', 'Oral Screening']
                ])->update([
                    'log_pendaftaran_id' => $logOralScreening->log_pendaftaran_id,
                    'pasien_id' => $logOralScreening->pasien_id,
                ]);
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
