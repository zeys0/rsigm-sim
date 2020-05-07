<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Datatables;
use Carbon\Carbon;
use DB;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Spipu\Html2Pdf\Html2Pdf;

use App\LogTindakan;
use App\Karyawan;

class LaporanKeuanganController extends Controller
{
    public function penerimaan() 
    {
        return view('pages.laporan_keuangan.laporan_keuangan_penerimaan');
    }

    public function penerimaanData(Request $request)
    {
        $dataPendapatan = LogTindakan::where(DB::raw('LEFT(created_at, 10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
            ->where(DB::raw('LEFT(created_at, 10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
            ->with('pasien:id,nama,nomor_rm')
            ->with('tindakan_karyawan')
            ->get();
        
        return Datatables::of($dataPendapatan)
            ->with('total_sum', $dataPendapatan->sum('tarif_pembualatan'))
            ->addColumn(
                'tanggal', 
                function ($dataPendapatan) {
                    return date('Y-m-d', strtotime($dataPendapatan->created_at));
                }
            )
            ->addColumn(
                'dokter', 
                function ($dataPendapatan) {
                    $columnDokter = '';
                    foreach ($dataPendapatan->tindakan_karyawan as $listDokter) {
                        if (substr($listDokter->sebagai, 0, 6)=='Dokter') {
                            $columnDokter .= $listDokter->karyawan->nama . '<br>';
                        }
                    }
                    return $columnDokter;
                }
            )
            ->addColumn(
                'tarif', 
                function ($dataPendapatan) {
                    return number_format($dataPendapatan->tarif_pembulatan);
                }
            )
            ->addColumn(
                'jasa_medis', 
                function ($dataPendapatan) {
                    return number_format($dataPendapatan->jasa_medis);
                }
            )
            ->rawColumns(['dokter'])
            ->addIndexColumn()
            ->make(true);
    }

    public function pendapatanDataExcel(Request $request)
    {
        $dataPendapatan = LogTindakan::where(DB::raw('LEFT(created_at, 10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
            ->where(DB::raw('LEFT(created_at, 10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
            ->get();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_keuangan_penerimaan_' . date('YmdHis') . '.xlsx"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan_keuangan_penerimaan.xlsx'));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A9', 'Periode : ' . Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));
        $number         = 1;
        $total_biaya    = 0;
        foreach ($spreadsheet->getActiveSheet()->getRowDimensions() as $rd) { 
            $rd->setRowHeight(-1); 
        }
        foreach ($dataPendapatan as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, Carbon::parse($content->created_at)->locale('id')->isoFormat('Do MMMM YYYY'));
            if ($content->pasien <> null) {
                $sheet->setCellValue('C' . $row, $content->pasien->nomor_rm);
                $sheet->setCellValue('D' . $row, $content->pasien->nama);
            }
            $namaDokter     = '';
            foreach ($content->tindakan_karyawan as $listDokter) {
                if (substr($listDokter->sebagai, 0, 6)=='Dokter') {
                    if ($namaDokter=='') {
                        $namaDokter .= $listDokter->karyawan->nama;
                    } else {
                        $namaDokter .= PHP_EOL . $listDokter->karyawan->nama;
                    }
                }
            }
            $sheet->setCellValue('E' . $row, $namaDokter);
            $sheet->getStyle('E' . $row)->getAlignment()->setWrapText(true);
            $sheet->setCellValue('F' . $row, $content->kode_tindakan);
            $sheet->setCellValue('G' . $row, $content->nama_tindakan);
            $sheet->setCellValue('H' . $row, $content->tarif_pembulatan);
            $number++;
            $total_biaya    = $total_biaya + $content->tarif_pembulatan;
        }
        $row = 10 + $number;
        $sheet->mergeCells('A'.$row.':G'.$row);
        $sheet->setCellValue('A'. $row, 'GrandTotal');
        $sheet->getStyle('A'. $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('H'. $row, $total_biaya);
        $sheet->getStyle('A'.$row.':H'.$row)->getFont()->setBold(true);
        
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A11:H' . $row)->applyFromArray($styleArray);

        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function pendapatanDataPdf(Request $request) 
    {
        $data['data'] = LogTindakan::where(DB::raw('LEFT(created_at, 10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
        ->where(DB::raw('LEFT(created_at, 10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
        ->get();
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $filename = "laporan_keuangan_penerimaan".date('ymdHis').".pdf";
        $content        = view('pages.printTemplate.print_laporan_penerimaan', $data)->render();
        $html2pdf       = new Html2Pdf('L', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename); 

    }

    public function jasaMedis() 
    {
        return view('pages.laporan_keuangan.laporan_keuangan_jasa_medis');
    }

    public function jasaMedisData(Request $request)
    {
        $tanggal_awal   = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir  = date('Y-m-d', strtotime($request->tanggal_akhir));
        $dataJasaMedis  = DB::select(
            "SELECT a.karyawan_id, b.nama, c.*, d.nomor_rm, d.nama AS nama_pasien
            FROM log_tindakan_karyawan a
                INNER JOIN karyawan b ON a.karyawan_id=b.id 
                INNER JOIN log_tindakan c ON a.log_tindakan_id=c.id 
                INNER JOIN pasien d ON c.pasien_id=d.id
            WHERE a.sebagai LIKE 'Dokter%' AND LEFT(c.created_at,10)>='$tanggal_awal' AND
                LEFT(c.created_at,10)<='$tanggal_akhir';"
        );

        $dataJasaMedisSum  = DB::select(
            "SELECT sum(c.jasa_medis) AS total_jasa_medis
            FROM log_tindakan_karyawan a
                INNER JOIN karyawan b ON a.karyawan_id=b.id 
                INNER JOIN log_tindakan c ON a.log_tindakan_id=c.id 
                INNER JOIN pasien d ON c.pasien_id=d.id
            WHERE a.sebagai LIKE 'Dokter%' AND LEFT(c.created_at,10)>='$tanggal_awal' AND
                LEFT(c.created_at,10)<='$tanggal_akhir';"
        );
        
        return Datatables::of($dataJasaMedis)
            ->with('total_sum', (count($dataJasaMedisSum)==0 ? 0 : $dataJasaMedisSum[0]->total_jasa_medis))
            ->addColumn(
                'tanggal', 
                function ($dataJasaMedis) {
                    return date('Y-m-d', strtotime($dataJasaMedis->created_at));
                }
            )
            ->addColumn(
                'jasa_medis', 
                function ($dataJasaMedis) {
                    return number_format($dataJasaMedis->jasa_medis);
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function jasaMedisDataExcel(Request $request)
    {
        $tanggal_awal   = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir  = date('Y-m-d', strtotime($request->tanggal_akhir));
        $dataJasaMedis  = DB::select(
            "SELECT a.karyawan_id, b.nama, c.*, d.nomor_rm, d.nama AS nama_pasien
            FROM log_tindakan_karyawan a
                INNER JOIN karyawan b ON a.karyawan_id=b.id 
                INNER JOIN log_tindakan c ON a.log_tindakan_id=c.id 
                INNER JOIN pasien d ON c.pasien_id=d.id
            WHERE a.sebagai LIKE 'Dokter%' AND LEFT(c.created_at,10)>='$tanggal_awal' AND
                LEFT(c.created_at,10)<='$tanggal_akhir'
            ORDER BY b.nama,c.id;"
        );

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_keuangan_jasa_medis_' . date('YmdHis') . '.xlsx"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan_keuangan_jasa_medis.xlsx'));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A9', 'Periode : ' . Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));
        $number         = 1;
        $total_biaya    = 0;
        foreach ($spreadsheet->getActiveSheet()->getRowDimensions() as $rd) { 
            $rd->setRowHeight(-1); 
        }
        foreach ($dataJasaMedis as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, $content->nama);
            $sheet->setCellValue('C' . $row, Carbon::parse($content->created_at)->locale('id')->isoFormat('Do MMMM YYYY'));
            $sheet->setCellValue('D' . $row, $content->nomor_rm);
            $sheet->setCellValue('E' . $row, $content->nama_pasien);
            $sheet->setCellValue('F' . $row, $content->kode_tindakan);
            $sheet->setCellValue('G' . $row, $content->nama_tindakan);
            $sheet->setCellValue('H' . $row, $content->jasa_medis);
            $number++;
            $total_biaya    = $total_biaya + $content->jasa_medis;
        }
        $row = 10 + $number;
        $sheet->mergeCells('A'.$row.':G'.$row);
        $sheet->setCellValue('A'. $row, 'GrandTotal');
        $sheet->getStyle('A'. $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('H'. $row, $total_biaya);
        $sheet->getStyle('A'.$row.':H'.$row)->getFont()->setBold(true);
        
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A11:H' . $row)->applyFromArray($styleArray);

        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function jasaMedisDataPdf(Request $request) 
    {
        $data['tanggal_awal']       = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['tanggal_akhir']      = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['printedBy']          = Auth::user()->name;
        $data['printDate']          = date('d/m/Y H:i:s', strtotime(now()));
        $data['tanggal_sekarang']   = Carbon::parse(date('Y-m-d'))->locale('id')->isoFormat('Do MMMM YYYY');
        
        $tanggal_awal   = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir  = date('Y-m-d', strtotime($request->tanggal_akhir));

        $data['data']   =  DB::select(
            "SELECT a.karyawan_id, b.nama, c.*, d.nomor_rm, d.nama AS nama_pasien,
            CASE
                WHEN c.log_table='log_igd' THEN (SELECT li.log_pendaftaran_id FROM log_igd li WHERE li.id=c.log_id)
                WHEN c.log_table='log_spesialist' THEN (SELECT ls.log_pendaftaran_id FROM log_spesialis ls WHERE ls.id=c.log_id)
                WHEN c.log_table='log_rawat_inap' THEN (SELECT lri.log_pendaftaran_id FROM log_rawat_inap lri WHERE lri.id=c.log_id)
                ELSE 0
            END AS pendaftaran_id
            FROM log_tindakan_karyawan a
                    INNER JOIN karyawan b ON a.karyawan_id=b.id 
                    INNER JOIN log_tindakan c ON a.log_tindakan_id=c.id 
                    INNER JOIN pasien d ON c.pasien_id=d.id
            WHERE a.sebagai LIKE 'Dokter%' AND LEFT(c.created_at,10)>='$tanggal_awal' AND
                LEFT(c.created_at,10)<='$tanggal_akhir'
            ORDER BY b.nama,c.id,pendaftaran_id;"
        );
        
        $filename       = "laporan_keuangan_jasa_medis".date('ymdHis').".pdf";
        $content        = view('pages.printTemplate.print_laporan_jasa_medis', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename); 

    }

    public function jasaMedisDataPdf_v2(Request $request) 
    {
        $data['tanggal_awal']   = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['tanggal_akhir']  = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['printedBy']      = Auth::user()->name;
        $data['printDate']      = date('d/m/Y H:i:s', strtotime(now()));
        
        $tanggal_awal       = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir      = date('Y-m-d', strtotime($request->tanggal_akhir));
        $data['listDoker']  = Karyawan::where('tipe', '=', 'Dokter')->get();
        
        $filename       = "laporan_keuangan_jasa_medis".date('ymdHis').".pdf";
        $content        = view('pages.printTemplate.print_laporan_jasa_medis_v2', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename); 

    }
}
