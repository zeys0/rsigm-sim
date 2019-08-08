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
 * Description of Rpt_deposit_akt
 *
 * @author adi
 */
class Rpt_deposit_akt extends MY_Controller {

    protected $data = '';
    protected $val = '';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_deposit_akt/submit'),
            'form' => site_url('rpt_deposit_akt/form'),
            'reload' => site_url('rpt_deposit_akt'),
        );
        $this->load->model('rpt_deposit_akt_qry');

        $angkatan_id = $this->rpt_deposit_akt_qry->get_angkatan();
        $this->data['angkatan_id'][''] = '-- Pilih Angkatan --';
        foreach ($angkatan_id as $value) {
            $this->data['angkatan_id'][$value['id']] = $value['name'];
        }
    }

    public function index() {
        $this->_init_add();
        $this->load->view('index', $this->data, false);
    }

    public function form() {
        $this->_init_add();
        $this->data['peg_id'] = $this->input->get('id');
        echo $this->load->view('form', $this->data, false);
    }

    private function _init_add() {
        $this->data['form'] = array(
            'angkatan_id' => array(
                'attr' => array(
                    'id' => 'angkatan_id',
                    'class' => 'form-control form-control-sm chosen-select',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['angkatan_id'],
                'value' => set_value('angkatan_id'),
                'name' => 'angkatan_id',
                'placeholder' => 'Pilih Angkatan',
            ),
            'periode_awal' => array(
                'placeholder' => 'Tanggal',
                'id' => 'periode_awal',
                'name' => 'periode_awal',
                'value' => '',
                'class' => 'form-control form-control-sm calendar',
                'autocomplete' => 'off',
            ),
        );
    }

    public function json_dgview() {
        $angkatan_id = $this->rpt_deposit_akt_qry->get_mahasiswa_angkatan();
        if($angkatan_id){
            $angkatan_id = " AND m_peg.id IN (".implode(",", $angkatan_id).") ";
        }
        $columns = array('id', 'kd', 'nm', 'tgl_trn', 'debet', 'kredit', 'saldo');
        $table = "( SELECT m_peg.id, 
                            m_peg.kd, 
                            m_peg.nm,
                            deposit.tgl_trn,
                            deposit.debet,
                            deposit.kredit,
                            deposit.saldo
                    FROM rs.m_peg
                    LEFT JOIN (
                        SELECT peg_id, 
                            MAX(tgl_trn) AS tgl_trn, 
                            SUM(debet) AS debet, 
                            SUM(kredit) AS kredit, 
                            SUM(debet) - SUM(kredit) AS saldo 
                        FROM sia.trn_deposit_log 
                        WHERE trn_deposit_log.s_aktif = '1'
                        GROUP BY peg_id
                    ) AS deposit ON deposit.peg_id = m_peg.id
                    JOIN rbac.users ON users.id = m_peg.id
                    JOIN rbac.users_groups ON users_groups.user_id = users.id
                    WHERE users_groups.group_id = 3
                    AND m_peg.del = 'f'
                    {$angkatan_id}
                    ORDER BY m_peg.kd ) AS saldo";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function json_dgview_detail() {
        $peg_id = $this->input->post('peg_id');
        $periode_awal = $this->input->post('periode_awal');
        $where = "";
        if($periode_awal){
            $where = " AND (to_char(trn_deposit_log.tgl_trn,'YYYY-MM-DD') = '".$this->apps->dateconvert($periode_awal)."')";
        }
        $columns = array('tgl_trn', 'ref_kd', 'ket', 'debet', 'kredit', 'saldo','id','stat_peg');
        $table = "( 
                    SELECT trn_deposit_log.id
                            , trn_deposit_log.peg_id
                            , trn_deposit_log.tgl_trn
                            , trn_deposit_log.ket
                            , trn_deposit_log.debet
                            , trn_deposit_log.kredit
                            , trn_deposit_log.saldo
                            , trn_deposit_log.ref_kd
                            , trn_deposit_log.s_aktif
                            , trn_deposit_log.tgl_ref
                            , CASE 
                                WHEN log_after.peg_id IS NULL 
                                THEN 0 ELSE 1 
                              END AS stat_peg
                      FROM sia.trn_deposit_log
                    LEFT JOIN (SELECT peg_id,MAX(tgl_trn) AS tgl_trn FROM sia.trn_deposit_log GROUP BY peg_id) AS log_after
                    ON log_after.peg_id = trn_deposit_log.peg_id 
                    AND log_after.tgl_trn > trn_deposit_log.tgl_trn 
                    WHERE trn_deposit_log.peg_id = '".intval($peg_id)."'
                        AND trn_deposit_log.s_aktif = '1'
                        {$where}
                        ORDER BY trn_deposit_log.tgl_trn ASC
                    ) AS saldo";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
}
