<?php

namespace App\Http\Controllers;

use DB;
use Datatables;
use Validator;
use Illuminate\Http\Request;
use App\Http\Responses\SelectOptionResponse;
use App\Repositories\KaryawanRepository;

use App\Karyawan;
use App\MasterSpesialis;
use App\UsersGroups;

class KaryawanController extends Controller
{
    protected $karyawanRepository;

    public function __construct()
    {
        $this->karyawanRepository = new KaryawanRepository();
    }

    public function index()
    {
        $spesialis = MasterSpesialis::get();
        $hakAkses = UsersGroups::where('deleted_at', '=', null)->get();

        return view('pages.karyawan.data_karyawan', compact('spesialis', 'hakAkses'));
    }

    public function create(Request $request)
    {
        $validasi = array(
            'nomor_induk'   => 'required',
            'nama'          => 'required',
            'nik'           => 'required|regex:/^\d+$/|min:16|max:16',
            'tipe'          => 'required',
            'email'         => 'required',
        );

        $validator = Validator::make($request->all(), $validasi);

        if ($validator->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => json_encode($validator->messages())
                    ]
                );
        }

        $checkAvailable = DB::select(
            "SELECT *
            FROM users
            WHERE (username='$request->nomor_induk' OR email='$request->email') AND deleted_at is null;"
        );

        if (count($checkAvailable) == 0) {

            $resultCreate = Karyawan::create(
                [
                    'email'             => $request->email,
                    'username'          => $request->nomor_induk,
                    'password'          => bcrypt($request->nomor_induk),
                    'name'              => $request->nama,
                    'nik'               => $request->nik,
                    'tipe'              => $request->tipe,
                    'spesialis_id'      => $request->spesialis ? $request->spesialis : null,
                    'users_groups_id'   => $request->hak_akses,
                    'kode_dokter_bpjs'  => $request->kode_dokter_bpjs,
                    'nama_dokter_bpjs'  => $request->nama_dokter_bpjs,
                    'sip_nomor'         => $request->sip_nomor,
                    'sip_terbit'        => $request->sip_terbit ? date('Y-m-d', strtotime($request->sip_terbit)) : null,
                    'sip_expired'       => $request->sip_expired ? date('Y-m-d', strtotime($request->sip_expired)) : null
                ]
            );

            $this->karyawanRepository->forgetCache();

            if ($resultCreate) {
                $response   = array(
                    'status'    => true,
                    'message'   => 'Simpan data sukses.'
                );
            } else {
                $response   = array(
                    'status'    => false,
                    'message'   => 'Simpan data gagal.'
                );
            }
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Simpan data gagal, Username atau Email sudah pernah digunakan!'
            );
        }

        return response()->json($response);
    }

    public function update(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'                => 'required',
                'nomor_induk'       => 'required',
                'nama'              => 'required',
                'email'             => 'required',
                'tipe'              => 'required',
            ]
        );


        $checkAvailable = DB::select(
            "SELECT *
            FROM users
            WHERE (username='$request->nomor_induk' OR email='$request->email') AND id<>$request->id AND deleted_at is null;"
        );

        if (count($checkAvailable) == 0) {
            $resultUpdate = Karyawan::where('id', '=', $request->id)
                ->update(
                    [
                        'name'              => $request->nama,
                        'email'             => $request->email,
                        'nik'               => $request->nik,
                        'username'          => $request->nomor_induk,
                        'tipe'              => $request->tipe,
                        'spesialis_id'      => $request->spesialis ? $request->spesialis : null,
                        'users_groups_id'   => $request->hak_akses,
                        'kode_dokter_bpjs'  => $request->kode_dokter_bpjs,
                        'nama_dokter_bpjs'  => $request->nama_dokter_bpjs,
                        'sip_nomor'         => $request->sip_nomor,
                        'sip_terbit'        => $request->sip_terbit ? date('Y-m-d', strtotime($request->sip_terbit)) : null,
                        'sip_expired'       => $request->sip_expired ? date('Y-m-d', strtotime($request->sip_expired)) : null
                    ]
                );

            $this->karyawanRepository->forgetCache();

            if ($resultUpdate) {
                $response   = array(
                    'status'    => true,
                    'message'   => 'Update data sukses.'
                );
            } else {
                $response   = array(
                    'status'    => false,
                    'message'   => 'Update data gagal.'
                );
            }
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Update data gagal, Username atau Email sudah pernah digunakan!'
            );
        }

        return response()->json($response);
    }

    public function delete(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'        => 'required'
            ]
        );

        $resultDelete = Karyawan::where('id', '=', $request->id)->delete();

        $this->karyawanRepository->forgetCache();
        if ($resultDelete) {
            $response   = array(
                'status'    => true,
                'message'   => 'Hapus data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Hapus data gagal.'
            );
        }
        return response()->json($response);
    }

    public function data(Request $request)
    {
        $data = Karyawan::where('users_groups_id', '<>', 2)
            ->with('hakAkses')
            ->get()
            ->each
            ->append('nama_spesialis', 'nama_hak_akses');
        return Datatables::of($data)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'              . $data->id                 . '"
                                    data-nomor_induk="'     . $data->username           . '"
                                    data-nama="'            . $data->name               . '"
                                    data-email="'           . $data->email              . '"
                                    data-nik="'             . $data->nik                . '"
                                    data-tipe="'            . $data->tipe               . '"
                                    data-spesialis="'       . $data->spesialis_id       . '"
                                    data-hakakses="'        . $data->users_groups_id    . '"
                                    data-kodebpjs="'        . $data->kode_dokter_bpjs   . '"
                                    data-namabpjs="'        . $data->nama_dokter_bpjs   . '"
                                    data-sip_nomor="'       . $data->sip_nomor          . '"
                                    data-sip_terbit="'      . $data->sip_terbit         . '"
                                    data-sip_expired="'     . $data->sip_expired        . '"
                                    ><i class="icon-note"></i></button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger"
                                    data-id="'              . $data->id                 . '"
                                    data-nomor_induk="'     . $data->username           . '"
                                    data-nama="'            . $data->name               . '"
                                    data-email="'           . $data->email              . '"
                                    data-nik="'             . $data->nik                . '"
                                    data-tipe="'            . $data->tipe               . '"
                                    data-kodebpjs="'        . $data->kode_dokter_bpjs   . '"
                                    data-namabpjs="'        . $data->nama_dokter_bpjs   . '"
                                    data-sip_nomor="'       . $data->sip_nomor          . '"
                                    data-sip_terbit="'      . $data->sip_terbit         . '"
                                    data-sip_expired="'     . $data->sip_expired        . '"
                                    ><i class="icon-trash"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function getDokter(Request $request)
    {
        $dokter = Karyawan::select('id', 'name')
            ->where('tipe', '=', 'Dokter')
            ->where('name', 'like', '%' . $request->q . '%')
            ->get()
            ->toArray();
        $data = [];
        foreach ($dokter as $dataDokter) {
            $data[] = [
                'id' => $dataDokter['id'],
                'text' => $dataDokter['name'],
            ];
        }

        return response()->json($data);
    }

    public function getPerawat(Request $request)
    {
        $perawat = Karyawan::select('id', 'name')
            ->where('tipe', '=', 'Perawat')
            ->where('name', 'like', '%' . $request->q . '%')
            ->get()
            ->toArray();
        $data = [];
        foreach ($perawat as $dataPerawat) {
            $data[] = [
                'id' => $dataPerawat['id'],
                'text' => $dataPerawat['name'],
            ];
        }

        return response()->json($data);
    }

    public function getNakes(Request $request)
    {
        $nakes = Karyawan::select('id', 'name')
            ->where(function ($query) {
                $query->where('tipe', '=', 'Perawat')
                    ->orWhere('tipe', '=', 'Dokter');
            })
            ->where('name', 'like', '%' . $request->q . '%')
            ->orderBy('name', 'asc')
            ->get()
            ->toArray();
        $data = [];
        foreach ($nakes as $dataNakes) {
            $data[] = [
                'id' => $dataNakes['id'],
                'text' => $dataNakes['name'],
            ];
        }

        return response()->json($data);
    }

    public function getKaryawan(Request $request, int $offset = 0)
    {
        $karyawanOption = Karyawan::select('id', 'tipe', 'name')
            ->where('tipe', '=', 'Karyawan')
            ->where(DB::raw('UPPER(name)'), 'like', '%' . strtoupper($request->q) . '%')
            ->offset($offset)
            ->limit($request->page)
            ->get();
        return new SelectOptionResponse($karyawanOption);
    }
}
