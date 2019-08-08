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
 * Description of Rpt_penjualan
 *
 * @author adi
 */
class Rpt_penjualan extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_penjualan/submit'),
            'edit' => site_url('rpt_penjualan/edit'),
            'reload' => site_url('rpt_penjualan'),
        );
        $this->load->model('rpt_penjualan_qry');
    }

    public function index() {
        $this->_init_add();
        $this->load->view('index', $this->data, false);
    }

    public function submit() {
        $arr = $this->input->post();
        $data = $this->rpt_penjualan_qry->submit();
        if ($data) {
            if (isset($arr['submit']) && $arr['submit'] == "excel") {
                $this->load->library('zip');
                array_map('unlink', glob("./files/pembelian-*"));
                $this->data['rpt'] = $data;
                $this->data['post'] = $arr;
                foreach ($data['header'] as $value) {
                    $this->data['id'] = $value['id'];
                    $this->data['nama_file'] = strtolower(preg_replace("/[^A-Za-z0-9]/", '-',$value["nm_psn"])) . '-' . $value['kd'] . ".xls";
                    $this->load->view('rpt_penjualan_excel', $this->data, true);
                    $this->zip->read_file('./files/'.$this->data['nama_file']);
                }
                $filename = 'pembelian-'.date('Y-m-d-H-i-s').'.zip';
                $this->zip->archive('./files/'.$filename);
                $res = array(
                    'state' => "1",
                    'title' => "Informasi",
                    'msg' => "Laporan berhasil dicetak!",
                    'filename' => $filename,
                    'csrf_return' => $this->security->get_csrf_hash(),
                );
            } else {
                $res = array(
                    'state' => "0",
                    'title' => "Informasi",
                    'msg' => "Perintah tidak valid!",
                    'csrf_return' => $this->security->get_csrf_hash(),
                );
            }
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

    private function _init_add() {
        $this->data['form'] = array(
            'periode_awal' => array(
                'placeholder' => 'Tanggal',
                'id' => 'periode_awal',
                'name' => 'periode_awal',
                'value' => date('01-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'required' => '',
            ),
            'periode_akhir' => array(
                'placeholder' => 'Tanggal',
                'id' => 'periode_akhir',
                'name' => 'periode_akhir',
                'value' => date('d-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'required' => '',
            ),
        );
    }

}
