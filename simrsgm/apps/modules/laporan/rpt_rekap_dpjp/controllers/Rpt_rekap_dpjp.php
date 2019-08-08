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
 * Description of Rpt_rekap_dpjp
 *
 * @author adi
 */
class Rpt_rekap_dpjp extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_rekap_dpjp/submit'),
            'edit' => site_url('rpt_rekap_dpjp/edit'),
            'reload' => site_url('rpt_rekap_dpjp'),
        );
        $this->load->model('rpt_rekap_dpjp_qry');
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

        $columns = array('tgl_trn', 'peg_nm', 'psn_kd', 'psn_nm', 'trp_nm','jasmed','diskon','jasmed_bersih');
        $table = "(SELECT tgl_trn, peg_nm, psn_kd, psn_nm, trp_nm, hrg_jual_asal, jasmed_asal, 
                        xsub_ttl_asal, hrg_jual, jasmed, xsub_ttl, diskon, sub_ttl, sub_ttl_bersih,
                        (jasmed - diskon) AS jasmed_bersih
                   FROM rs.vw_rkp_dpjp
                      WHERE to_char(vw_rkp_dpjp.tgl_trn, 'YYYY-MM-DD') 
                        BETWEEN '".$this->apps->dateconvert($periode_awal)."'
                        AND '".$this->apps->dateconvert($periode_akhir)."') AS a ";
        $index = "tgl_trn";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

}
