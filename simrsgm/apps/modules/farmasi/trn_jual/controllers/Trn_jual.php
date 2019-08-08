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
 * Description of Trn_jual
 *
 * @author adi
 */
class Trn_jual extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '200';
    
    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('trn_jual/submit'),
            'add' => site_url('trn_jual/add'),
            'edit' => site_url('trn_jual/edit'),
            'reload' => site_url('trn_jual'),
        );
        $this->load->model('trn_jual_qry');
    }

    public function index() {
        $this->_init_add();
        $this->load->view('index', $this->data, false);
    }

    public function list_data() {
        $this->load->view('list_data', $this->data, false);
    }
    
    public function json_dgview() {
        $columns = array('kd'
            , 'ref_kd'
            , 'tgl_trn'
            , 'nm_pel'
            , 'ttl'
            , 'ket'
            , 'id');

        $table = " (SELECT trn_hd.id
                            , trn_hd.kd
                            , trn_hd.ref_kd
                            , to_char(tgl_trn,'dd-mm-yyyy') tgl_trn
                            , m_psn.nm AS nm_pel
                            , trn_ft.ttl
                            , trn_hd.ket
                      FROM farma.trn_hd
                    INNER JOIN rs.m_psn ON m_psn.id = trn_hd.trm_id
                    INNER JOIN farma.trn_ft ON trn_ft.trn_hd_id = trn_hd.id
                    WHERE s_aktif = '1'
                    AND jns = '".$this->jns."') AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function edit_data() {
        echo $this->trn_jual_qry->edit_data();
    }

    public function get_pelanggan() {
        echo $this->trn_jual_qry->get_pelanggan();
    }

    public function cek_exp_date() {
        echo $this->trn_jual_qry->cek_exp_date();
    }
    
    public function cek_stok() {
        echo $this->trn_jual_qry->cek_stok();
    }
    
    public function get_mstbarang() {
        echo $this->trn_jual_qry->get_mstbarang();
    }

    public function cek_transaksi() {
        echo $this->trn_jual_qry->cek_transaksi();
    }

    public function cek_list() {
        echo $this->trn_jual_qry->cek_list();
    }

    public function hapus_list() {
        echo $this->trn_jual_qry->hapus_list();
    }

    public function edit_list() {
        echo $this->trn_jual_qry->edit_list();
    }

    public function update_list() {
        echo $this->trn_jual_qry->update_list();
    }

    public function simpan_transaksi() {
        echo $this->trn_jual_qry->simpan_transaksi();
    }

    public function hapus_transaksi() {
        echo $this->trn_jual_qry->hapus_transaksi();
    }

    public function hapus() {
        echo $this->trn_jual_qry->hapus();
    }

    public function get_detail_brg() {
        echo $this->trn_jual_qry->get_detail_brg();
    }
    
    private function _init_add() {
        $this->data['form'] = array(
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => set_value('id'),
                'class' => 'form-control form-control-sm ',
            ),
            'trn_dt_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'trn_dt_id',
                'name' => 'trn_dt_id',
                'value' => set_value('trn_dt_id'),
                'class' => 'form-control form-control-sm ',
            ),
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
            'sat_id' => array(
                'attr' => array(
                    'id' => 'sat_id',
                    'class' => 'form-control form-control-sm ',
                    'required' => '',
                ),
                'data' => array(),
                'value' => set_value('sat_id'),
                'name' => 'sat_id',
                'placeholder' => 'Satuan',
            ),
            'batch' => array(
                'placeholder' => 'Batch No',
                'id' => 'batch',
                'name' => 'batch',
                'value' => set_value('batch'),
                'class' => 'form-control form-control-sm ',
            ),
            'tgl_exp' => array(
                'placeholder' => 'Tanggal Kadaluarsa',
                'id' => 'tgl_exp',
                'name' => 'tgl_exp',
                'value' => set_value('tgl_exp'),
                'readonly' => '',
                'tabindex' => '-1',
                'class' => 'form-control form-control-sm',
            ),
            'qty' => array(
                'placeholder' => 'Qty',
                'id' => 'qty',
                'name' => 'qty',
                'value' => set_value('qty'),
                'class' => 'form-control form-control-sm money',
            ),
            'ref_kd' => array(
                'placeholder' => 'No. Referensi',
                'id' => 'ref_kd',
                'name' => 'ref_kd',
                'value' => set_value('ref_kd'),
                'class' => 'form-control form-control-sm ',
            ),
            'tgl_trn' => array(
                'placeholder' => 'Tanggal Transaksi',
                'id' => 'tgl_trn',
                'name' => 'tgl_trn',
                'value' => date('d-m-Y'),
                'class' => 'form-control form-control-sm  calendar',
            ),
            'trm_id' => array(
                'attr' => array(
                    'id' => 'trm_id',
                    'class' => 'form-control form-control-sm ',
                    'required' => '',
                ),
                'data' => array(),
                'value' => set_value('trm_id'),
                'name' => 'trm_id',
                'placeholder' => 'Pilih Pelanggan',
            ),
            'krm_id' => array(
                'attr' => array(
                    'id' => 'krm_id',
                    'class' => 'form-control form-control-sm ',
                    'required' => '',
                ),
                'data' => array(),
                'value' => set_value('krm_id'),
                'name' => 'krm_id',
                'placeholder' => 'Pilih Lokasi',
            ),
            'ket' => array(
                'placeholder' => 'Keterangan',
                'id' => 'ket',
                'name' => 'ket',
                'value' => set_value('ket'),
                'class' => 'form-control form-control-sm ',
                'style' => 'resize: vertical;min-height: 100px;height: 121px;'
            ),
        );
    }

}
