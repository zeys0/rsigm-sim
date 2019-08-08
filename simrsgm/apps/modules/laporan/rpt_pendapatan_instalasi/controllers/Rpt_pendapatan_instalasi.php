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
 * Description of Rpt_pendapatan_instalasi
 *
 * @author adi
 */
class Rpt_pendapatan_instalasi extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_pendapatan_instalasi/submit'),
            'edit' => site_url('rpt_pendapatan_instalasi/edit'),
            'reload' => site_url('rpt_pendapatan_instalasi'),
        );
        $this->load->model('rpt_pendapatan_instalasi_qry');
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

        $columns = array('tgl_trn', 'ref_kd', 'poli_nm', 'kd', 'nm', 'hrg_jual', 'jasmed', 'dis_jasmed', 'dis_rs', 'ttl');
        $table = "(SELECT id, jns, tgl_trn, ref_kd, poli_nm, kd, nm, hrg_jual, jasmed, 
                            tdp_sub_ttl, dis_jasmed, dis_rs, ttl
                       FROM rs.vw_rkp_poli_sp
                    WHERE to_char(tgl_trn, 'YYYY-MM-DD') 
                        BETWEEN '".$this->apps->dateconvert($periode_awal)."'
                        AND '".$this->apps->dateconvert($periode_akhir)."') AS a ";
//        echo $table;
        $index = "ref_kd";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

}
