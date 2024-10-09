<?php

namespace App\Repositories;

use App\MasterPasienLuar;
use App\Pasien;
use App\PasienPekerjaan;
use App\PasienPendidikan;
use App\PasienSimLama;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PasienRepository
{
    /**
     * Mengambil data pasien berdasarkan nama.
     *
     * @param string $query
     * @param int    $limit
     * @param int    $offset
     *
     * @return mixed
     */
    public function getPasienByName(string $query = null, int $limit, int $offset = 0)
    {
        if ($query) {
            return Pasien::select('id', 'nama', 'alamat', 'tanggal_lahir', 'telp', 'nomor_rm')
                ->where('deleted_at', '=', null)
                ->where(DB::raw('UPPER(nama)'), 'like', '%'.strtoupper($query).'%')
                ->orwhere(DB::raw('UPPER(nomor_rm)'), 'like', '%'.strtoupper($query).'%')
                ->offset($offset)
                ->limit($limit)
                ->get();
        }
    }

    public function create(Request $request)
    {
        return Pasien::create(
            [
                'nama' => $request->nama,
                'pasien_type' => $request->pasienType,
                'nomor_rm' => $this->createNewNomorRm(),
                'alamat' => $request->alamat,
                'agama' => (!empty($request->custom_agama) ? $request->custom_agama : $request->agama),
                'golongan_darah' => $request->golongan_darah,
                'tanggal_lahir' => date('Y-m-d', strtotime($request->tanggal_lahir)),
                'kelamin' => $request->kelamin,
                'status_pernikahan' => $request->status_pernikahan,
                'pekerjaan' => $request->pekerjaan,
                'telp' => $request->telp,
                'ktp' => ((!empty($request->ktp)) ? $request->ktp : ''),
                'sim' => ((!empty($request->sim)) ? $request->sim : ''),
                'passport' => ((!empty($request->passport)) ? $request->passport : ''),
                'alergi' => $request->alergi,
                'kelurahan_id' => $request->kelurahan_id,
                'kelurahan_nama' => $request->kelurahan_nama,
                'kecamatan_id' => $request->kecamatan_id,
                'kecamatan_nama' => $request->kecamatan_nama,
                'kota_id' => $request->kota_id,
                'kota_nama' => $request->kota_nama,
                'provinsi_id' => $request->provinsi_id,
                'provinsi_nama' => $request->provinsi_nama,
                'pekerjaan_id' => $request->pekerjaan_id,
                'pendidikan_id' => $request->pendidikan_id,
                'ras_id' => $request->ras_id,
            ]
        );
    }

    public function createV2( String $nama, String $pasienType, String $alamat, String $agama, String $golongan_darah, String $tanggal_lahir, String $kelamin, String $status_pernikahan, String $pekerjaan, String $telp, String $ktp, String $sim, String $passport, String $alergi, String $kelurahan_id, String $kelurahan_nama, String $kecamatan_id, String $kecamatan_nama, String $kota_id, String $kota_nama, String $provinsi_id, String $provinsi_nama, String $pekerjaan_id, String $pendidikan_id, String $ras_id )
    {
        return Pasien::create(
            [
                'nama'              => $nama,
                'pasien_type'       => $pasienType,
                'nomor_rm'          => $this->createNewNomorRm(),
                'alamat'            => $alamat,
                'agama'             => $agama,
                'golongan_darah'    => $golongan_darah,
                'tanggal_lahir'     => date('Y-m-d', strtotime($tanggal_lahir)),
                'kelamin'           => $kelamin,
                'status_pernikahan' => $status_pernikahan,
                'pekerjaan'         => $pekerjaan,
                'telp'              => $telp,
                'ktp'               => ((!empty($ktp)) ? $ktp : ''),
                'sim'               => ((!empty($sim)) ? $sim : ''),
                'passport'          => ((!empty($passport)) ? $passport : ''),
                'alergi'            => $alergi,
                'kelurahan_id'      => $kelurahan_id,
                'kelurahan_nama'    => $kelurahan_nama,
                'kecamatan_id'      => $kecamatan_id,
                'kecamatan_nama'    => $kecamatan_nama,
                'kota_id'           => $kota_id,
                'kota_nama'         => $kota_nama,
                'provinsi_id'       => $provinsi_id,
                'provinsi_nama'     => $provinsi_nama,
                'pekerjaan_id'      => $pekerjaan_id,
                'pendidikan_id'     => $pendidikan_id,
                'ras_id'            => $ras_id,
            ]
        );
    }

    /**
     * Cek apakah identitas pasien sudah terdaftar
     *
     * @param string|null $ktp
     * @param string|null $sim
     * @param string|null $passport
     * @return bool
     */
    public function isPasienIdentityRegistered(?string $ktp, ?string $sim, ?string $passport)
    {
        $pasienList = Pasien::where(
            function ($query) use ($ktp, $sim, $passport) {
                if (!empty($ktp)) {
                    $query->orWhere('ktp', '=', $ktp);
                }
                if (!empty($sim)) {
                    $query->orWhere('sim', '=', $sim);
                }
                if (!empty($passport)) {
                    $query->orWhere('passport', '=', $passport);
                }
            }
        )->where('deleted_at', '=', null)
        ->where('pasien_type', 'pasien')
        ->get();

        return count($pasienList) > 0;
    }

    protected function createNewNomorRm()
    {
        $defaultFormat = date('y-m-');
        $getLastNomorRm = DB::select(
            "SELECT IFNULL(MAX(RIGHT(nomor_rm,6)),0) AS id_max
            FROM pasien WHERE pasien_type='pasien';");
        $resultNewNomorRm = $defaultFormat.str_pad(((int) (substr($getLastNomorRm[0]->id_max, -5)) + 1), 6, '0', STR_PAD_LEFT);

        return $resultNewNomorRm;
    }

    public function importData($request)
    {
        return Pasien::create(
            [
                'nama' => $request->nama,
                'pasien_type' => 'pasien',
                'nomor_rm' => $this->createNewNomorRm(),
                'alamat' => $request->alamat,
                'agama' => $request->agama,
                'golongan_darah' => $request->golongan_darah,
                'tanggal_lahir' => date('Y-m-d', strtotime($request->tanggal_lahir)),
                'kelamin' => $request->kelamin,
                'status_pernikahan' => $request->status_pernikahan,
                'pekerjaan' => '',
                'telp' => $request->telp,
                'ktp' => ((!empty($request->ktp)) ? $request->ktp : ''),
                'sim' => ((!empty($request->sim)) ? $request->sim : ''),
                'passport' => ((!empty($request->passport)) ? $request->passport : ''),
                'alergi' => $request->alergi,
                'kelurahan_id' => $request->kelurahan_id,
                'kelurahan_nama' => $request->kelurahan_nama,
                'kecamatan_id' => $request->kecamatan_id,
                'kecamatan_nama' => $request->kecamatan_nama,
                'kota_id' => $request->kota_id,
                'kota_nama' => $request->kota_nama,
                'provinsi_id' => $request->provinsi_id,
                'provinsi_nama' => $request->provinsi_nama,
                'pekerjaan_id' => $request->pekerjaan_id,
                'pendidikan_id' => $request->pendidikan_id
            ]
        )->id;
    }

    public function getPasienSimLama($query = '', $limit, $offset = 0)
    {
        return PasienSimLama::select('id', 'nm', 'almt', 'tgl_lhr', 'telp', 'kd')
            ->where('del', '=', false)
            ->where(DB::raw('UPPER(nm)'), 'like', '%'.strtoupper($query).'%')
            ->orwhere(DB::raw('UPPER(kd)'), 'like', '%'.strtoupper($query).'%')
            ->orderBy('nm', 'asc')
            ->offset($offset)
            ->limit($limit)
            ->get();
    }

    public function createWithOld($request)
    {
        $pasienLama = PasienSimLama::where('id', $request->pasien_id)->first();
        $pekerjaan = PasienPekerjaan::where('pekerjaan', 'LIKE', '%' . $pasienLama->kerja . '%')->first()->id;
        $pendidikan = PasienPendidikan::where('pendidikan', 'LIKE', '%' . $pasienLama->pend . '%')->first()->id;
        $ktp = ($pasienLama->jn_idn == 'ktp') ? abs($pasienLama->no_idn) : '0';
        return Pasien::create(
            [
                'pasien_jenis_id' => $request->pasien_jenis_id,
                'pasien_type' => $request->pasienType,
                'nama' => $pasienLama->nm,
                'nomor_rm' => $pasienLama->kd,
                'alamat' => $pasienLama->almt,
                'agama' => $pasienLama->agama,
                'golongan_darah' => $pasienLama->gol_drh,
                'tanggal_lahir' => date('Y-m-d', strtotime($pasienLama->tgl_lhr)),
                'kelamin' => $pasienLama->kelamin,
                'status_pernikahan' => $pasienLama->stat_nkh,
                'pekerjaan' => $pasienLama->kerja,
                'telp' => $pasienLama->telp,
                'ktp' => ((!empty($ktp)) ? $ktp : ''),
                'sim' => ((!empty($pasienLama->sim)) ? $pasienLama->sim : ''),
                'passport' => ((!empty($pasienLama->passport)) ? $pasienLama->passport : ''),
                'alergi' => $pasienLama->alergi,
                'kelurahan_id' => ((!empty($pasienLama->id_kel)) ? $pasienLama->id_kel : '0') ,
                'pekerjaan_id' => $pekerjaan ?? 0,
                'pendidikan_id' => $pendidikan ?? 0,
                'old_id' => $pasienLama->id
            ]
        );
    }

    public function createPasienLuar($request)
    {
        return Pasien::create(
            [
                'nama' => $request->nama,
                'pasien_type' => $request->pasienType,
                'nomor_rm' => 'Pasien Luar',
                'kelamin' => $request->kelamin,
                'tanggal_lahir' => date('Y-m-d', strtotime($request->tanggal_lahir)),
                'alamat' => $request->alamat,
                'telp' => $request->telp,
                'ktp' => $request->ktp
            ]
        );
    }
}
