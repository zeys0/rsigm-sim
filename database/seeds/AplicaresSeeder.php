<?php

use App\KetersediaanTempatTidur;
use App\Services\AplicaresService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AplicaresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $aplicares = new AplicaresService();
        $refKamar = $aplicares->getData();
        // dd($refKamar);
        $dataTT = $aplicares->getDatatt();
        // dd($bar->response);
        foreach($dataTT->response as $tt){
            $lastUpdate = Carbon::parse((substr($tt->lastupdate, 0, 20)))->toDateTimeString();
            $namakelas = $aplicares->multi_in_array($tt->kodekelas, $refKamar, 'kodekelas', 'namakelas');
            $ketersediaanTt = new KetersediaanTempatTidur();
            $ketersediaanTt->kode_kelas = $tt->kodekelas;
            $ketersediaanTt->nama_kelas = $namakelas;
            $ketersediaanTt->kode_ruang = $tt->koderuang;
            $ketersediaanTt->nama_ruang = $tt->namaruang;
            $ketersediaanTt->kapasitas = $tt->kapasitas;
            $ketersediaanTt->tersedia = $tt->tersedia;
            $ketersediaanTt->tersedia_l = $tt->tersediapria;
            $ketersediaanTt->tersedia_p = $tt->tersediawanita;
            $ketersediaanTt->tersedia_lp = $tt->tersediapriawanita;
            $ketersediaanTt->updated_at = $lastUpdate;
            $ketersediaanTt->save();
        }
    }


}
