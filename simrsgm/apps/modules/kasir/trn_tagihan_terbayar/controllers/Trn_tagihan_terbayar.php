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
 * Description of Trn_tagihan_terbayar
 *
 * @author adi
 */
class Trn_tagihan_terbayar extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('trn_tagihan_terbayar/submit'),
            'detail_tagihan' => site_url('trn_tagihan_terbayar/detail_tagihan'),
            'edit' => site_url('trn_tagihan_terbayar/edit'),
            'reload' => site_url('trn_tagihan_terbayar'),
        );
        $this->load->model('trn_tagihan_terbayar_qry');
    }

    public function index() {
        $this->data['form'] = array(
            'tgl_trn_awal' => array(
                'placeholder' => 'Tanggal Pendaftaran Awal',
                'id' => 'tgl_trn_awal',
                'name' => 'tgl_trn_awal',
                'value' => date('01-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'autocomplete' => 'off',
            ),
            'tgl_trn_akhir' => array(
                'placeholder' => 'Tanggal Pendaftaran Akhir',
                'id' => 'tgl_trn_akhir',
                'name' => 'tgl_trn_akhir',
                'value' => date('d-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'autocomplete' => 'off',
            ),
        );
        $this->load->view('index', $this->data, false);
    }

    public function json_dgview() {
        $tgl_trn_awal = $this->input->post('tgl_trn_awal');
        $tgl_trn_akhir = $this->input->post('tgl_trn_akhir');
        if (!$tgl_trn_awal && !$tgl_trn_akhir) {
            $tgl_trn_awal = date('Y-m-d');
            $tgl_trn_akhir = date('Y-m-d');
        }

        $columns = array('id', 'kd_tran', 'kd_psn', 'nm_psn', 'tgl_trn', 'nm_poli', 'nm_peg', 'ket_stat', 'ket_batal', 'stat', 'jns');
        $table = "( SELECT * FROM rs.vw_kasir_terbayar WHERE 
                    (to_char(vw_kasir_terbayar.tgl_trn,'YYYY-MM-DD') 
                    BETWEEN '{$this->apps->dateconvert($tgl_trn_awal)}'
                        AND '{$this->apps->dateconvert($tgl_trn_akhir)}')  
                  ) AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function detail_tagihan() {
        $id = $this->input->get("id");
        $jns = $this->input->get("jns");
        $this->data['id'] = $id;
        $this->data['jns'] = $jns;
        $this->data['header'] = $this->trn_tagihan_terbayar_qry->select_data($id, $jns);
        $this->data['detail'] = $this->trn_tagihan_terbayar_qry->detail_data($id, $jns);
        $this->data['footer'] = $this->trn_tagihan_terbayar_qry->footer_data($id, $jns);
        $this->load->view('detail_tagihan', $this->data, false);
    }

    public function cetak_tagihan($id, $jns) {
        $this->data['header'] = $this->trn_tagihan_terbayar_qry->select_data($id, $jns);
        $this->data['detail'] = $this->trn_tagihan_terbayar_qry->detail_data($id, $jns);
        $this->data['footer'] = $this->trn_tagihan_terbayar_qry->footer_data($id, $jns);
        $psn = "";
        if (isset($this->data['psn'][0])) {
            $psn = $this->data['psn'][0];
        }
        ini_set("memory_limit", "256M");
        ini_set('max_execution_time', 360000);
        set_time_limit(360000);
        $this->load->library('M_pdf');

        $pdf = $this->m_pdf->load();
        $pdf->SetTitle("Formulir Tagihan Pasien");
        $pdf->SetAuthor($this->apps->title);
        $pdf->SetCreator($this->apps->name);
        $pdf->SetSubject("Formulir Tagihan Pasien");
        $pdf->SetKeywords("Formulir Tagihan Pasien, RSIGM Sultan Agung, " . $this->apps->title);

        $pdfFilePath = "formulir_tagihan_pasien.pdf";

        $lembar = array("UNTUK PASIEN", "UNTUK ADMIN",);
        
        $pdf->SetHTMLFooter('
            <table width="100%">
                <tr>
                    <td width="60%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . $this->session->userdata('name') . '</small></i></td>
                    <td width="" style="text-align: right;"><i><small>Lembar {PAGENO} / Dari {nbpg}</small></i></td>
                </tr>
            </table>');
        
        foreach ($lembar as $value) {
            $header = '<table width="100%" border="0" style="border-collapse: collapse">';
            $header .= '<tr>';
            $header .= '<td style="width:90px;">';
            $header .= '<img src="'.base_url('assets/img/logo-lengkap.png').'" style="height: 80px;"/>';
            $header .= '</td>';
            $header .= '<td style="text-align: left;word-wrap: break-word;vertical-align: top;">';
            $header .= '<span style="font-size: 20px;font-weight: bold;">' . $this->apps->companyname . '</span><br>';
            $header .= '<span style="font-size: 14px;">' . $this->apps->companyaddr . '</span><br>';
            $header .= '<span style="font-size: 12px;">' . $this->apps->companyinfo . '</span>';
            $header .= '</td>';
            $header .= '<td style="text-align: right;vertical-align: top;">';
            $header .= '<span style="font-size: 16px;font-weight: bold;"><u>' . $value . '</u></span><br><br>';
            $header .= '<span style="font-size: 16px;font-weight: bold;"><u>' . $this->data['header']->nm_bank . '</u></span><br>';
            $header .= '</td>';
            $header .= '</tr>';
            $header .= '</table>';
            $header .= '<hr>';
            $pdf->SetHTMLHeader($header);

            $this->data['lembar'] = $value;
            //595.28,841.89
            $pdf->AddPage('P', '', '', '', '', 5, 5, 35, 5, 5, 0, '', '', '', '', '', '', '', '', '', 'A4'); //[250,150]
            $rpt = $this->load->view('detail_tagihan_pasien', $this->data, true);
            $pdf->WriteHTML($rpt);            
            
//            $this->data['lembar'] = $value;
//            $pdf->AddPage('P', '', '', '', '', 5, 5, 35, 5, 5, 0, '', '', '', '', '', '', '', '', '', [250,150]);
//            $rpt = $this->load->view('detail_tagihan_tindak', $this->data, true);
//            $pdf->WriteHTML($rpt);
//            
//            $cetak_obat = false;
//            foreach ($this->data['detail'] as $value) {
//                if ($value['item_jns'] === "OBT") {
//                    $cetak_obat = true;
//                }
//            }
//            if($cetak_obat == true){
//
//                $pdf->AddPage('P', '', '', '', '', 5, 5, 35, 5, 5, 0, '', '', '', '', '', '', '', '', '', [250,150]);
//                $rpt = $this->load->view('detail_tagihan_obat', $this->data, true);
//                $pdf->WriteHTML($rpt);    
//            }
        }

        $pdf->Output('./files/' . $pdfFilePath, "I");
    }

}
