<?php defined('BASEPATH') OR exit('No direct script access allowed');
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
 * Description of M_sup
 *
 * @author adi
 */
class M_sup extends MY_Controller {
    protected $data = '';
    protected $val = '';
    public function __construct()
    {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            
            'submit' => site_url('m_sup/submit'),
            'form' => site_url('m_sup/form'),
            'reload' => site_url('m_sup'),
        );
        $this->load->model('m_sup_qry');
    }
    
    public function index(){
        $this->load->view('index', $this->data, false);
    }
    
    public function form() {
        $id = $this->input->get('id');
        if($id){
            $this->_init_edit($id);
        }else{
            $this->_init_add();
        }
        echo $this->load->view('form',$this->data,false);
    }
    
    public function json_dgview() {
        $columns = array( 'id', 'nm','almt','telp','hp','pml','mail','web',);
        $table = ' farma.m_sup ';
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function submit() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate($id,$stat) == TRUE){
            $res = $this->m_sup_qry->submit();
            echo $res;
        }else{
            $res = array(
                'state' => "0", 
                'msg' => strip_tags(validation_errors()),
                'csrf_return' => $this->security->get_csrf_hash(),
            );
            echo json_encode($res);
        }
    }
    
    private function _init_add(){
        $this->data['form'] = array(
           'id'=> array(
                    'type'        => 'hidden',
                    'placeholder' => 'ID',
                    'id'          => 'id',
                    'name'        => 'id',
                    'value'       => set_value('id'),
                    'class'       => 'form-control form-control-sm ',
            ),
           'nm'=> array(
                    'placeholder' => 'Nama Suplier',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       => set_value('nm'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'pml'=> array(
                    'placeholder' => 'Pemilik',
                    'id'          => 'pml',
                    'name'        => 'pml',
                    'value'       => set_value('pml'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'almt'=> array(
                    'placeholder' => 'Alamat',
                    'id'          => 'almt',
                    'name'        => 'almt',
                    'value'       => set_value('almt'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
                    'style'         => 'resize: vertical;height: 100px; min-height: 100px;'
            ),
           'telp'=> array(
                    'placeholder' => 'No. Telp',
                    'id'          => 'telp',
                    'name'        => 'telp',
                    'value'       => set_value('telp'),
                    'class'       => 'form-control form-control-sm ',
                    'autocomplete' => 'off',
            ),
           'hp'=> array(
                    'placeholder' => 'No. Hp',
                    'id'          => 'hp',
                    'name'        => 'hp',
                    'value'       => set_value('hp'),
                    'class'       => 'form-control form-control-sm ',
                    'autocomplete' => 'off',
            ),
           'mail'=> array(
                    'placeholder' => 'Email',
                    'id'          => 'mail',
                    'name'        => 'mail',
                    'value'       => set_value('mail'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'web'=> array(
                    'placeholder' => 'Web',
                    'id'          => 'web',
                    'name'        => 'web',
                    'value'       => set_value('web'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
        );
    }
    
    private function _init_edit($id = null){
        if(!$id){
            $id = $this->uri->segment(3);
        }
        $this->_check_id($id);
        $this->data['form'] = array(
           'id'=> array(
                    'type'        => 'hidden',
                    'placeholder' => 'ID',
                    'id'          => 'id',
                    'name'        => 'id',
                    'value'       => $this->val[0]['id'],
                    'class'       => 'form-control form-control-sm ',
            ),
           'nm'=> array(
                    'placeholder' => 'Nama Suplier',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       => $this->val[0]['nm'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'pml'=> array(
                    'placeholder' => 'Pemilik',
                    'id'          => 'pml',
                    'name'        => 'pml',
                    'value'       => $this->val[0]['pml'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'almt'=> array(
                    'placeholder' => 'Alamat',
                    'id'          => 'almt',
                    'name'        => 'almt',
                    'value'       => $this->val[0]['almt'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
                    'style'         => 'resize: vertical;height: 100px; min-height: 100px;'
            ),
           'telp'=> array(
                    'placeholder' => 'No. Telp',
                    'id'          => 'telp',
                    'name'        => 'telp',
                    'value'       => $this->val[0]['telp'],
                    'class'       => 'form-control form-control-sm ',
                    'autocomplete' => 'off',
            ),
           'hp'=> array(
                    'placeholder' => 'No. Hp',
                    'id'          => 'hp',
                    'name'        => 'hp',
                    'value'       => $this->val[0]['hp'],
                    'class'       => 'form-control form-control-sm ',
                    'autocomplete' => 'off',
            ),
           'mail'=> array(
                    'placeholder' => 'Email',
                    'id'          => 'mail',
                    'name'        => 'mail',
                    'value'       => $this->val[0]['mail'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'web'=> array(
                    'placeholder' => 'Web',
                    'id'          => 'web',
                    'name'        => 'web',
                    'value'       => $this->val[0]['web'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
        );
    }
    
    private function _check_id($id){
        if(empty($id)){
            return false;
        }
        
        $this->val= $this->m_sup_qry->select_data($id);
        
        if(empty($this->val)){
            return false;
        }
    }
    
    private function validate($id,$stat) {
        if(!empty($id) && !empty($stat)){
            return true;
        }
        $config = array(
            array(
                    'field' => 'nm',
                    'label' => 'Nama Suplier',
                    'rules' => 'required|max_length[100]',
                ),
            array(
                    'field' => 'pml',
                    'label' => 'Nama Pemilik',
                    'rules' => 'required|max_length[100]',
                ),
            array(
                    'field' => 'almt',
                    'label' => 'Alamat',
                    'rules' => 'required|max_length[255]',
                ),
        );
        
        $this->form_validation->set_rules($config);   
        if ($this->form_validation->run() == FALSE)
        {
            return false;
        }else{
            return true;
        }
    }
}
