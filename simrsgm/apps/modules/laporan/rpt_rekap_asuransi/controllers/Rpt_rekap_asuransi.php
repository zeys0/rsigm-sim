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
 * Description of Rpt_rekap_asuransi
 *
 * @author adi
 */
class Rpt_rekap_asuransi extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_rekap_asuransi/submit'),
            'edit' => site_url('rpt_rekap_asuransi/edit'),
            'reload' => site_url('rpt_rekap_asuransi'),
        );
        $this->load->model('rpt_rekap_asuransi_qry');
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

        $columns = array('tgl_trn', 'ref_kd', 'kd', 'nm', 'asuransi');
        $table = "(SELECT trn_keu_hd.id,
                        trn_keu_hd.jns,
                        trn_keu_hd.tgl_trn,
                        trn_keu_hd.ref_kd,
                        m_psn.kd,
                        m_psn.nm,
                        trn_keu_dt.item_jns,
                        sum(
                            CASE
                                WHEN trn_keu_dt.item_jns = 'ASJ' THEN trn_keu_dt.sub_ttl
                                ELSE 0
                            END) AS asuransi
                       FROM rs.trn_keu_hd
                         JOIN rs.m_psn ON m_psn.id = trn_keu_hd.psn_id
                         JOIN rs.trn_keu_dt ON trn_keu_dt.trn_hd_id = trn_keu_hd.id
                         JOIN rs.trn_keu_ft ON trn_keu_ft.trn_hd_id = trn_keu_hd.id
                      WHERE trn_keu_hd.s_aktif = 1 AND trn_keu_dt.item_jns = 'ASJ'
                    AND to_char(trn_keu_hd.tgl_trn, 'YYYY-MM-DD') 
                        BETWEEN '".$this->apps->dateconvert($periode_awal)."'
                        AND '".$this->apps->dateconvert($periode_akhir)."'
                    GROUP BY trn_keu_hd.id, trn_keu_hd.jns, trn_keu_hd.tgl_trn, m_psn.kd, m_psn.nm,
                      trn_keu_dt.item_jns, trn_keu_ft.ttl) AS a ";
//        echo $table;
        $index = "ref_kd";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

}
