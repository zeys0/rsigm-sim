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
 * Description of Rpt_stok_opname
 *
 * @author adi
 */
class Rpt_stok_opname extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_stok_opname/submit'),
            'detail_tagihan' => site_url('rpt_stok_opname/detail_tagihan'),
            'edit' => site_url('rpt_stok_opname/edit'),
            'reload' => site_url('rpt_stok_opname'),
        );
        $this->load->model('rpt_stok_opname_qry');
    }

    public function index() {
        $this->data['form'] = array(
            'brg_id' => array(
                'attr' => array(
                    'id' => 'brg_id',
                    'class' => 'form-control form-control-sm ',
                    'required' => '',
                ),
                'data' => array(),
                'value' => set_value('brg_id'),
                'name' => 'brg_id',
                'placeholder' => 'Pilih Barang',
            ),
        );
        $this->load->view('index', $this->data, false);
    }

    public function json_dgview() {
        $brg_id = $this->input->post('brg_id');
        $columns = array('kd', 'nm', 'ktg_nm', 'tgl_exp', 'msk', 'klr', 'sisa', 'sat_kd', 'ket');
        $table = "( SELECT m_brg.kd, m_brg.nm, m_ktg.nm AS ktg_nm
                            , to_char(trn_stok_opn.tgl_exp, 'YYYY-MM-DD') AS tgl_exp
                            , CASE WHEN trn_stok_opn.msk IS NULL 
                                THEN 0 ELSE trn_stok_opn.msk END AS msk
                            , CASE WHEN trn_stok_opn.klr IS NULL 
                                THEN 0 ELSE trn_stok_opn.klr END AS klr
                            , CASE WHEN trn_stok_opn.sisa IS NULL 
                                THEN 0 ELSE trn_stok_opn.sisa END AS sisa
                            , m_sat.kd AS sat_kd
                            , trn_stok_opn.ket
                    FROM farma.m_brg  
                      JOIN farma.m_sat ON m_sat.id = m_brg.sat_id
                      LEFT JOIN farma.m_ktg 
                        ON m_ktg.id = m_brg.ktg_id
                      LEFT JOIN farma.trn_stok_opn 
                        ON m_brg.id = trn_stok_opn.brg_id 
                      WHERE m_brg.id = '". intval($brg_id) ."'
                    ORDER BY trn_stok_opn.tgl_exp ASC, trn_stok_opn.tgl_add ASC ) AS a ";
        $index = "kd";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

}
