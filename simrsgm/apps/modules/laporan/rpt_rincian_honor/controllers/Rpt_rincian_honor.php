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
 * Description of Rpt_rincian_honor
 *
 * @author adi
 */
class Rpt_rincian_honor extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_rincian_honor/submit'),
            'edit' => site_url('rpt_rincian_honor/edit'),
            'reload' => site_url('rpt_rincian_honor'),
        );
        $this->load->model('rpt_rincian_honor_qry');
    }

    public function index() {
        $this->_init_add();
        $this->load->view('index', $this->data, false);
    }

    public function submit() {
        $arr = $this->input->post();
        $data = $this->rpt_rincian_honor_qry->submit();
        if ($data) {
            if (isset($arr['submit']) && $arr['submit'] == "pdf") {
                $this->data['rpt'] = $data;
                $this->data['post'] = $arr;
                
                ini_set("memory_limit", "256M");
                ini_set('max_execution_time', 360000);
                set_time_limit(360000);
                $this->load->library('M_pdf');
                $pdf = $this->m_pdf->load();
                foreach ($data['header'] as $value) {
                    $this->data['head'] = $value;
                    $pdf->SetTitle("Laporan Rekap Rincian Honor ".$value['nm_peg']);
                    $pdf->SetAuthor($this->apps->title);
                    $pdf->SetCreator($this->apps->name);
                    $pdf->SetSubject("Laporan Rekap Rincian Honor ".$value['nm_peg']);
                    $pdf->SetKeywords("Laporan Rekap Rincian Honor ".$value['nm_peg']);

                    $pdfFilePath = "rpt_rincian_honor.pdf";

                    $pdf->AddPage('P', '', '', '', '', 5, 5, 5, 5, 5, 0, '', '', '', '', '', '', '', '', '', 'LEGAL');
                    $rpt = $this->load->view('rpt_rincian_honor', $this->data, true);
                    $pdf->WriteHTML($rpt);
                }
                

                $pdf->Output('./files/' . $pdfFilePath, "F");
                $res = array(
                    'state' => "1",
                    'title' => "Informasi",
                    'msg' => "Laporan berhasil dicetak!",
                    'filename' => $pdfFilePath,
                    'csrf_return' => $this->security->get_csrf_hash(),
                );
            } else if (isset($arr['submit']) && $arr['submit'] == "excel") {
                $this->data['rpt'] = $data;
                $this->data['post'] = $arr;
                $rpt = $this->load->view('rpt_rincian_honor_excel', $this->data, true);              
                    $res = array(
                        'state' => "1",
                        'title' => "Informasi",
                        'msg' => "Laporan berhasil dicetak!",
                        'filename' => "rincian_honor.xls",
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
                'value' => date('01-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'required' => '',
            ),
            'periode_akhir' => array(
                'placeholder' => 'Tanggal',
                'id' => 'periode_akhir',
                'name' => 'periode_akhir',
                'value' => date('d-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'required' => '',
            ),
        );
    }

}
