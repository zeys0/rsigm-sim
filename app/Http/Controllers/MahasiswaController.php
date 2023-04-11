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
use App\LogKlinikIntegrasi;
use App\Repositories\LogDepositRepository;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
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
                                <a href="mahasiswa/detail/'. $data->id .'" class="btn btn-xs btn-success" >
                                    <i class="la flaticon-search-2"></i>
                                </a>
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
            'nomor_mahasiswa'     => 'required',
            'email_mahasiswa'      => 'required',
        ];

        $nim    = $request->nomor_mahasiswa;
        $email  = $request->email_mahasiswa;
        $check  = DB::select(
            "SELECT * FROM users
            WHERE (username='$nim' OR email='$email' )AND deleted_at IS NULL;"
        );

        // $validasi = Validator::make($request->all(), $validator);

        if (count($check)>0) {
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
                'name'              => $request->nama_mahasiswa,
                'email'             => $request->email_mahasiswa,
                'username'          => $request->nomor_mahasiswa,
                'tipe'              => 'Mahasiswa',
                'users_groups_id'   => '2',
                'password'          => bcrypt($request->nomor_mahasiswa),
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

    public function mahasiswaDetail($id)
    {
        $mahasiswa = Users::find($id);

        return view('pages.mahasiswa.detail_mahasiswa', compact('mahasiswa'));
    }

    public function dataPasien($id)
    {
        $data = LogKlinikIntegrasi::where('mahasiswa_id', $id)->with('pendaftaran:id,nomor_pendaftaran', 'pasien:id,nama,nomor_rm');

        return DataTables::of($data)
            ->addColumn(
                'tanggal',
                function ($data) {
                    return Carbon::parse($data->tanggal)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function dataBilling($id)
    {
        $data = DB::select("SELECT 
        log_deposit.log_type, log_deposit.log_table, log_deposit.log_id, log_deposit.tanggal, log_deposit.deposit_in, log_deposit.deposit_out, log_deposit.sisa_saldo, 
        log_billing.log_pendaftaran_id, log_billing.total_bayar as total, 
        case 
            when log_deposit.log_type = 'Billing' then 
                (select group_concat(nama_tindakan) from log_tindakan where log_tindakan.log_pendaftaran_id = log_billing.log_pendaftaran_id group by log_tindakan.log_pendaftaran_id)
	        else 'Deposit masuk'
        end as tindakan
        from log_deposit 
        left join log_billing on log_billing.id = log_deposit.log_id
        where log_deposit.mahasiswa_id = $id 
        order by log_deposit.tanggal desc");

        return DataTables::of($data)
            ->addColumn(
                'tanggal',
                function ($data) {
                    return Carbon::parse($data->tanggal)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'total',
                function ($data) {
                    return number_format($data->total);
                }
            )
            ->addColumn(
                'deposit_in',
                function ($data) {
                    return number_format($data->deposit_in);
                }
            )
            ->addColumn(
                'deposit_out',
                function ($data) {
                    return number_format($data->deposit_out);
                }
            )
            ->addColumn(
                'sisa_saldo',
                function ($data) {
                    return number_format($data->sisa_saldo);
                }
            )
            ->addColumn(
                'tindakan',
                function ($data) {
                    $tindakan = '';
                    foreach (explode(',', $data->tindakan) as $list) {
                        $tindakan .= "- $list<br/>";
                    }
                    return $tindakan;
                }
            )
            ->addIndexColumn()
            ->rawColumns(['tindakan'])
            ->make(true);
    }

    public function printTransaction($id)
    {
        $mahasiswa = Users::find($id);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="mahasiswa_detail_' . $mahasiswa->username . '.xlsx"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_detail_transaksi_mahasiswa.xlsx'));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A3', $mahasiswa->name . " (" . $mahasiswa->username . ")");
        $number         = 1;
        foreach ($spreadsheet->getActiveSheet()->getRowDimensions() as $rd) {
            $rd->setRowHeight(-1);
        }
        foreach ($mahasiswa->logDeposit as $content) {
            $row = 5 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, Carbon::parse($content->tanggal)->locale('id')->isoFormat('Do MMMM YYYY'));
            $sheet->setCellValue('C' . $row, $content->keterangan);
            $sheet->setCellValue('D' . $row, number_format($content->deposit_in));
            $sheet->setCellValue('E' . $row, number_format($content->deposit_out));
            $sheet->setCellValue('F' . $row, number_format($content->sisa_saldo));
            $spreadsheet->getActiveSheet()->getStyle('D'.$row.':F'.$row)->getNumberFormat()->setFormatCode('#,##0');
            $number++;
        }

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A5:F' . $row)->applyFromArray($styleArray);

        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function topUpMahasiswa()
    {
        return view('pages.mahasiswa.top_up_dgm');
    }

    public function getTransaksiTerakhir($id, LogDepositRepository $logDepositRepository)
    {

        $LogDeposit = $logDepositRepository->getDepositHistoryUser($id)->limit(10)->orderBy('tanggal', 'DESC')->get();

        foreach ($LogDeposit as $LogDeposits) {

                $LogDeposits->saldo = $logDepositRepository->getSaldo($LogDeposits->tanggal, $LogDeposits->mahasiswa_id);

        }

        if ( !$LogDeposit->isEmpty() ) {
            $response = [
                'dataTransaksi' => $LogDeposit,
                'status'    => true,
                'message'   => 'data Transaksi sukses.'
            ];
        }else{
            $response = [
                'dataTransaksi' => 0,
                'status'    => true,
                'message'   => 'data Transaksi tidak ada.'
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
            'saldo'         => 'required',
            'nama_mahasiswa'=> 'required',
        ];

        $validasi = Validator::make($request->all(), $validator);

        if ($validasi->fails()) {
            return response()
                ->json(
                    [
                        'status'    => false,
                        'message'   => 'Masukan Jumlah Saldo atau Mahasiswa'
                    ]
                );
        }

        DB::beginTransaction();
        try {

            Users::where('id', $request->id)->increment('deposit', CustomHelpers::parseNumber($request->saldo));
            $updatedSaldo = Users::where('id', '=', $request->id)->first()->deposit;
            $LogDeposit = LogDeposit::create(
                [
                    'mahasiswa_id' => $request->id,
                    'tanggal'      => date('Y-m-d H:i:s'),
                    'log_type'     => "Top Up Deposit",
                    'log_tabel'    => "",
                    'log_id'       => 0,
                    'keterangan'   => "Top Up Deposit",
                    'deposit_in'   => CustomHelpers::parseNumber($request->saldo),
                    'deposit_out'  => CustomHelpers::parseNumber(0),
                    'sisa_saldo' => $updatedSaldo,
                    'user_id'      => Auth::user()->id
                ]
            );

            $user = Users::findOrFail($request->id);

            $mail = [
                'logDeposit' => $LogDeposit,
                'user' => $user
            ];

            // Mail::to($user->email)->send(new TransaksiTopUpEmail($mail));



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
