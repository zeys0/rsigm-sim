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
 * Description of Rpt_stok
 *
 * @author adi
 */
class Rpt_stok extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_stok/submit'),
            'detail_tagihan' => site_url('rpt_stok/detail_tagihan'),
            'edit' => site_url('rpt_stok/edit'),
            'reload' => site_url('rpt_stok'),
        );
        $this->load->model('rpt_stok_qry');
    }

    public function index() {
        $this->data['form'] = array(
            'stok' => array(
                'placeholder' => 'Sembunyikan Stok Nol (0)',
                'id' => 'stok',
                'name' => 'stok',
                'value' => true,
                'type' => 'checkbox',
                'class' => 'form-control form-control-sm',
            ),
        );
        $this->load->view('index', $this->data, false);
    }

    public function json_dgview() {
        $stok = $this->input->post('stok');
        $where = "";
        if($stok){
            $where = "WHERE (trn_stok.qty IS NOT NULL OR trn_stok.qty > 0) ";
        }
        $columns = array('kd', 'nm', 'ktg_nm', 'tgl_exp', 'qty', 'sat_kd','hrg_stp');
        $table = "( SELECT m_brg.kd, m_brg.nm, m_ktg.nm AS ktg_nm
                        , trn_stok.tgl_exp  
                        , CASE WHEN trn_stok.qty IS NULL THEN 0 ELSE trn_stok.qty END AS qty
                        , m_sat.kd AS sat_kd
                        , vw_set_harga_jual.hrg_stp
                    FROM farma.m_brg  
                    JOIN farma.m_sat ON m_sat.id = m_brg.sat_id
                    LEFT JOIN farma.m_ktg 
                    ON m_ktg.id = m_brg.ktg_id
                    LEFT JOIN farma.trn_stok 
                    ON m_brg.id = trn_stok.brg_id
                    LEFT JOIN farma.vw_set_harga_jual 
                    ON vw_set_harga_jual.brg_id = m_brg.id
                      ".$where." ) AS a ";
        $index = "kd";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

}
