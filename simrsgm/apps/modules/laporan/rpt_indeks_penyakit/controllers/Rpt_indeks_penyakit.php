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
 * Description of Rpt_indeks_penyakit
 *
 * @author adi
 */
class Rpt_indeks_penyakit extends MY_Controller {

    protected $data = '';
    protected $val = '';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'reload' => site_url('rpt_indeks_penyakit'),
        );
        $this->load->model('rpt_indeks_penyakit_qry');
    }

    public function index() {
        $this->data['form'] = array(
            'periode_awal' => array(
                'placeholder' => 'Periode Awal',
                'id' => 'periode_awal',
                'name' => 'periode_awal',
                'value' => date('01-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'autocomplete' => 'off',
            ),
            'periode_akhir' => array(
                'placeholder' => 'Periode Akhir',
                'id' => 'periode_akhir',
                'name' => 'periode_akhir',
                'value' => date('d-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'autocomplete' => 'off',
            ),
        );
        $this->load->view('index', $this->data, false);
    }
    
    public function json_dgview() {
        
        // Khusus Acara BKGN
        $periode_awal = $this->input->post('periode_awal');
        $periode_akhir = $this->input->post('periode_akhir');
        if (!$periode_awal && !$periode_akhir) {
            $periode_awal = date('01-m-Y');
            $periode_akhir = date('d-m-Y');
        }

        $columns = array('tgl_trn', 'kd_psn', 'nm_psn', 'tgl_lhr_psn', 'klmn_psn'
                , 'bl', 'almt_psn', 'nm_diag', 'nm_trp', 'nm_poli', 'nm_peg'
                , 'nm_poli_center', 'nm_poli_dept');
        $table = "(SELECT tgl_trn, kd_psn, nm_psn, tgl_lhr_psn, klmn_psn, bl, almt_psn, nm_diag, nm_trp ,nm_poli,nm_poli_center,nm_poli_dept ,nm_peg
                    FROM rs.vw_reg_psn
                    WHERE to_char(vw_reg_psn.tgl_trn, 'YYYY-MM-DD') 
                        BETWEEN '".$this->apps->dateconvert($periode_awal)."'
                        AND '".$this->apps->dateconvert($periode_akhir)."') AS a ";
//        echo $table;
        $index = "kd_psn";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

}
