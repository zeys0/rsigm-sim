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
                'total_tarif' => DB::raw('`tarif_pembulatan` * `jumlah`'),
            ]);

        DB::table('log_tindakan')->where('jasa_medis', '>', 0)
            ->update([
                'pph_pr' => 0.05,
                'pph_rp' => DB::raw('(((`jasa_medis` - `diskon_jasa_medis_rp`) * `jumlah`) / 2) * 0.05'),
            ]);
    }
}
