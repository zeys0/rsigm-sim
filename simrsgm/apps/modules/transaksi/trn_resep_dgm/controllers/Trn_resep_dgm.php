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
 * Description of Trn_resep_dgm
 *
 * @author adi
 */
class Trn_resep_dgm extends MY_Controller {

    protected $data = '';
    protected $val = '';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'add' => site_url('trn_resep_dgm/form'),
            'submit' => site_url('trn_resep_dgm/submit'),
            'reload' => site_url('trn_resep_dgm'),
        );
        $this->load->model('trn_resep_dgm_qry');
    }

    public function index() {
        $id_pasien = $this->input->get("id_pasien");
        
        $this->data['pasien'] = $this->trn_resep_dgm_qry->get_pasien($id_pasien);
        $this->_init_add_resep($id_pasien);
        echo $this->load->view('form', $this->data, false);
    }

    public function form() {
        $id_pasien = $this->input->get("id_pasien");
        
        $this->data['pasien'] = $this->trn_resep_dgm_qry->get_pasien($id_pasien);
        $this->_init_add_resep($id_pasien);
        echo $this->load->view('form', $this->data, false);
    }
    
    // Begin Resep Obat
    public function cek_transaksi() {
        echo $this->trn_resep_dgm_qry->cek_transaksi();
    }
    
    public function cek_list() {
        echo $this->trn_resep_dgm_qry->cek_list();
    }
    
    public function update_list() {
        echo $this->trn_resep_dgm_qry->update_list();
    }

    public function hapus_list() {
        echo $this->trn_resep_dgm_qry->hapus_list();
    }
    
    public function batal_resep() {
        echo $this->trn_resep_dgm_qry->batal_resep();
    }
    
    public function submit_resep() {
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        $array = $this->input->post();

        if ($this->validate_resep($id, $stat, $array) === TRUE) {
            $res = $this->trn_resep_dgm_qry->submit_resep();
            echo $res;
        } else {
            $res = array(
                'state' => "0",
                'title' => "Kesalahan!",
                'msg' => validation_errors(),
                'csrf_return' => $this->security->get_csrf_hash(),
            );
            echo json_encode($res);
        }
    }
    
    private function validate_resep($id, $stat) {
        if (!empty($id) && !empty($stat)) {
            return true;
        }
        $config = array(
            array(
                'field' => 'psn_id',
                'label' => 'ID Pasien',
                'rules' => 'required|integer|max_length[11]',
            ),
            array(
                'field' => 'peg_id',
                'label' => 'Dokter',
                'rules' => 'required|integer|max_length[11]',
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run() == FALSE) {
            return $config;
        } else {
            return true;
        }
    }
    
    private function _init_add_resep($id_pasien) {
        $this->data['form'] = array(
            // Start:: Resep header
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => set_value('id'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'trn_dt_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID Detail Resep',
                'id' => 'trn_dt_id',
                'name' => 'trn_dt_id',
                'value' => set_value('trn_dt_id'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'ref_kd' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'ref_kd',
                'name' => 'ref_kd',
                'value' => set_value('ref_kd'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'psn_id' => array(
                'type' => 'hidden',
                'placeholder' => 'Pasien ID',
                'id' => 'psn_id',
                'name' => 'psn_id',
                'value' => $id_pasien,
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'peg_id' => array(
                'attr' => array(
                    'id' => 'peg_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('peg_id'),
                'name' => 'peg_id',
                'placeholder' => 'Pilih Dokter Supervisor',
            ),
            'is_racikan' => array(
                'name' => 'is_racikan',
                'id' => 'is_racikan',
                'value' => '1',
                'checked' => FALSE,
                'style' => 'margin:10px',
                'tabindex' => '-1',
            ),
            'ket' => array(
                'placeholder' => 'Catatan',
                'id' => 'ket',
                'name' => 'ket',
                'value' => set_value('ket'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'style' => 'resize: vertical; min-height: 100px; height: 100px;'
            ),
            'ref_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'ref_id',
                'name' => 'ref_id',
                'value' => set_value('ref_id'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            // End:: Resep header
            
            // Start:: Resep detail
            'brg_id' => array(
                'attr' => array(
                    'id' => 'brg_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('brg_id'),
                'name' => 'brg_id',
                'placeholder' => 'Pilih Obat',
            ),
            'qty' => array(
                'placeholder' => 'Jumlah',
                'id' => 'qty',
                'name' => 'qty',
                'value' => set_value('qty'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'aturan' => array(
                'placeholder' => 'Aturan Minum Obat',
                'id' => 'aturan',
                'name' => 'aturan',
                'value' => set_value('aturan'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'tabindex' => '-1',
            ),
            'dosis' => array(
                'placeholder' => 'Aturan Pakai Obat',
                'id' => 'dosis',
                'name' => 'dosis',
                'value' => set_value('dosis'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'tabindex' => '-1',
            ),
                // End:: Resep detail
        );
    }
    // End Resep Obat
}
