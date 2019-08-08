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
 * Description of M_peg
 *
 * @author adi
 */
class M_peg extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $opt_group_id = array();

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('m_peg/submit'),
            'submit_peg_trp' => site_url('m_peg/submit_peg_trp'),
            'form' => site_url('m_peg/form'),
            'reload' => site_url('m_peg'),
        );
        $this->load->model('m_peg_qry');
        $group_id = $this->m_peg_qry->ref_mstgroup();
        $this->opt_group_id[''] = '-- Pilih Group --';
        foreach ($group_id as $value) {
            $this->opt_group_id[$value['id']] = $value['name'];
        }
    }

    public function index() {
        $this->load->view('index', $this->data, false);
    }

    public function form_trp() {
        $peg_id = $this->input->get('id');
        $trp_gigi_id = $this->m_peg_qry->get_peg_trp();
        foreach ($trp_gigi_id as $value) {
            $this->data['trp_gigi_id'][$value['id']] = $value['kd'] . " - " . $value['nm'];
        }

        $selected_peg_trp = $this->m_peg_qry->get_selected_peg_trp($peg_id);
        $data_peg_trp = array();
        foreach ($selected_peg_trp as $value) {
            array_push($data_peg_trp, $value['trp_gigi_id']);
        }
        $this->data['data_peg_trp'] = $data_peg_trp;
        $this->data['form'] = array(
            'peg_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'peg_id',
                'name' => 'peg_id',
                'value' => $peg_id,
                'class' => 'form-control',
                'readonly' => '',
            ),
            'trp_gigi_id' => array(
                'attr' => array(
                    'id' => 'trp_gigi_id',
                    'class' => 'form-control trp_gigi_id',
                    'multiple' => 'multiple',
                ),
                'data' => $this->data['trp_gigi_id'],
                'value' => set_value('trp_gigi_id'),
                'name' => 'trp_gigi_id[]',
            ),
        );
        $this->load->view('form_trp', $this->data, false);
    }

    public function form() {
        $id = $this->input->get('id');
        if ($id) {
            $this->_init_edit($id);
        } else {
            $this->_init_add();
        }
        echo $this->load->view('form', $this->data, false);
    }

    public function json_dgview() {
        $columns = array('id', 'id', 'kd', 'nm', 'almt');
        $table = ' rs.m_peg ';
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function submit_peg_trp() {
        $res = $this->m_peg_qry->submit_peg_trp();
        echo $res;
    }
    
    public function submit() {
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');

        if ($this->validate($id, $stat) == TRUE) {
            $res = $this->m_peg_qry->submit();
            echo $res;
        } else {
            $res = array(
                'state' => "0",
                'msg' => strip_tags(validation_errors()),
                'csrf_return' => $this->security->get_csrf_hash(),
            );
            echo json_encode($res);
        }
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
            'kd' => array(
                'placeholder' => 'Kode Pegawai',
                'id' => 'kd',
                'name' => 'kd',
                'value' => set_value('kd'),
                'class' => 'form-control form-control-sm ',
                'autocomplete' => 'off',
            ),
            'nm' => array(
                'placeholder' => 'Nama Pegawai',
                'id' => 'nm',
                'name' => 'nm',
                'value' => set_value('nm'),
                'class' => 'form-control form-control-sm ',
                'required' => '',
                'autocomplete' => 'off',
                'autofocus' => '',
            ),
            'almt' => array(
                'placeholder' => 'Alamat',
                'id' => 'almt',
                'name' => 'almt',
                'value' => set_value('almt'),
                'class' => 'form-control form-control-sm ',
                'autocomplete' => 'off',
                'style' => 'resize: vertical;min-height: 100px;height: 100px;'
            ),
            'telp' => array(
                'placeholder' => 'No. Telepon',
                'id' => 'telp',
                'name' => 'telp',
                'value' => set_value('telp'),
                'class' => 'form-control form-control-sm ',
            ),
            'hp' => array(
                'placeholder' => 'No. HP',
                'id' => 'hp',
                'name' => 'hp',
                'value' => set_value('hp'),
                'class' => 'form-control form-control-sm ',
            ),
            'email' => array(
                'placeholder' => 'Email',
                'id' => 'email',
                'name' => 'email',
                'value' => set_value('email'),
                'class' => 'form-control form-control-sm ',
                'required' => '',
            ),
            'group_id' => array(
                'attr' => array(
                    'id' => 'group_id',
                    'class' => 'form-control form-control-sm ',
                ),
                'data' => $this->opt_group_id,
                'value' => set_value('group_id'),
                'name' => 'group_id',
            ),
        );
    }

    private function _init_edit($id = null) {
        if (!$id) {
            $id = $this->uri->segment(3);
        }
        $this->_check_id($id);
        $this->data['form'] = array(
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => $this->val[0]['id'],
                'class' => 'form-control form-control-sm ',
            ),
            'kd' => array(
                'placeholder' => 'Kode Pegawai / NIM Mahapeg_trp',
                'id' => 'kd',
                'name' => 'kd',
                'value' => $this->val[0]['kd'],
                'class' => 'form-control form-control-sm ',
                'autocomplete' => 'off',
            ),
            'nm' => array(
                'placeholder' => 'Nama Pegawai',
                'id' => 'nm',
                'name' => 'nm',
                'value' => $this->val[0]['nm'],
                'class' => 'form-control form-control-sm ',
                'required' => '',
                'autocomplete' => 'off',
                'autofocus' => '',
            ),
            'almt' => array(
                'placeholder' => 'Alamat',
                'id' => 'almt',
                'name' => 'almt',
                'value' => $this->val[0]['almt'],
                'class' => 'form-control form-control-sm ',
                'autocomplete' => 'off',
                'style' => 'resize: vertical;min-height: 100px;height: 100px;'
            ),
            'telp' => array(
                'placeholder' => 'No. Telepon',
                'id' => 'telp',
                'name' => 'telp',
                'value' => $this->val[0]['telp'],
                'class' => 'form-control form-control-sm ',
            ),
            'hp' => array(
                'placeholder' => 'No. HP',
                'id' => 'hp',
                'name' => 'hp',
                'value' => $this->val[0]['hp'],
                'class' => 'form-control form-control-sm ',
            ),
            'email' => array(
                'placeholder' => 'Email',
                'id' => 'email',
                'name' => 'email',
                'value' => '',
                'class' => 'form-control form-control-sm ',
                'required' => '',
            ),
            'group_id' => array(
                'attr' => array(
                    'id' => 'group_id',
                    'class' => 'form-control form-control-sm ',
                ),
                'data' => $this->opt_group_id,
                'value' => set_value('group_id'),
                'name' => 'group_id',
            ),
        );
    }

    private function _check_id($id) {
        if (empty($id)) {
            return false;
        }

        $this->val = $this->m_peg_qry->select_data($id);

        if (empty($this->val)) {
            return false;
        }
    }

    private function validate($id, $stat) {
        if (!empty($id) && !empty($stat)) {
            return true;
        }
        $config = array(
            array(
                'field' => 'nm',
                'label' => 'Nama Pegawai',
                'rules' => 'required|max_length[100]',
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run() == FALSE) {
            return false;
        } else {
            return true;
        }
    }

}
