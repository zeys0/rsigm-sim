<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\LogRadiologi;
use App\MasterTeknikRadiologi;
use App\Repositories\LogRadiologiRepository;
use Spipu\Html2Pdf\Html2Pdf;



class MasterPrintLaporanController extends Controller
{

    public function lapRadiologiToExcel(Request $request, LogRadiologiRepository $logRadiologiRepository)
    {
        if ($request->nama_laporan == 'Radiologi') {
            $data = $logRadiologiRepository->getInRangeWithStatus($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi);
            $filename  = 'Laporan_Radiologi_' . date('YmdHis') . '.xlsx';
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan.xls'));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('G3', $request->nama_laporan);
        $sheet->setCellValue('G5', $request->tanggal_awal);
        $sheet->setCellValue('G7', $request->tanggal_akhir);

        $number = 1;
        foreach ($data as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, $content->pendaftaran->nomor_pendaftaran);
            $sheet->setCellValue('C' . $row, $content->pendaftaran->created_at);
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm);
            $sheet->setCellValue('E' . $row, $content->pasien->nama);
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            $sheet->setCellValue('G' . $row, $content->pasien->kelamin);
            $number++;
        }
        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportPdf(Request $request, LogRadiologiRepository $logRadiologiRepository)
    {
        if ($request->nama_laporan == 'Radiologi') {
            $data = $logRadiologiRepository->getInRangeWithStatus($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi);
            $filename  = 'Laporan_Radiologi_' . date('YmdHis') . '.xlsx';
        }
        $data = [];

        $content        = view('pages.printTemplate.template_laporan_pdf', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    /*
    public function cetak_data_contoh(Request $request)
    {
        $awal   = date('Y-m-d', strtotime($request->awal));
        $akhir   = date('Y-m-d', strtotime($request->akhir));
        $divisi  = Session::get('kode_divisi');
        $cabang  = ((($request->cabang == 'null') or ($request->cabang == '')) ? '' : $request->cabang);
        $karyawan  = ((($request->karyawan == 'null') or ($request->karyawan == '')) ? '' : $request->karyawan);

        $data   = Penjualan::with('karyawan:kode_karyawan,nama_karyawan')
            ->with('cabang:kode_cabang,nama_cabang')
            ->where('kode_divisi', '=', Session::get('kode_divisi'))
            ->where(DB::raw('LEFT(tanggal_jual,10)'), '>=', $awal)
            ->where(DB::raw('LEFT(tanggal_jual,10)'), '<=', $akhir)
            ->where('kode_cabang', 'like', '%' . $cabang . '%')
            ->where('kode_karyawan', 'like', '%' . $karyawan . '%')
            ->get();
        $filename  = 'Laporan_Penjualan_' . date('YmdHis') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/lap_penjualan.xlsx'));
        // $spreadsheet = new Spreadsheet();
        // $sheet = $spreadsheet->getActiveSheet();
        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A1', Session::get('nama_cabang'));
        $sheet->setCellValue('A2', Session::get('alamat_cabang'));
        $sheet->setCellValue('A3', Session::get('telepon_cabang'));
        $sheet->setCellValue('A6', 'Periode : ' . $request->awal . ' s/d ' . $request->akhir);
        $nomor     = 0;
        $total_dpp   = 0;
        $total_ppn   = 0;
        $total_grand  = 0;
        $total_debit  = 0;
        $total_tunai   = 0;
        foreach ($data as $data1) {
            $nomor++;
            $row  = 7 + $nomor;
            $sheet->setCellValue('A' . $row, $nomor);
            $sheet->setCellValue('B' . $row, $data1->kode_jual);
            $sheet->setCellValue('C' . $row, date('d-m-Y', strtotime($data1->tanggal_jual)));
            $sheet->setCellValue('D' . $row, $data1->cabang->nama_cabang);
            $sheet->setCellValue('E' . $row, $data1->karyawan->nama_karyawan);
            $sheet->setCellValue('F' . $row, $data1->debit_bank);
            $sheet->setCellValue('G' . $row, $data1->debit_nominal);
            $sheet->setCellValue('H' . $row, ($data1->bayar_jual > $data1->total_jual - $data1->debit_nominal ? $data1->total_jual - $data1->debit_nominal : $data1->bayar_jual));
            $sheet->setCellValue('I' . $row, $data1->total_jual);
            $sheet->setCellValue('J' . $row, $data1->dpp_jual);
            $sheet->setCellValue('K' . $row, $data1->ppn_jual);
            $total_dpp  = $total_dpp + $data1->dpp_jual;
            $total_ppn  = $total_ppn + $data1->ppn_jual;
            $total_grand = $total_grand + $data1->total_jual;
            $total_debit = $total_debit + $data1->debit_nominal;
            $total_tunai = $total_tunai + ($data1->bayar_jual > $data1->total_jual - $data1->debit_nominal ? $data1->total_jual - $data1->debit_nominal : $data1->bayar_jual);
        }
        $nomor++;
        $row  = 7 + $nomor;
        $sheet->mergeCells('A' . $row . ':F' . $row);
        $sheet->setCellValue('A' . $row, 'GrandTotal');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('G' . $row, $total_debit);
        $sheet->setCellValue('H' . $row, $total_tunai);
        $sheet->setCellValue('I' . $row, $total_grand);
        $sheet->setCellValue('J' . $row, $total_dpp);
        $sheet->setCellValue('K' . $row, $total_ppn);
        $sheet->getStyle('A' . $row . ':K' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':K' . $row)->getFont()->getColor()->setARGB('FFFFFF');
        $sheet->getStyle('A' . $row . ':K' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('000000');

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ],
        ];
        $sheet->getStyle('A7:K' . $row)->applyFromArray($styleArray);

        $data_detail = PenjualanDetail::whereHas('penjualan', function ($query) use ($awal, $akhir, $cabang, $karyawan) {
            $query->where('kode_divisi', '=', Session::get('kode_divisi'));
            $query->where(DB::raw('LEFT(tanggal_jual,10)'), '>=', $awal);
            $query->where(DB::raw('LEFT(tanggal_jual,10)'), '<=', $akhir);
            $query->where('kode_cabang', 'like', '%' . $cabang . '%');
            $query->where('kode_karyawan', 'like', '%' . $karyawan . '%');
        })->get();

        $sheet = $spreadsheet->setActiveSheetIndex(1);
        $sheet->setCellValue('A1', Session::get('nama_cabang'));
        $sheet->setCellValue('A2', Session::get('alamat_cabang'));
        $sheet->setCellValue('A3', Session::get('telepon_cabang'));
        $sheet->setCellValue('A6', 'Periode : ' . $request->awal . ' s/d ' . $request->akhir);
        $nomor      = 0;
        $total_detail_qty  = 0;
        $total_detail_diskon = 0;
        $total_detail_grand  = 0;
        $total_detail_dpp   = 0;
        $total_detail_ppn   = 0;
        foreach ($data_detail as $data_detail1) {
            $nomor++;
            $row  = 7 + $nomor;
            $sheet->setCellValue('A' . $row, $nomor);
            $sheet->setCellValue('B' . $row, $data_detail1->kode_jual);
            $sheet->setCellValue('C' . $row, date('d-m-Y', strtotime($data_detail1->penjualan->tanggal_jual)));
            $sheet->setCellValue('D' . $row, $data_detail1->penjualan->cabang->nama_cabang);
            $sheet->setCellValue('E' . $row, $data_detail1->penjualan->karyawan->nama_karyawan);
            $sheet->setCellValue('F' . $row, $data_detail1->kode_barang);
            $sheet->setCellValue('G' . $row, $data_detail1->barang->nama_barang);
            $sheet->setCellValue('H' . $row, $data_detail1->harga_detail);
            $sheet->setCellValue('I' . $row, $data_detail1->diskon_detail);
            $sheet->setCellValue('J' . $row, $data_detail1->qty_detail);
            $sheet->setCellValue('K' . $row, $data_detail1->total_diskon);
            $sheet->setCellValue('L' . $row, $data_detail1->total_detail);
            $sheet->setCellValue('M' . $row, ($data_detail1->dpp_detail * $data_detail1->qty_detail));
            $sheet->setCellValue('N' . $row, ($data_detail1->ppn_detail * $data_detail1->qty_detail));

            $total_detail_qty  = $total_detail_qty  + $data_detail1->qty_detail;
            $total_detail_diskon = $total_detail_diskon  + $data_detail1->total_diskon;
            $total_detail_grand  = $total_detail_grand  + $data_detail1->total_detail;
            $total_detail_dpp   = $total_detail_dpp  + ($data_detail1->dpp_detail * $data_detail1->qty_detail);
            $total_detail_ppn   = $total_detail_ppn  + ($data_detail1->ppn_detail * $data_detail1->qty_detail);
        }
        $nomor++;
        $row  = 7 + $nomor;
        $sheet->mergeCells('A' . $row . ':I' . $row);
        $sheet->setCellValue('A' . $row, 'GrandTotal');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('J' . $row, $total_detail_qty);
        $sheet->setCellValue('K' . $row, $total_detail_diskon);
        $sheet->setCellValue('L' . $row, $total_detail_grand);
        $sheet->setCellValue('M' . $row, $total_detail_dpp);
        $sheet->setCellValue('N' . $row, $total_detail_ppn);
        $sheet->getStyle('A' . $row . ':N' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':N' . $row)->getFont()->getColor()->setARGB('FFFFFF');
        $sheet->getStyle('A' . $row . ':N' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('000000');

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ],
        ];
        $sheet->getStyle('A7:N' . $row)->applyFromArray($styleArray);

        // Result per Barang
        $data_barang =  DB::select(
            "SELECT a.kode_barang, c.nama_barang, c.barcode_barang, c.bkp_barang, 
    d.nama_kategori, e.nama_satuan, SUM(a.qty_detail) AS qty, SUM(a.total_diskon) AS diskon,
    SUM(a.total_detail) AS total, SUM(a.qty_detail * a.dpp_detail) AS dpp, 
    SUM(a.qty_detail * a.ppn_detail) AS ppn 
   FROM tabel_jual_detail a INNER JOIN tabel_jual b ON a.kode_jual=b.kode_jual 
    INNER JOIN tabel_barang c ON a.kode_barang=c.kode_barang 
    INNER JOIN tabel_kategori d ON c.kode_kategori=d.kode_kategori 
    INNER JOIN tabel_satuan e ON c.kode_satuan=e.kode_satuan 
   WHERE LEFT(b.tanggal_jual,10)>='$awal' AND LEFT(b.tanggal_jual,10)<='$akhir' AND 
    b.kode_divisi='$divisi' AND b
.kode_cabang LIKE '%$cabang%' AND 
    b.kode_karyawan LIKE '%$karyawan%' 
   GROUP BY a.kode_barang, c.nama_barang, c.barcode_barang, c.bkp_barang, 
    d.nama_kategori, e.nama_satuan 
   ORDER BY a.kode_barang, c.nama_barang;"
        );

        $sheet = $spreadsheet->setActiveSheetIndex(2);
        $sheet->setCellValue('A1', Session::get('nama_cabang'));
        $sheet->setCellValue('A2', Session::get('alamat_cabang'));
        $sheet->setCellValue('A3', Session::get('telepon_cabang'));
        $sheet->setCellValue('A6', 'Periode : ' . $request->awal . ' s/d ' . $request->akhir);
        $nomor      = 0;
        $total_detail_qty  = 0;
        $total_detail_diskon = 0;
        $total_detail_grand  = 0;
        $total_detail_dpp   = 0;
        $total_detail_ppn   = 0;
        foreach ($data_barang as $data_barang1) {
            $nomor++;
            $row  = 7 + $nomor;
            $sheet->setCellValue('A' . $row, $nomor);
            $sheet->setCellValue('B' . $row, $data_barang1->kode_barang);
            $sheet->setCellValue('C' . $row, $data_barang1->nama_barang);
            $sheet->setCellValue('D' . $row, $data_barang1->nama_kategori);
            $sheet->setCellValue('E' . $row, $data_barang1->nama_satuan);
            $sheet->setCellValue('F' . $row, $data_barang1->qty);
            $sheet->setCellValue('G' . $row, $data_barang1->diskon);
            $sheet->setCellValue('H' . $row, $data_barang1->total);
            $sheet->setCellValue('I' . $row, $data_barang1->dpp);
            $sheet->setCellValue('J' . $row, $data_barang1->ppn);

            $total_detail_qty  = $total_detail_qty  + $data_barang1->qty;
            $total_detail_diskon = $total_detail_diskon  + $data_barang1->diskon;
            $total_detail_grand  = $total_detail_grand  + $data_barang1->total;
            $total_detail_dpp   = $total_detail_dpp  + $data_barang1->dpp;
            $total_detail_ppn   = $total_detail_ppn  + $data_barang1->ppn;
        }
        $nomor++;
        $row  = 7 + $nomor;
        $sheet->mergeCells('A' . $row . ':E' . $row);
        $sheet->setCellValue('A' . $row, 'GrandTotal');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('F' . $row, $total_detail_qty);
        $sheet->setCellValue('G' . $row, $total_detail_diskon);
        $sheet->setCellValue('H' . $row, $total_detail_grand);
        $sheet->setCellValue('I' . $row, $total_detail_dpp);
        $sheet->setCellValue('J' . $row, $total_detail_ppn);
        $sheet->getStyle('A' . $row . ':J' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':J' . $row)->getFont()->getColor()->setARGB('FFFFFF');
        $sheet->getStyle('A' . $row . ':J' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('000000');

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ],
        ];
        $sheet->getStyle('A7:J' . $row)->applyFromArray($styleArray);

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
     */
}
