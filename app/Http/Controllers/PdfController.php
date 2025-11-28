<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogPendaftaran;
use App\LogRekamMedis;
use App\User;
use Illuminate\Support\Facades\Auth;

use Carbon\Carbon;
use Spipu\Html2Pdf\Html2Pdf;
use ZipStream\Bigint;

class PdfController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        // Code Here
    }

    public function index(Request $request)
    {
        // Code Here
    }

    public function cpptKlinikIntegrasi($idPendaftaran, $namaFile)
    {
        $template = 'pdf.pdf_cppt_klinik_integrasi';
        $data['data'] = LogPendaftaran::where('id', '=', $idPendaftaran)->first();
        $data['dataDetail'] = json_decode($data['data']->information);
        $data['data']->printedBy = Auth::user()->name;
        $data['data']->printDate = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->informationKlinikIntegrasi = json_decode($data['data']->log_klinik_integrasi->information);
        $data['data']->inisialPasien = $this->getInitialPasien($data['data']->pasien->nama);
        $content = view($template, $data)->render();
        $html2pdf = new Html2Pdf('P', 'F4', 'en',  false, 'UTF-8', array(10, 10, 10, 5));
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    public function cpptDsc($idPendaftaran, $namaFile)
    {
        $template = 'pdf.pdf_cppt_dsc';
        $data['data'] = LogPendaftaran::where('id', '=', $idPendaftaran)->first();
        $data['dataDetail'] = json_decode($data['data']->information);
        $data['data']->printedBy = Auth::user()->name;
        $data['data']->printDate = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->informationDsc = json_decode($data['data']->log_spesialis[0]->information);
        $data['data']->pemeriksaanFisik = $this->getPemeriksaanFisik($data['data']);

        $content = view($template, $data)->render();
        $html2pdf = new Html2Pdf('P', 'F4', 'en',  false, 'UTF-8', array(10, 10, 10, 5));
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    public function ibs($reportType, $idPendaftaran, $namaFile)
    {
        $data['data'] = LogRekamMedis::where('log_pendaftaran_id', '=', $idPendaftaran)
                ->where('tipe', '=', 'IBS')
                ->first();
            $data['dataDetail'] = json_decode($data['data']->information, true);
            $data['data']->printedBy = Auth::user()->name;
            $data['data']->printDate = date('d/m/Y H:i:s', strtotime(now()));

        switch ($reportType) {
            case 'praBedah':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                $maxillofacialImage = $data['dataDetail']->apb_maxillofacial_image ?? null;
                if (!empty($maxillofacialImage)) {
                    $data['data']->maxillofacialImage = strpos($maxillofacialImage, 'data:image') === 0
                        ? $maxillofacialImage
                        : 'data:image/png;base64,' . $maxillofacialImage;
                }

                $headNeckImage = $data['dataDetail']->apb_head_and_neck_image ?? null;
                if (!empty($headNeckImage)) {
                    $data['data']->headNeckImage = strpos($headNeckImage, 'data:image') === 0
                        ? $headNeckImage
                        : 'data:image/png;base64,' . $headNeckImage;
                }

                $template = 'pdf.pdf_ibs_asesmen_pra_bedah';
                break;

            case 'laporanOperasi':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                $maxillofacialImage = $data['dataDetail']->lp_maxillofacial_image ?? null;
                if (!empty($maxillofacialImage)) {
                    $data['data']->maxillofacialImage = strpos($maxillofacialImage, 'data:image') === 0
                        ? $maxillofacialImage
                        : 'data:image/png;base64,' . $maxillofacialImage;
                }

                $headNeckImage = $data['dataDetail']->lp_head_and_neck_image ?? null;
                if (!empty($headNeckImage)) {
                    $data['data']->headNeckImage = strpos($headNeckImage, 'data:image') === 0
                        ? $headNeckImage
                        : 'data:image/png;base64,' . $headNeckImage;
                }

                // Find dokter operator name from dokter_id
                if (isset($data['dataDetail']['dokter_id'])) {
                    $dokter1 = User::where('id', $data['dataDetail']['dokter_id'])->first();
                    $data['dataDetail']['dokter_operator_name'] = $dokter1 ? $dokter1->name : '';
                } else {
                    $data['dataDetail']['dokter_operator_name'] = '';
                }

                if (isset($data['dataDetail']['lp_asisten_operator_1'])) {
                    $dokter2 = User::where('id', $data['dataDetail']['lp_asisten_operator_1'])->first();
                    $data['dataDetail']['asisten_operator_1_name'] = $dokter2 ? $dokter2->name : '';
                } else {
                    $data['dataDetail']['asisten_operator_1_name'] = '';
                }

                if (isset($data['dataDetail']['lp_asisten_operator_2'])) {
                    $dokter3 = User::where('id', $data['dataDetail']['lp_asisten_operator_2'])->first();
                    $data['dataDetail']['asisten_operator_2_name'] = $dokter3 ? $dokter3->name : '';
                } else {
                    $data['dataDetail']['asisten_operator_2_name'] = '';
                }

                if (isset($data['dataDetail']['lp_dokter_anestesi'])) {
                    $dokter4 = User::where('id', $data['dataDetail']['lp_dokter_anestesi'])->first();
                    $data['dataDetail']['dokter_anestesi_name'] = $dokter4 ? $dokter4->name : '';
                } else {
                    $data['dataDetail']['dokter_anestesi_name'] = '';
                }

                if (isset($data['dataDetail']['lp_penata_anestesi'])) {
                    $dokter5 = User::where('id', $data['dataDetail']['lp_penata_anestesi'])->first();
                    $data['dataDetail']['penata_anestesi_name'] = $dokter5 ? $dokter5->name : '';
                } else {
                    $data['dataDetail']['penata_anestesi_name'] = '';
                }

                if (isset($data['dataDetail']['lp_perawat_scrub'])) {
                    $dokter6 = User::where('id', $data['dataDetail']['lp_perawat_scrub'])->first();
                    $data['dataDetail']['perawat_scrub_name'] = $dokter6 ? $dokter6->name : '';
                } else {
                    $data['dataDetail']['perawat_scrub_name'] = '';
                }

                if (isset($data['dataDetail']['lp_sirculer'])) {
                    $dokter7 = User::where('id', $data['dataDetail']['lp_sirculer'])->first();
                    $data['dataDetail']['sirculer_name'] = $dokter7 ? $dokter7->name : '';
                } else {
                    $data['dataDetail']['sirculer_name'] = '';
                }

                $template = 'pdf.pdf_ibs_laporan_operasi';
                break;

            case 'assesmenPraAnestesi':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                $maxillofacialImage = $data['dataDetail']->lp_maxillofacial_image ?? null;
                if (!empty($maxillofacialImage)) {
                    $data['data']->maxillofacialImage = strpos($maxillofacialImage, 'data:image') === 0
                        ? $maxillofacialImage
                        : 'data:image/png;base64,' . $maxillofacialImage;
                }

                $headNeckImage = $data['dataDetail']->lp_head_and_neck_image ?? null;
                if (!empty($headNeckImage)) {
                    $data['data']->headNeckImage = strpos($headNeckImage, 'data:image') === 0
                        ? $headNeckImage
                        : 'data:image/png;base64,' . $headNeckImage;
                }

                $template = 'pdf.pdf_ibs_asesmen_pra_anestesi';
                break;

            case 'asesmenPraInduksi':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                $maxillofacialImage = $data['dataDetail']->lp_maxillofacial_image ?? null;
                if (!empty($maxillofacialImage)) {
                    $data['data']->maxillofacialImage = strpos($maxillofacialImage, 'data:image') === 0
                        ? $maxillofacialImage
                        : 'data:image/png;base64,' . $maxillofacialImage;
                }

                $headNeckImage = $data['dataDetail']->lp_head_and_neck_image ?? null;
                if (!empty($headNeckImage)) {
                    $data['data']->headNeckImage = strpos($headNeckImage, 'data:image') === 0
                        ? $headNeckImage
                        : 'data:image/png;base64,' . $headNeckImage;
                }

                $template = 'pdf.pdf_ibs_asesmen_pra_induksi';
                break;

            case 'laporanTindakanAnestesi':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                $maxillofacialImage = $data['dataDetail']->lp_maxillofacial_image ?? null;
                if (!empty($maxillofacialImage)) {
                    $data['data']->maxillofacialImage = strpos($maxillofacialImage, 'data:image') === 0
                        ? $maxillofacialImage
                        : 'data:image/png;base64,' . $maxillofacialImage;
                }

                $headNeckImage = $data['dataDetail']->lp_head_and_neck_image ?? null;
                if (!empty($headNeckImage)) {
                    $data['data']->headNeckImage = strpos($headNeckImage, 'data:image') === 0
                        ? $headNeckImage
                        : 'data:image/png;base64,' . $headNeckImage;
                }

                $template = 'pdf.pdf_ibs_asesmen_pasca_anestesi';
                break;

            default:
                # code...
                break;
        }

        $content = view($template, $data)->render();
        $html2pdf = new Html2Pdf('P', 'F4', 'en',  false, 'UTF-8', array(10, 10, 10, 5));
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    public function pengantarRawatInap($idPendaftaran, $namaFile)
    {
        $template = 'pdf.pdf_surat_pengantar_rawat_inap';
        $data['data'] = LogPendaftaran::where('id', '=', $idPendaftaran)->first();
        $data['dataDetail'] = json_decode($data['data']->information);
        $data['data']->printedBy = Auth::user()->name;
        $data['data']->printDate = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->informationDsc = json_decode($data['data']->log_spesialis[0]->information, true);
        $data['data']->pemeriksaanFisik = $this->getPemeriksaanFisik($data['data']);
        $content = view($template, $data)->render();
        $html2pdf = new Html2Pdf('P', 'F4', 'en',  false, 'UTF-8', array(10, 10, 10, 5));
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    function getInitialPasien($pasien) {
        $initials = explode(' ', $pasien);
        $initials = array_map(function($word) {
            return strtoupper($word[0]);
        }, $initials);
        $initials = implode('', $initials);
        return $initials;
    }

    function getPemeriksaanFisik($data) {
        $getData = $data->logRekamMedis()->where('tipe', '=', 'Pemeriksaan Fisik')->first();
        if ($getData == null) {
            $getData = $data->logRekamMedis()->where('tipe', '=', 'Assessment Ulang')->first();
        }
        $result = '';
        if($getData != null) {
            $getInformation = json_decode($getData->information);

            $result .= 'Sistole : ' . ($getInformation->td ?? '-'). ' mmHG, ';
            $result .= 'Diastole : ' . ($getInformation->diastole ?? '-'). ' mmHG, ';
            $result .= 'Denyut Jantung : ' . ($getInformation->nadi ?? '-') . '/mnt, ';
            $result .= 'Pernapasan : ' . ($getInformation->pernapasan ?? '-') . '/mnt, ';
            $result .= 'Suhu : ' . ($getInformation->suhu ?? '-') . ' C, ';
            $result .= 'BB : ' . ($getInformation->bb ?? '-') . ' kg, ';
            $result .= 'TB : ' . ($getInformation->tb ?? '-') . ' cm, ';
            $result .= 'Kesadaran : ' . ($getInformation->kesadaran ?? '-') . ' GCS';
        }
        return $result;
    }
}
