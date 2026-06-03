<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogPendaftaran;
use App\LogRekamMedis;
use App\Models\LogType;
use App\Kamar;
use App\KamarType;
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
                ->where('tipe', '=', LogType::IBS)
                ->first();
            $data['dataDetail'] = json_decode($data['data']->information);
            $data['data']->printedBy = Auth::user()->name;
            $data['data']->printDate = date('d/m/Y H:i:s', strtotime(now()));

        switch ($reportType) {
            case 'praBedah':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                // Penamaan variable disesuaikan dengan yang ada di JSON
                $data['data']->odontogramImage = $this->generateImageBase64($data['dataDetail']->odontogram_apb_odontogram_base64 ?? '');
                $data['data']->mukosaImage = $this->generateImageBase64($data['dataDetail']->mukosa_apb_peta_mukosa_base64 ?? '');
                $data['data']->maxillofacialImage = $this->generateImageBase64($data['dataDetail']->apb_maxillofacial_image ?? '');
                $data['data']->headNeckImage = $this->generateImageBase64($data['dataDetail']->apb_head_and_neck_image ?? '');

                $template = 'pdf.pdf_ibs_asesmen_pra_bedah';
                break;

            case 'laporanOperasi':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                // Penamaan variable disesuaikan dengan yang ada di JSON
                $data['data']->odontogramImage = $this->generateImageBase64($data['dataDetail']->odontogram_lp_odontogram_base64 ?? '');
                $data['data']->mukosaImage = $this->generateImageBase64($data['dataDetail']->mukosa_lp_peta_mukosa_base64 ?? '');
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

            case 'monitorIntraAnestesi':
                // Siapkan data gambar base64 untuk ditampilkan di PDF
                // Penamaan variable disesuaikan dengan yang ada di JSON
                $data['data']->grafikImage = $this->generateImageBase64($data['dataDetail']->ibs5_form_intra_anestesi_base64 ?? '');

                $dataDokterAnestesi = $this->karyawanRepository->getNakesByID($data['dataDetail']->lp_dokter_anestesi ?? 0);
                if ($dataDokterAnestesi != null) {
                    $data['data']->dokter_anestesi_name = $dataDokterAnestesi->name;
                    $data['data']->dokter_anestesi_sip = $dataDokterAnestesi->sip_nomor;
                } else {
                    $data['data']->dokter_anestesi_name = '';
                    $data['data']->dokter_anestesi_sip= '';
                }

                $dataPenataAnestesi = $this->karyawanRepository->getNakesByID($data['dataDetail']->lp_penata_anestesi ?? 0);
                if ($dataPenataAnestesi != null) {
                    $data['data']->penata_anestesi_name = $dataPenataAnestesi->name;
                    $data['data']->penata_anestesi_sip = $dataPenataAnestesi->sip_nomor;
                } else {
                    $data['data']->penata_anestesi_name = '';
                    $data['data']->penata_anestesi_sip= '';
                }
                $template = 'pdf.pdf_ibs_monitoring_intra_anestesi';
                break;

            case 'assesmenPascaAnestesi':
                $template = 'pdf.pdf_ibs_asesmen_pasca_anestesi';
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

                $data['dataDetail']->dokter_anestesi = $this->karyawanRepository->getNakesByID($data['dataDetail']->lp_dokter_anestesi ?? 0);
                $data['dataDetail']->penata_anestesi = $this->karyawanRepository->getNakesByID($data['dataDetail']->lp_penata_anestesi ?? 0);

                $template = 'pdf.pdf_ibs_laporan_tindakan_anestesi';
                break;

            case 'surgicalSafetyChecklist':
                $data['dataDetail']->dokter_anestesi = $this->karyawanRepository->getNakesByID($data['dataDetail']->lp_dokter_anestesi ?? 0);
                $data['dataDetail']->sirculer = $this->karyawanRepository->getNakesByID($data['dataDetail']->lp_sirculer ?? 0);

                $template = 'pdf.pdf_ibs_surgical_safety_checklist';
                break;

            default:
                # code...
                break;
        }

        $content = view($template, $data)->render();
        $html2pdf = new Html2Pdf('P', 'F4', 'en',  false, 'UTF-8', array(10, 10, 10, 5));
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($namaFile . '.pdf');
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
                $data['dataDetail']->nama_kamar = $this->getKamarNameByID($data['dataDetail']->rw2_ruang_dirawat ?? 0);
                $data['dataDetail']->nama_kelas = $this->getKelasNameByID($data['dataDetail']->rw2_kelas ?? 0);

                $dataDokterPenerima = $this->karyawanRepository->getNakesByID($data['dataDetail']->rw2_dokter_penerima_id ?? 0);
                if ($dataDokterPenerima != null) {
                    $data['dataDetail']->rw2_dokter_penerima_name = $dataDokterPenerima->name;
                    $data['dataDetail']->rw2_dokter_penerima_sip = $dataDokterPenerima->sip_nomor;
                } else {
                    $data['dataDetail']->rw2_dokter_penerima_name = '';
                    $data['dataDetail']->rw2_dokter_penerima_sip= '';
                }
                $dataPetugasIgd = $this->karyawanRepository->getNakesByID($data['dataDetail']->rw2_petugas_igd_id ?? 0);
                if ($dataPetugasIgd != null) {
                    $data['dataDetail']->rw2_petugas_igd_name = $dataPetugasIgd->name;
                    $data['dataDetail']->rw2_petugas_igd_sip = $dataPetugasIgd->sip_nomor;
                } else {
                    $data['dataDetail']->rw2_petugas_igd_name = '';
                    $data['dataDetail']->rw2_petugas_igd_sip= '';
                }
                $dataPerawat = $this->karyawanRepository->getNakesByID($data['dataDetail']->rw2_perawat_id ?? 0);
                if ($dataPerawat != null) {
                    $data['dataDetail']->rw2_perawat_name = $dataPerawat->name;
                    $data['dataDetail']->rw2_perawat_sip = $dataPerawat->sip_nomor;
                } else {
                    $data['dataDetail']->rw2_perawat_name = '';
                    $data['dataDetail']->rw2_perawat_sip= '';
                }
                $dataDokterPerawat = $this->karyawanRepository->getNakesByID($data['dataDetail']->rw2_dokter_perawat ?? 0);
                if ($dataDokterPerawat != null) {
                    $data['dataDetail']->rw2_dokter_perawat_name = $dataDokterPerawat->name;
                    $data['dataDetail']->rw2_dokter_perawat_sip = $dataDokterPerawat->sip_nomor;
                } else {
                    $data['dataDetail']->rw2_dokter_perawat_name = '';
                    $data['dataDetail']->rw2_dokter_perawat_sip= '';
                }

                $template = 'pdf.pdf_rawat_inap_ringkasan_keluar_masuk';
                break;

            case 'ringkasanPasienPulang':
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

            $result .= 'Sistole : ' . ($getInformation->td ?? '-'). ' mmHg, ';
            $result .= 'Diastole : ' . ($getInformation->diastole ?? '-'). ' mmHg, ';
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

    public function getKelasNameByID(int $id): string
    {
        $data = KamarType::where('id', '=', $id)->first();
        return $data ? $data->keterangan : '';
    }
}
