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
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Spipu\Html2Pdf\Html2Pdf;

use App\LogTindakan;
use App\Karyawan;

class LaporanKeuanganController extends Controller
{
    public function penerimaan($bulan = null, $tahun = null)
    {
        $tanggalAwal = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->firstOfMonth()->format('Y-m-d') : null;
        $tanggalAkhir = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->lastOfMonth()->format('Y-m-d') : null;

        return view('pages.laporan_keuangan.laporan_keuangan_penerimaan', compact('tanggalAwal', 'tanggalAkhir'));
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
                        if (substr($listDokter->sebagai, 0, 6) == 'Dokter') {
                            $columnDokter .= $listDokter->karyawan ? $listDokter->karyawan->name : "" . '<br>';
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

        $dataPerProfitCenter = DB::select(
            "SELECT
            CASE
                WHEN lt.log_type = 'Spesialis' THEN (SELECT md.nama FROM log_spesialis sp  JOIN master_unit mu ON sp.unit_id = mu.id LEFT JOIN master_departemen md ON mu.departemen_id = md.id  WHERE sp.id = lt.log_id)
                WHEN lt.log_type = 'Rawat Inap' THEN 'Rawat Inap'
                WHEN lt.log_type = 'IGD' THEN 'IGD'
                ELSE 'Not found'
            END as nama_unit,
            SUM(lt.tarif_pembulatan) as total
            FROM log_tindakan lt
            WHERE
                LEFT(lt.created_at, 10) >= '$request->tanggal_awal' AND
                LEFT(lt.created_at, 10) <= '$request->tanggal_akhir'
            GROUP BY nama_unit"
        );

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
                $sheet->setCellValue('C' . $row, $content->pasien->nama);
            }
            $namaDokter     = '';
            foreach ($content->tindakan_karyawan as $listDokter) {
                if (substr($listDokter->sebagai, 0, 6) == 'Dokter') {
                    if ($namaDokter == '') {
                        $namaDokter .= $listDokter->karyawan->name;
                    } else {
                        $namaDokter .= PHP_EOL . $listDokter->karyawan->name;
                    }
                }
            }
            $sheet->setCellValue('D' . $row, $namaDokter);
            $sheet->setCellValue('E' . $row, $content->profit_center);
            $sheet->setCellValue('F' . $row, $content->kode_tindakan);
            $sheet->setCellValue('G' . $row, $content->nama_tindakan);
            $sheet->setCellValue('H' . $row, $content->tarif_pembulatan);
            $number++;
            $total_biaya    = $total_biaya + $content->tarif_pembulatan;
        }
        $row = 10 + $number;
        $sheet->mergeCells('A' . $row . ':G' . $row);
        $sheet->setCellValue('A' . $row, 'Total');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('H' . $row, $total_biaya);
        $sheet->getStyle('A' . $row . ':H' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':H' . $row)->getFont()->setSize(11);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A11:H' . $row)->applyFromArray($styleArray);

        $profitRow = 13 + $number;
        $initialProfitRow = $profitRow + 1;
        $numRow = 1;
        $sheet->mergeCells('A' . $profitRow . ':C' . $profitRow);
        $sheet->setCellValue('A' . $profitRow, 'Detail per Profit Center');
        $sheet->getStyle('A' . $profitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('A' . $profitRow . ':C' . $profitRow)->getFont()->setBold(true);
        $sheet->getStyle('A' . $profitRow . ':C' . $profitRow)->getFont()->setSize(11);

        $sheet->setCellValue('A' . $initialProfitRow, "No");
        $sheet->setCellValue('B' . $initialProfitRow, "Profit Center");
        $sheet->setCellValue('C' . $initialProfitRow, "Total");
        $sheet->getStyle('A' . $initialProfitRow)->getFont()->setBold(true);
        $sheet->getStyle('A' . $initialProfitRow)->getFont()->setSize(11);
        $sheet->getStyle('A' . $initialProfitRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('A' . $initialProfitRow)->getFill()->getStartColor()->setRGB('CCCCCC');
        $sheet->getStyle('A' . $initialProfitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . $initialProfitRow)->getFont()->setBold(true);
        $sheet->getStyle('B' . $initialProfitRow)->getFont()->setSize(11);
        $sheet->getStyle('B' . $initialProfitRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('B' . $initialProfitRow)->getFill()->getStartColor()->setRGB('CCCCCC');
        $sheet->getStyle('B' . $initialProfitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C' . $initialProfitRow)->getFont()->setBold(true);
        $sheet->getStyle('C' . $initialProfitRow)->getFont()->setSize(11);
        $sheet->getStyle('C' . $initialProfitRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('C' . $initialProfitRow)->getFill()->getStartColor()->setRGB('CCCCCC');
        $sheet->getStyle('C' . $initialProfitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $profitRow = $initialProfitRow + 1;

        foreach ($dataPerProfitCenter as $profit) {
            $sheet->setCellValue('A' . $profitRow, $numRow++);
            $sheet->setCellValue('B' . $profitRow, $profit->nama_unit);
            $sheet->getStyle('B' . $profitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            $sheet->setCellValue('C' . $profitRow, number_format($profit->total));
            $sheet->getStyle('C' . $profitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            $profitRow++;
        }

        $sheet->getStyle('A' . $initialProfitRow . ':C' . ($profitRow - 1))->applyFromArray($styleArray);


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
        $filename = "laporan_keuangan_penerimaan" . date('ymdHis') . ".pdf";
        $content        = view('pages.printTemplate.print_laporan_penerimaan', $data)->render();
        $html2pdf       = new Html2Pdf('L', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }

    public function jasaMedis($bulan = null, $tahun = null)
    {
        $tanggalAwal = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->firstOfMonth()->format('Y-m-d') : null;
        $tanggalAkhir = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->lastOfMonth()->format('Y-m-d') : null;

        return view('pages.laporan_keuangan.laporan_keuangan_jasa_medis', compact('tanggalAwal', 'tanggalAkhir'));
    }

    public function jasaMedisData(Request $request)
    {
        $tanggal_awal   = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir  = date('Y-m-d', strtotime($request->tanggal_akhir));
        $dataJasaMedis  = DB::select(
            "SELECT a.karyawan_id, b.name, c.*, d.nomor_rm, d.nama AS nama_pasien
            FROM log_tindakan_karyawan a
                INNER JOIN users b ON a.karyawan_id=b.id 
                INNER JOIN log_tindakan c ON a.log_tindakan_id=c.id 
                INNER JOIN pasien d ON c.pasien_id=d.id
            WHERE a.sebagai LIKE 'Dokter%' AND LEFT(c.created_at,10)>='$tanggal_awal' AND
                LEFT(c.created_at,10)<='$tanggal_akhir';"
        );

        $dataJasaMedisSum  = DB::select(
            "SELECT sum(c.jasa_medis) AS total_jasa_medis
            FROM log_tindakan_karyawan a
                INNER JOIN users b ON a.karyawan_id=b.id 
                INNER JOIN log_tindakan c ON a.log_tindakan_id=c.id 
                INNER JOIN pasien d ON c.pasien_id=d.id
            WHERE a.sebagai LIKE 'Dokter%' AND LEFT(c.created_at,10)>='$tanggal_awal' AND
                LEFT(c.created_at,10)<='$tanggal_akhir';"
        );

        return Datatables::of($dataJasaMedis)
            ->with('total_sum', (count($dataJasaMedisSum) == 0 ? 0 : $dataJasaMedisSum[0]->total_jasa_medis))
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

    public function headerExcell($spreadsheet, int $index)
    {
        $drawing = new Drawing;
        $drawing->setName('Logo');
        $drawing->setPath(public_path('images/header.png'));
        $drawing->setWidthAndHeight(850, 400);
        $drawing->setCoordinates('A1');
        $drawing->setWorksheet($spreadsheet->getActiveSheet($index)->mergeCells('A1:F9'));
    }

    public function jasaMedisDataExcel(Request $request)
    {
        $tanggal_awal   = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir  = date('Y-m-d', strtotime($request->tanggal_akhir));
        $tanggal_sekarang = Carbon::parse(date('Y-m-d'))->locale('id')->isoFormat('Do MMMM YYYY');
        $dataJasaMedis  = DB::select(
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
        $tanggal_awal   = date('d-m-Y', strtotime($request->tanggal_awal));
        $tanggal_akhir  = date('d-m-Y', strtotime($request->tanggal_akhir));
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_keuangan_jasa_medis_' . date('YmdHis') . '.xlsx"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan_keuangan_jasa_medis.xlsx'));

        $borderArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ]
        ];

        $dokter     = '';
        $noPendaftaran = 0;
        $index      = 0;
        $subTotal   = 0;
        $grandTotal = 0;
        $nomor = 1;
        $row = 11;

        foreach ($dataJasaMedis as $data) {

            if ($dokter == '') {

                $noPendaftaran = $data->pendaftaran_id;
                $subTotal = $data->jasa_medis;
                $grandTotal = $grandTotal + $subTotal;
                $dokter = $data->nama;
                $this->headerExcell($spreadsheet, $index);

                $spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(false);
                $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(5);

                foreach (range('B', 'E') as $columnWidth) {
                    $spreadsheet->getActiveSheet()->getColumnDimension($columnWidth)->setWidth(18);
                }

                $spreadsheet->getActiveSheet()->setTitle($data->nama);
                $spreadsheet->getActiveSheet()->mergeCells('A11:F11');
                $spreadsheet->getActiveSheet()->setCellValue('A' . $row, 'Laporan Jasa Medis');
                $spreadsheet->getActiveSheet()->getStyle('A' . $row . ':A' . ($row + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('A' . $row . ':A' . ($row + 1))->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 1), $data->nama)->mergeCells('A' . ($row + 1) . ':F' . ($row + 1));
                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 2), 'Periode ' . $tanggal_awal . ' s.d. ' . $tanggal_akhir)->mergeCells('A' . ($row + 2) . ':F' . ($row + 2));

                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1) . ':F' . ($row + 4))->getFont()->setSize(10);
                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 4), 'Nomor RM')->mergeCells('A' . ($row + 4) . ':B' . ($row + 4));
                $spreadsheet->getActiveSheet()->setCellValue('C' . ($row + 4), $data->nomor_rm);
                $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 4), 'Tanggal');
                $spreadsheet->getActiveSheet()->setCellValue('F' . ($row + 4), date('d-m-Y', strtotime($data->created_at)));


                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 5), 'Nama Pasien')->mergeCells('A' . ($row + 5) . ':B' . ($row + 5));
                $spreadsheet->getActiveSheet()->setCellValue('C' . ($row + 5), $data->nama_pasien);
                $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 5), 'Nomor Pendaftaran');
                $spreadsheet->getActiveSheet()->setCellValue('F' . ($row + 5), $data->pendaftaran_id);

                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 6) . ':E' . ($row + 6))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 6) . ':E' . ($row + 6))->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('A0A0A0');
                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 5) . ':E' . ($row + 6))->getFont()->setSize(10);

                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 6) . ':F' . ($row + 6))->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 6), 'No');
                $spreadsheet->getActiveSheet()->mergeCells('B' . ($row + 6) . ':D' . ($row + 6))->setCellValue('B' . ($row + 6), 'Nama Tindakan');
                $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 6), 'Jasa Medis')->mergeCells('E' . ($row + 6) . ':F' . ($row + 6));
                //data
                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 7), $nomor);
                $spreadsheet->getActiveSheet()->setCellValue('B' . ($row + 7), $data->nama_tindakan)->mergeCells('B' . ($row + 7) . ':D' . ($row + 7));
                $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 7), number_format($data->jasa_medis))->mergeCells('E' . ($row + 7) . ':F' . ($row + 7));
                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 7) . ':F' . ($row + 7))->getFont()->setSize(10);
                $spreadsheet->getActiveSheet()->getStyle('E' . ($row + 7))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);


                $row = $row + 7;
                $nomor++;
            } elseif ($dokter != $data->nama) {

                $spreadsheet->getActiveSheet()->getStyle('A' . ($row - 1) . ':F' . ($row + 1))->applyFromArray($borderArray);
                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1) . ':F' . ($row + 1))->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('E' . ($row + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1) . ':F' . ($row + 1))->getFont()->setSize(10);
                $spreadsheet->getActiveSheet()->mergeCells('A' . ($row + 1) . ':D' . ($row + 1))->setCellValue('A' . ($row + 1), 'Sub Total');
                $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 1), number_format($subTotal))->mergeCells('E' . ($row + 1) . ':F' . ($row + 1));

                $spreadsheet->getActiveSheet()->getStyle('B' . ($row + 3) . ':E' . ($row + 15))->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_BOTTOM);
                $spreadsheet->getActiveSheet()->getStyle('B' . ($row + 3) . ':E' . ($row + 15))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('B' . ($row + 3) . ':E' . ($row + 15))->getFont()->setSize(10)->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('B' . ($row + 12))->getFont()->setSize(10)->setBold(false);
                $spreadsheet->getActiveSheet()->mergeCells('B' . ($row + 3) . ':C' . ($row + 3))->setCellValue('B' . ($row + 3), 'Grand Total');
                $spreadsheet->getActiveSheet()->mergeCells('D' . ($row + 3) . ':E' . ($row + 3))->setCellValue('D' . ($row + 3), 'Tanda Tangan');
                $spreadsheet->getActiveSheet()->mergeCells('B' . ($row + 4) . ':C' . ($row + 10))->setCellValue('B' . ($row + 4), "Rp. " . number_format($grandTotal));
                $spreadsheet->getActiveSheet()->mergeCells('D' . ($row + 4) . ':E' . ($row + 10))->setCellValue('D' . ($row + 4), $dokter);
                $spreadsheet->getActiveSheet()->mergeCells('D' . ($row + 12) . ':E' . ($row + 12))->setCellValue('D' . ($row + 12), 'Semarang, ' . $tanggal_sekarang);
                $spreadsheet->getActiveSheet()->mergeCells('D' . ($row + 13) . ':E' . ($row + 19))->setCellValue('D' . ($row + 13), 'drg. H. Benni Benyamin, M. Biotech');
                $spreadsheet->getActiveSheet()->getStyle('B' . ($row + 3) . ':E' . ($row + 10))->applyFromArray($borderArray);

                $index++;
                $noPendaftaran = $data->pendaftaran_id;
                $dokter = $data->nama;
                $grandTotal = 0;
                $subTotal  = 0;
                $nomor = 1;
                $row = 11;
                $title = explode(" ", $dokter);

                $spreadsheet->createSheet();
                $spreadsheet->setActiveSheetIndex($index)->setTitle($title[0] . ' ' . $title[1] . " " . $title[2]);
                $this->headerExcell($spreadsheet, $index);
                $spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(false);
                $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(5);

                foreach (range('B', 'E') as $columnWidth) {
                    $spreadsheet->getActiveSheet()->getColumnDimension($columnWidth)->setWidth(18);
                }
                $spreadsheet->getActiveSheet()->mergeCells('A11:F11');
                $spreadsheet->getActiveSheet()->setCellValue('A' . $row, 'Laporan Jasa Medis');
                $spreadsheet->getActiveSheet()->getStyle('A' . $row . ':A' . ($row + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('A' . $row . ':A' . ($row + 1))->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 1), $data->nama)->mergeCells('A' . ($row + 1) . ':F' . ($row + 1));
                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 2), 'Periode ' . $tanggal_awal . ' s.d. ' . $tanggal_akhir)->mergeCells('A' . ($row + 2) . ':F' . ($row + 2));

                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1) . ':F' . ($row + 4))->getFont()->setSize(10);
                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 4), 'Nomor RM')->mergeCells('A' . ($row + 4) . ':B' . ($row + 4));
                $spreadsheet->getActiveSheet()->setCellValue('C' . ($row + 4), $data->nomor_rm);
                $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 4), 'Tanggal');
                $spreadsheet->getActiveSheet()->setCellValue('F' . ($row + 4), date('d-m-Y', strtotime($data->created_at)));

                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 5), 'Nama Pasien')->mergeCells('A' . ($row + 5) . ':B' . ($row + 5));
                $spreadsheet->getActiveSheet()->setCellValue('C' . ($row + 5), $data->nama_pasien);
                $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 5), 'Nomor Pendaftaran');
                $spreadsheet->getActiveSheet()->setCellValue('F' . ($row + 5), $data->pendaftaran_id);

                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 6) . ':E' . ($row + 6))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 6) . ':E' . ($row + 6))->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('A0A0A0');
                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 5) . ':E' . ($row + 6))->getFont()->setSize(10);

                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 6) . ':F' . ($row + 6))->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 6), 'No');
                $spreadsheet->getActiveSheet()->mergeCells('B' . ($row + 6) . ':D' . ($row + 6))->setCellValue('B' . ($row + 6), 'Nama Tindakan');
                $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 6), 'Jasa Medis')->mergeCells('E' . ($row + 6) . ':F' . ($row + 6));
                //data
                $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 7) . ':F' . ($row + 7))->getFont()->setSize(10);
                $spreadsheet->getActiveSheet()->getStyle('E' . ($row + 7))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 7), $nomor);
                $spreadsheet->getActiveSheet()->setCellValue('B' . ($row + 7), $data->nama_tindakan)->mergeCells('B' . ($row + 7) . ':D' . ($row + 7));
                $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 7), number_format($data->jasa_medis))->mergeCells('E' . ($row + 7) . ':F' . ($row + 7));

                $row = $row + 7;
                $subTotal  = $data->jasa_medis;
                $grandTotal = $grandTotal + $subTotal;
                $nomor++;
            } else {

                $grandTotal = $grandTotal + $data->jasa_medis;

                if ($data->pendaftaran_id <> $noPendaftaran) {
                    $nomor = 1;
                    $spreadsheet->getActiveSheet()->getStyle('A' . ($row - 1) . ':F' . ($row + 1))->applyFromArray($borderArray);
                    $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $spreadsheet->getActiveSheet()->getStyle('E' . ($row + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1) . ':F' . ($row + 1))->getFont()->setBold(true);
                    $spreadsheet->getActiveSheet()->mergeCells('A' . ($row + 1) . ':D' . ($row + 1))->setCellValue('A' . ($row + 1), 'Sub Total');
                    $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 1), number_format($subTotal))->mergeCells('E' . ($row + 1) . ':F' . ($row + 1));

                    $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1) . ':F' . ($row + 4))->getFont()->setSize(10);
                    $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 4), 'Nomor RM')->mergeCells('A' . ($row + 4) . ':B' . ($row + 4));
                    $spreadsheet->getActiveSheet()->setCellValue('C' . ($row + 4), $data->nomor_rm);
                    $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 4), 'Tanggal');
                    $spreadsheet->getActiveSheet()->setCellValue('F' . ($row + 4), date('d-m-Y', strtotime($data->created_at)));


                    $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 5), 'Nama Pasien')->mergeCells('A' . ($row + 5) . ':B' . ($row + 5));
                    $spreadsheet->getActiveSheet()->setCellValue('C' . ($row + 5), $data->nama_pasien);
                    $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 5), 'Nomor Pendaftaran');
                    $spreadsheet->getActiveSheet()->setCellValue('F' . ($row + 5), $data->pendaftaran_id);

                    $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 6) . ':E' . ($row + 6))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 6) . ':E' . ($row + 6))->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('A0A0A0');
                    $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 5) . ':F' . ($row + 6))->getFont()->setSize(10);
                    $spreadsheet->getActiveSheet()->getStyle('E' . ($row + 6))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

                    $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 6) . ':F' . ($row + 6))->getFont()->setBold(true);
                    $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 6), 'No');
                    $spreadsheet->getActiveSheet()->mergeCells('B' . ($row + 6) . ':D' . ($row + 6))->setCellValue('B' . ($row + 6), 'Nama Tindakan');
                    $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 6), 'Jasa Medis')->mergeCells('E' . ($row + 6) . ':F' . ($row + 6));

                    //data
                    $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 7) . ':F' . ($row + 7))->getFont()->setSize(10);
                    $spreadsheet->getActiveSheet()->getStyle('E' . ($row + 7))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 7), $nomor);
                    $spreadsheet->getActiveSheet()->setCellValue('B' . ($row + 7), $data->nama_tindakan)->mergeCells('B' . ($row + 7) . ':D' . ($row + 7));
                    $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 7), number_format($data->jasa_medis))->mergeCells('E' . ($row + 7) . ':F' . ($row + 7));
                    $noPendaftaran = $data->pendaftaran_id;
                    $subTotal = $data->jasa_medis;
                    $row = $row + 7;
                    $nomor++;
                } else {
                    $subTotal = $data->jasa_medis;
                    $spreadsheet->getActiveSheet()->getStyle('E' . ($row + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1) . ':F' . ($row + 1))->getFont()->setSize(10);

                    $spreadsheet->getActiveSheet()->setCellValue('A' . ($row + 1), $nomor);
                    $spreadsheet->getActiveSheet()->setCellValue('B' . ($row + 1), $data->nama_tindakan)->mergeCells('B' . ($row + 1) . ':D' . ($row + 1));
                    $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 1), number_format($data->jasa_medis))->mergeCells('E' . ($row + 1) . ':F' . ($row + 1));
                    $row = $row + 1;
                    $nomor++;
                }
            }
        }

        $spreadsheet->getActiveSheet()->getStyle('A' . ($row - 1) . ':F' . ($row + 1))->applyFromArray($borderArray);
        $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1) . ':F' . ($row + 1))->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('E' . ($row + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->getStyle('A' . ($row + 1) . ':F' . ($row + 1))->getFont()->setSize(10);
        $spreadsheet->getActiveSheet()->mergeCells('A' . ($row + 1) . ':D' . ($row + 1))->setCellValue('A' . ($row + 1), 'Sub Total');
        $spreadsheet->getActiveSheet()->setCellValue('E' . ($row + 1), number_format($subTotal))->mergeCells('E' . ($row + 1) . ':F' . ($row + 1));

        $spreadsheet->getActiveSheet()->getStyle('B' . ($row + 3) . ':E' . ($row + 15))->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_BOTTOM);
        $spreadsheet->getActiveSheet()->getStyle('B' . ($row + 3) . ':E' . ($row + 15))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->getStyle('B' . ($row + 3) . ':E' . ($row + 15))->getFont()->setSize(10)->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('B' . ($row + 12))->getFont()->setSize(10)->setBold(false);
        $spreadsheet->getActiveSheet()->mergeCells('B' . ($row + 3) . ':C' . ($row + 3))->setCellValue('B' . ($row + 3), 'Grand Total');
        $spreadsheet->getActiveSheet()->mergeCells('D' . ($row + 3) . ':E' . ($row + 3))->setCellValue('D' . ($row + 3), 'Tanda Tangan');
        $spreadsheet->getActiveSheet()->mergeCells('B' . ($row + 4) . ':C' . ($row + 10))->setCellValue('B' . ($row + 4), "Rp. " . number_format($grandTotal));
        $spreadsheet->getActiveSheet()->mergeCells('D' . ($row + 4) . ':E' . ($row + 10))->setCellValue('D' . ($row + 4), $dokter);
        $spreadsheet->getActiveSheet()->mergeCells('D' . ($row + 12) . ':E' . ($row + 12))->setCellValue('D' . ($row + 12), 'Semarang, ' . $tanggal_sekarang);
        $spreadsheet->getActiveSheet()->mergeCells('D' . ($row + 13) . ':E' . ($row + 19))->setCellValue('D' . ($row + 13), 'drg. H. Benni Benyamin, M. Biotech');
        $spreadsheet->getActiveSheet()->getStyle('B' . ($row + 3) . ':E' . ($row + 10))->applyFromArray($borderArray);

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
            "SELECT a.karyawan_id, b.name, c.*, d.nomor_rm, d.nama AS nama_pasien,
            CASE
                WHEN c.log_table='log_igd' THEN (SELECT li.log_pendaftaran_id FROM log_igd li WHERE li.id=c.log_id)
                WHEN c.log_table='log_spesialist' THEN (SELECT ls.log_pendaftaran_id FROM log_spesialis ls WHERE ls.id=c.log_id)
                WHEN c.log_table='log_rawat_inap' THEN (SELECT lri.log_pendaftaran_id FROM log_rawat_inap lri WHERE lri.id=c.log_id)
                ELSE 0
            END AS pendaftaran_id
            FROM log_tindakan_karyawan a
                    INNER JOIN users b ON a.karyawan_id=b.id 
                    INNER JOIN log_tindakan c ON a.log_tindakan_id=c.id 
                    INNER JOIN pasien d ON c.pasien_id=d.id
            WHERE a.sebagai LIKE 'Dokter%' AND LEFT(c.created_at,10)>='$tanggal_awal' AND
                LEFT(c.created_at,10)<='$tanggal_akhir'
            ORDER BY b.name,c.id,pendaftaran_id;"
        );

        $filename       = "laporan_keuangan_jasa_medis" . date('ymdHis') . ".pdf";
        $content        = view('pages.printTemplate.print_laporan_jasa_medis', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }
}
