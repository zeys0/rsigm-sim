<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogPendaftaran;
use App\LogRekamMedis;
use App\Kamar;
use Illuminate\Support\Facades\Auth;
use App\Repositories\KaryawanRepository;
use App\Repositories\MasterUnitRepository;
use Spipu\Html2Pdf\Html2Pdf;

class PdfController extends Controller
{
    protected $karyawanRepository;
    protected $masterUnitRepository;

    public function __construct()
    {
        parent::__construct();
        // Code Here
        $this->karyawanRepository = new KaryawanRepository();
        $this->masterUnitRepository = new MasterUnitRepository();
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
            $data['dataDetail'] = json_decode($data['data']->information);
            $data['data']->printedBy = Auth::user()->name;
            $data['data']->printDate = date('d/m/Y H:i:s', strtotime(now()));

        switch ($reportType) {
            case 'praBedah':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                $data['data']->maxillofacialImage = $this->generateImageBase64($data['dataDetail']->apb_maxillofacial_image ?? '');
                $data['data']->headNeckImage = $this->generateImageBase64($data['dataDetail']->apb_head_and_neck_image ?? '');

                $template = 'pdf.pdf_ibs_asesmen_pra_bedah';
                break;

            case 'laporanOperasi':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                $data['data']->maxillofacialImage = $this->generateImageBase64($data['dataDetail']->lp_maxillofacial_image ?? '');
                $data['data']->headNeckImage = $this->generateImageBase64($data['dataDetail']->lp_head_and_neck_image ?? '');
                // Dapatkan nama-nama tenaga kesehatan berdasarkan ID
                $data['dataDetail']->dokter_operator_name = $this->karyawanRepository->getNakesNameByID($data['dataDetail']->dokter_id ?? 0);
                $data['dataDetail']->asisten_operator_1_name = $this->karyawanRepository->getNakesNameByID($data['dataDetail']->lp_asisten_operator_1 ?? 0);
                $data['dataDetail']->asisten_operator_2_name = $this->karyawanRepository->getNakesNameByID($data['dataDetail']->lp_asisten_operator_2 ?? 0);
                $data['dataDetail']->dokter_anestesi_name = $this->karyawanRepository->getNakesNameByID($data['dataDetail']->lp_dokter_anestesi ?? 0);
                $data['dataDetail']->penata_anestesi_name = $this->karyawanRepository->getNakesNameByID($data['dataDetail']->lp_penata_anestesi ?? 0);
                $data['dataDetail']->perawat_scrub_name = $this->karyawanRepository->getNakesNameByID($data['dataDetail']->lp_perawat_scrub ?? 0);
                $data['dataDetail']->sirculer_name = $this->karyawanRepository->getNakesNameByID($data['dataDetail']->lp_sirculer ?? 0);

                $template = 'pdf.pdf_ibs_laporan_operasi';
                break;

            case 'assesmenPraAnestesi':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                $data['data']->maxillofacialImage = $this->generateImageBase64($data['dataDetail']->lp_maxillofacial_image ?? '');
                $data['data']->headNeckImage = $this->generateImageBase64($data['dataDetail']->lp_head_and_neck_image ?? '');

                $maxillofacialImage = $data['dataDetail']->lp_maxillofacial_image ?? '';
                if (!empty($maxillofacialImage)) {
                    $data['data']->maxillofacialImage = strpos($maxillofacialImage, 'data:image') === 0
                        ? $maxillofacialImage
                        : 'data:image/png;base64,' . $maxillofacialImage;
                }

                $headNeckImage = $data['dataDetail']->lp_head_and_neck_image ?? '';
                if (!empty($headNeckImage)) {
                    $data['data']->headNeckImage = strpos($headNeckImage, 'data:image') === 0
                        ? $headNeckImage
                        : 'data:image/png;base64,' . $headNeckImage;
                }

                $template = 'pdf.pdf_ibs_asesmen_pra_anestesi';
                break;

            case 'asesmenPraInduksi':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                $maxillofacialImage = $data['dataDetail']->lp_maxillofacial_image ?? '';
                if (!empty($maxillofacialImage)) {
                    $data['data']->maxillofacialImage = strpos($maxillofacialImage, 'data:image') === 0
                        ? $maxillofacialImage
                        : 'data:image/png;base64,' . $maxillofacialImage;
                }

                $headNeckImage = $data['dataDetail']->lp_head_and_neck_image ?? '';
                if (!empty($headNeckImage)) {
                    $data['data']->headNeckImage = strpos($headNeckImage, 'data:image') === 0
                        ? $headNeckImage
                        : 'data:image/png;base64,' . $headNeckImage;
                }

                $template = 'pdf.pdf_ibs_asesmen_pra_induksi';
                break;

            case 'laporanTindakanAnestesi':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                $maxillofacialImage = $data['dataDetail']->lp_maxillofacial_image ?? '';
                if (!empty($maxillofacialImage)) {
                    $data['data']->maxillofacialImage = strpos($maxillofacialImage, 'data:image') === 0
                        ? $maxillofacialImage
                        : 'data:image/png;base64,' . $maxillofacialImage;
                }

                $headNeckImage = $data['dataDetail']->lp_head_and_neck_image ?? '';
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

    public function rawatInap($reportType, $idPendaftaran, $namaFile)
    {
        $data['data'] = LogRekamMedis::where('log_pendaftaran_id', '=', $idPendaftaran)
                ->where('tipe', '=', 'Rawat Inap')
                ->first();
            $data['dataDetail'] = json_decode($data['data']->information);
            $data['data']->printedBy = Auth::user()->name;
            $data['data']->printDate = date('d/m/Y H:i:s', strtotime(now()));

        switch ($reportType) {
            case 'riwayatMasukKeluarRS':
                $template = 'pdf.pdf_rawat_inap_ringkasan_keluar_masuk';
                break;

            case 'ringkasanPasienPulang':
                // dd($data);
                $data['dataDetail']->nama_kamar = $this->getKamarNameByID($data['dataDetail']->kamar_id ?? 0);
                $data['dataDetail']->nama_dokter = $this->karyawanRepository->getNakesNameByID($data['dataDetail']->dokter_id ?? 0);
                $data['dataDetail']->jk_nama_dokter = $this->karyawanRepository->getNakesNameByID($data['dataDetail']->rw1_jk_dokter_id ?? 0);
                $data['dataDetail']->jk_nama_poli = $this->masterUnitRepository->getNameByID($data['dataDetail']->rw1_jk_poli_tujuan ?? 0);
                $template = 'pdf.pdf_rawat_inap_ringkasan_pasien_pulang';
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

    public function generateImageBase64(String $base64String)
    {
        $image = null;
        if (!empty($base64String)) {
            $image = strpos($base64String, 'data:image') === 0
                ? $base64String
                : 'data:image/png;base64,' . $base64String;
        }

        return $image;
    }

    public function getKamarNameByID(int $id): string
    {
        $data = Kamar::where('id', '=', $id)->first();
        return $data ? $data->nomor : '';
    }
}
