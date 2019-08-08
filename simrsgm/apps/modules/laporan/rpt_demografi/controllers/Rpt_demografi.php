<?php

defined('BASEPATH') OR exit('No direct script access allowed');
/*
 * ***************************************************************
 *  Script : 
 *  Version : 
 *  Date :
 *  Author : Pudyasto Adi W.
 *  Email : mr.pudyasto@gmail.com
 *  Description : 
 * ***************************************************************
 */

/**
 * Description of Rpt_demografi
 *
 * @author adi
 */
class Rpt_demografi extends MY_Controller {

    protected $data = '';
    protected $val = '';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_demografi/submit'),
            'form' => site_url('rpt_demografi/form'),
            'reload' => site_url('rpt_demografi'),
        );
        $this->load->model('rpt_demografi_qry');
    }

    public function index() {
        $this->_init_add();
        $this->load->view('index', $this->data, false);
    }

    public function submit() {
        $arr = $this->input->post();
        $data = $this->rpt_demografi_qry->submit();
        if ($data) {
            if (isset($arr['submit']) && $arr['submit'] == "preview") {
                $this->data['rpt'] = $data;
                $this->data['post'] = $arr;
                $rpt = $this->load->view('rpt_demografi_html', $this->data, true);
                $res = array(
                    'state' => "1",
                    'title' => "Informasi",
                    'msg' => "Laporan ditampilkan!",
                    'data' => $rpt,
                    'csrf_return' => $this->security->get_csrf_hash(),
                );
            } else if (isset($arr['submit']) && $arr['submit'] == "pdf") {
                $this->data['rpt'] = $data;
                $this->data['post'] = $arr;
                
                ini_set("memory_limit", "256M");
                ini_set('max_execution_time', 360000);
                set_time_limit(360000);
                $this->load->library('M_pdf');

                $pdf = $this->m_pdf->load();
                $pdf->SetTitle("Laporan Demografi Pasien");
                $pdf->SetAuthor($this->apps->title);
                $pdf->SetCreator($this->apps->name);
                $pdf->SetSubject('Laporan Demografi Pasien');
                $pdf->SetKeywords('Laporan Demografi Pasien');

                $pdfFilePath = "demografi.pdf";

                $header = '<table width="100%" border="0">';
                $header .= '<tr>';
                $header .= '<td>';
                $header .= $this->apps->companyname;
                $header .= '</td>';
                $header .= '</tr>';
                $header .= '<tr>';
                $header .= '<td>';
                $header .= $this->apps->companyaddr;
                $header .= '</td>';
                $header .= '</tr>';
                $header .= '<tr>';
                $header .= '<td>';
                $header .= "<small>" . $this->apps->companyinfo . "</small>";
                $header .= '</td>';
                $header .= '</tr>';
                $header .= '</table>';
                $header .= '<hr>';
//                $pdf->SetHTMLHeader($header);

//                $pdf->SetHTMLFooter('
//            <table width="100%">
//                <tr>
//                    <td width="50%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . $this->session->userdata('name') . '</small></i></td>
//                    <td width="50%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
//                </tr>
//            </table>');

                $pdf->AddPage('P', '', '', '', '', 15, 5, 5, 5, 5, 0, '', '', '', '', '', '', '', '', '', 'LEGAL');
                $rpt = $this->load->view('rpt_demografi_html', $this->data, true);
                $pdf->WriteHTML($rpt);

                $pdf->Output('./files/' . $pdfFilePath, "F");
                $res = array(
                    'state' => "1",
                    'title' => "Informasi",
                    'msg' => "Laporan berhasil dicetak!",
                    'filename' => $pdfFilePath,
                    'csrf_return' => $this->security->get_csrf_hash(),
                );
            } else if (isset($arr['submit']) && $arr['submit'] == "excel") {
                $res = array(
                    'state' => "0",
                    'title' => "Informasi",
                    'msg' => "Laporan gagal dicetak!",
                    'csrf_return' => $this->security->get_csrf_hash(),
                );
            } else {
                $res = array(
                    'state' => "0",
                    'title' => "Informasi",
                    'msg' => "Perintah tidak valid!",
                    'csrf_return' => $this->security->get_csrf_hash(),
                );
            }
        } else {
            $res = array(
                'state' => "0",
                'title' => "Informasi",
                'msg' => "Data Tidak Ada!",
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        }
        echo json_encode($res);
    }

    private function _init_add() {
        $this->data['form'] = array(
            'periode_awal' => array(
                'placeholder' => 'Tanggal',
                'id' => 'periode_awal',
                'name' => 'periode_awal',
                'value' => date('01-Y'),
                'class' => 'form-control form-control-sm month',
                'required' => '',
            ),
            'periode_akhir' => array(
                'placeholder' => 'Tanggal',
                'id' => 'periode_akhir',
                'name' => 'periode_akhir',
                'value' => date('m-Y'),
                'class' => 'form-control form-control-sm month',
                'required' => '',
            ),
            'jenis' => array(
                'attr' => array(
                    'id' => 'jenis',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                    'required' => '',
                ),
                'data' => array(
                    '' => '-- Pilih Jenis Demografi --'
                    , 'agama' => 'Agama'
                    , 'pend' => 'Pendidikan'
                    , 'kerja' => 'Pekerjaan'
                    , 'nm_kel' => 'Kelurahan'
                    , 'nm_kec' => 'Kecamatan'
                    , 'nm_kab' => 'Kabupaten'
                    , 'nm_prov' => 'Provinsi'
                ),
                'value' => set_value('jenis'),
                'name' => 'jenis',
                'placeholder' => 'Jenis Demografi',
            ),
        );
    }

}
