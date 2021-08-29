<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LogTindakanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('log_tindakan')->where('total_tarif', '=', 0)
            ->update([
                'total_tarif' => DB::raw('tarif_pembulatan'),
            ]);
    }
}
