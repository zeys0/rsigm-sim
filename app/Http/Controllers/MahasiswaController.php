<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

use App\Http\Responses\SelectOptionResponse;

use Illuminate\Support\Facades\Mail;
use App\Mail\TransaksiTopUpEmail;

use App\Users;
use App\LogDeposit;

use App\Helpers\CustomHelpers;
use App\Repositories\LogDepositRepository;

use Yajra\DataTables\Facades\DataTables;

class MahasiswaController extends Controller
{
    /**
     * Halaman index data mahasiswa
     * 
     * @return view
     */
    public function index()
    {
        return view('pages.mahasiswa.data_mahasiswa');
    }

    /**
     * FUngsi untuk get data mahasiswa
     * 
     * @param $request menerima data request
     * 
     * @return datatables
     */
    public function data(Request $request)
    {
        if ($request->ajax()) {
            $dataMahasiswa = Users::where('users_groups_id', '2')->get(['id', 'name', 'username', 'email', 'deposit']);
            return Datatables::of($dataMahasiswa)
                ->addColumn(
                    'action',
                    function ($data) {
                        return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning" 
                                    data-id="'                  . $data->id                       . '" 
                                    data-nama-mahasiswa="'      . $data->name                     . '" 
                                    data-nomor-mahasiswa="'     . $data->username                        . '"
                                    data-email-mahasiswa="'     . $data->email                     . '"
                                    ><i class="icon-note"></i>
                                </button>
                                <button id="btn-hapus" class="btn btn-xs btn-danger" 
                                    data-id=            "'      . $data->id                           . '" 
                                    data-nama-mahasiswa="'      . $data->name                         . '" 
                                    data-nomor-mahasiswa="'     . $data->username                            . '"
                                    data-email-mahasiswa="'     . $data->email                         . '"
                                    ><i class="icon-trash"></i>
                                </button>
                            </div>';
                    }
                )
                ->addIndexColumn()
                ->rawColumns(['action', 'deposit'])
                ->make(true);
        }
    }

    public function update(Request $request)
    {
        $validator =  [
            'nama_mahasiswa'      => 'required',
            'nomor_mahasiswa'     => 'required',
            'email_mahasiswa'      => 'required',
        ];

        $validasi = Validator::make($request->all(), $validator);

        if ($validasi->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => 'Email atau NIM sudah terdaftar!'
                    ]
                );
        }

        $resultUpdate = Users::where('id', '=', $request->id)
            ->update(
                [
                    'name'      => $request->nama_mahasiswa,
                    'email'     => $request->email_mahasiswa,
                    'username'  => $request->nomor_mahasiswa
                ]
            );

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
        return response()->json($response);
    }

    public function create(Request $request)
    {
        $validator =  [
            'nama_mahasiswa'      => 'required',
            'nomor_mahasiswa'     => 'required|unique:users,username,NULL,id,deleted_at,NULL',
            'email_mahasiswa'      => 'required|unique:users,email,NULL,id,deleted_at,NULL',
        ];

        $validasi = Validator::make($request->all(), $validator);

        if ($validasi->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => 'Email atau NIM sudah terdaftar!'
                    ]
                );
        }

        $resultUpdate = Users::create(
            [
                'name'      => $request->nama_mahasiswa,
                'email'     => $request->email_mahasiswa,
                'username'  => $request->nomor_mahasiswa,
                'users_groups_id' => '2',
                'password'  => bcrypt($request->nomor_mahasiswa),
            ]
        );

        if ($resultUpdate) {
            $response   = array(
                'status'    => true,
                'message'   => 'Tambah data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Tambah data gagal.'
            );
        }
        return response()->json($response);
    }

    public function destroy(Request $request)
    {
        $this->validate(
            $request,
            [
                'id'        => 'required'
            ]
        );

        $resultDelete = users::where('id', $request->id)->delete();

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

    public function topUpMahasiswa()
    {
        return view('pages.mahasiswa.top_up_dgm');
    }

    public function getTransaksiTerakhir($id, LogDepositRepository $logDepositRepository)
    {
        
        $LogDeposit = $logDepositRepository->getDepositHistoryUser($id)->limit(10)->orderBy('tanggal', 'DESC')->get();
        
        foreach ($LogDeposit as $LogDeposits) {
            if ($LogDeposits->deposit_out != 0) {
                $LogDeposits->saldo = $logDepositRepository->getSaldo($LogDeposits->tanggal, $LogDeposits->mahasiswa_id, $LogDeposits->deposit_out);
            } else {
                $LogDeposits->saldo = $logDepositRepository->getSaldo($LogDeposits->tanggal, $LogDeposits->mahasiswa_id);
            }
            
        }

        if ( $LogDeposit ) {
            $response = [
                'dataTransaksi' => $LogDeposit,
                'status'    => true,
                'message'   => 'data Transaksi sukses.'
            ];
        }else{
            $response = [
                'dataTransaksi' => $LogDeposit,
                'status'    => false,
                'message'   => 'data Transaksi gagal.'
            ];
        }

        return response()->json($response);
    }

    public function getMahasiswa(Request $request)
    {
        $mahasiswaOption = Users::select('id', 'name', 'username', 'email', 'deposit')
            ->where([
                [DB::raw('UPPER(name)'), 'like', '%' . strtoupper($request->q) . '%'],
                ['users_groups_id', '=','2'],
                ['deleted_at', '=', null]
            ])
            ->orWhere([
                [DB::raw('username'), 'like', '%' . $request->q . '%'],
                ['users_groups_id', '=','2'],
                ['deleted_at', '=', null]
            ])
            ->offset(0)
            ->limit($request->page)
            ->get();
            
        return new SelectOptionResponse($mahasiswaOption);
    }

    public function insertSaldo(Request $request)
    {

        $validator =  [
            'saldo'      => 'required',
            'nama_mahasiswa' => 'required',
        ];

        $validasi = Validator::make($request->all(), $validator);

        if ($validasi->fails()) {
            return response()
                ->json(
                    [
                        'status' => false,
                        'message'   => 'Masukan Jumlah Saldo atau Mahasiswa'
                    ]
                );
        }

        DB::beginTransaction();
        try {

            $logDeposit = logDeposit::create(
                [
                    'mahasiswa_id' => $request->id,
                    'tanggal'      => date('Y-m-d H:i:s'),
                    'log_type'     => null,
                    'log_tabel'    => null,
                    'log_id'       => null,
                    'keterangan'   => "Top Up Deposit",
                    'deposit_in'   => CustomHelpers::parseNumber($request->saldo),
                    'deposit_out'  => CustomHelpers::parseNumber(0),
                    'user_id'      => Auth::user()->id
                ]
            );

            $user = Users::findOrFail($request->id);

            $mail = [
                'logDeposit' => $logDeposit,
                'user' => $user
            ];

            Mail::to($user->email)->send(new TransaksiTopUpEmail($mail));

            Users::where('id', $request->id)->increment('deposit', CustomHelpers::parseNumber($request->saldo));


            DB::commit();
            $response = [
                'status' => true,
                'message' => 'Top Up berhasil'
            ];
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Gagal mengedit data'
            ];
            throw $e;
        }

        return response()->json($response);
    }
}
