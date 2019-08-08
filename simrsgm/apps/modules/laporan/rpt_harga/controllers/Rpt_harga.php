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
 * Description of Rpt_harga
 *
 * @author adi
 */
class Rpt_harga extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_harga/submit'),
            'edit' => site_url('rpt_harga/edit'),
            'reload' => site_url('rpt_harga'),
        );
        $this->load->model('rpt_harga_qry');
    }

    public function index() {
        $this->load->view('index', $this->data, false);
    }
    
    public function json_dgview() {
        $columns = array('kd', 'nm', 'poli_mhs', 'poli_umum', 'poli_sp');
        $table = "(SELECT kd, nm, is_disc, is_assr, is_general, poli_mhs, poli_umum, poli_sp
                        FROM rs.vw_rpt_harga
                  ) AS a ";
        $index = "kd";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

}
