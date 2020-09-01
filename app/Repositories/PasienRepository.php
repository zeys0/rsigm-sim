<?php

namespace App\Repositories;

use App\Pasien;
use App\PasienSimLama;
use DB;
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
        if ( $query ) {
            return Pasien::select('id', 'nama', 'alamat', 'tanggal_lahir', 'telp', 'nomor_rm')
                        ->where('deleted_at', '=', null)
                        ->where(DB::raw('UPPER(nama)'), 'like', '%'.strtoupper($query).'%')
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
                'nomor_rm' => $this->createNewNomorRm(),
                'alamat' => $request->alamat,
                'agama' => $request->agama,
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
                'pekerjaan_id' => $request->pekerjaan_id,
                'pendidikan_id' => $request->pendidikan_id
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
        )->where('deleted_at', '=', null)->get();

        return count($pasienList) > 0;
    }

    protected function createNewNomorRm()
    {
        $defaultFormat = date('y-m-');
        $getLastNomorRm = DB::table('pasien')->select(DB::raw('IFNULL(MAX(nomor_rm),0) as id_max'))
            ->where('nomor_rm', 'like', '%'.$defaultFormat.'%')
            ->first();
        $resultNewNomorRm = $defaultFormat.str_pad(((int) (substr($getLastNomorRm->id_max, -5)) + 1), 6, '0', STR_PAD_LEFT);

        return $resultNewNomorRm;
    }

    public function importData($request)
    {
        return Pasien::create(
            [
                'nama' => $request->nama,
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
                'pekerjaan_id' => $request->pekerjaan_id,
                'pendidikan_id' => $request->pendidikan_id
            ]
        )->id;
    }

    public function getPasienSimLama($query = null, $limit, $offset = 0)
    {
        if ( $query ) {
            return PasienSimLama::select('id', 'nm', 'almt', 'tgl_lhr', 'telp', 'kd')
                        ->where('del', '=', false)
                        ->where(DB::raw('UPPER(nm)'), 'like', '%'.strtoupper($query).'%')
                        ->offset($offset)
                        ->limit($limit)
                        ->get();
        }
    }
}
