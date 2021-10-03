<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use App\Pasien;
use App\MasterPasienLuar;
use App\LogPendaftaran;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // update agar pasien luar tidak ditambah lagi ke table pasien apabila seeder dijalankan ulang 
        MasterPasienLuar::all()->each(function($pasienLuar) {
            $cekPasienLuar = Pasien::where([['pasien_type', 'pasien_luar'],['old_id', $pasienLuar->id]])->get();
            if (count($cekPasienLuar) == 0) {
                $pasien = new Pasien;
                $pasien->pasien_type = 'pasien_luar';
                $pasien->nomor_rm = 'Pasien Luar';
                $pasien->nama = $pasienLuar->nama;
                $pasien->ktp = $pasienLuar->ktp;
                $pasien->kelamin = $pasienLuar->kelamin;
                $pasien->tanggal_lahir = $pasienLuar->tanggal_lahir;
                $pasien->alamat = $pasienLuar->alamat;
                $pasien->telp = $pasienLuar->telepon;
                $pasien->old_id = $pasienLuar->id;
                $pasien->save();
            }
        });

        $logPendaftaran = LogPendaftaran::where('pasien_type', 'pasien_luar')->get();
        foreach($logPendaftaran as $logPendaftaran) {
            $pasien = Pasien::where([
                ['old_id', $logPendaftaran->pasien_id],
                ['pasien_type', 'pasien_luar']
            ])->first();
            if($pasien != null) {
                DB::table('log_pendaftaran')->where([
                    ['pasien_id', $pasien->old_id],
                    ['pasien_type', 'pasien_luar']
                ])->update([
                    'pasien_id' => $pasien->id
                ]);
            }
        }

        LogPendaftaran::where('pasien_type', 'pasien_luar')->get()->each(function($logPendaftaran) {
            DB::table('log_radiologi')->where('log_pendaftaran_id', $logPendaftaran->id)
            ->update([
                'pasien_id' => $logPendaftaran->pasien_id
            ]);

            DB::table('riwayat_pasien')->where('log_pendaftaran_id', $logPendaftaran->id)
            ->update([
                'pasien_id' => $logPendaftaran->pasien_id
            ]);

            DB::table('log_spesialis')->where('log_pendaftaran_id', $logPendaftaran->id)
            ->update([
                'pasien_id' => $logPendaftaran->pasien_id,
                'information->pasien_id' => $logPendaftaran->pasien_id,
                'pasien_type' => 'pasien_luar'
            ]);
            
            DB::table('log_billing')->where('log_pendaftaran_id', $logPendaftaran->id)
            ->update([
                'pasien_id' => $logPendaftaran->pasien_id,
            ]);

            DB::table('log_tindakan')->where('log_pendaftaran_id', $logPendaftaran->id)
            ->update([
                'pasien_id' => $logPendaftaran->pasien_id
            ]);
        });
    }
}