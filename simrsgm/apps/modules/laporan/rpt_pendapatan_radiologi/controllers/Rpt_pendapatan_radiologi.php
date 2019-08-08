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
 * Description of Rpt_pendapatan_radiologi
 *
 * @author adi
 */
class Rpt_pendapatan_radiologi extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_pendapatan_radiologi/submit'),
            'edit' => site_url('rpt_pendapatan_radiologi/edit'),
            'reload' => site_url('rpt_pendapatan_radiologi'),
        );
        $this->load->model('rpt_pendapatan_radiologi_qry');
        $dokter = $this->rpt_pendapatan_radiologi_qry->get_dokter_radiologi();
        foreach ($dokter as $value) {
            $this->data['peg_id'][$value['peg_id']] = $value['nm'];
        }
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
            'peg_id' => array(
                'attr' => array(
                    'id' => 'peg_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['peg_id'],
                'value' => set_value('peg_id'),
                'name' => 'peg_id',
                'placeholder' => 'Pilih Dokter Radiologi',
            ),
        );
        $this->load->view('index', $this->data, false);
    }

    public function submit() {
        $arr = $this->input->post();
        $data = $this->rpt_pendapatan_radiologi_qry->submit();
        if ($data) {
            $this->data['rpt'] = $data;
            $this->data['post'] = $arr;
            $this->load->view('rpt_rincian_honor_excel', $this->data, true);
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
                'msg' => "Data Tidak Ada!",
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        }
        echo json_encode($res);
    }

    public function json_dgview() {

        // Khusus Acara BKGN
        $periode_awal = $this->input->post('periode_awal');
        $periode_akhir = $this->input->post('periode_akhir');
        $peg_id = $this->input->post('peg_id');
        if (!$periode_awal && !$periode_akhir) {
            $periode_awal = date('01-m-Y');
            $periode_akhir = date('d-m-Y');
        }

        $columns = array('kd_tran', 'tgl_trn', 'kd_psn', 'nm_psn', 'item_nm', 'nm', 'hrg_jual', 'jasmed', 'sub_ttl');
        $table = "(SELECT kd_tran, tgl_trn, kd_psn, nm_psn, item_nm, nm, hrg_jual, jasmed, sub_ttl
                       FROM rs.vw_rkp_poli_radiologi
                    WHERE to_char(tgl_trn, 'YYYY-MM-DD') 
                        BETWEEN '" . $this->apps->dateconvert($periode_awal) . "'
                        AND '" . $this->apps->dateconvert($periode_akhir) . "'
                    AND peg_id = '" . intval($peg_id) . "') AS a ";
//        echo $table;
        $index = "kd_tran";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

}
