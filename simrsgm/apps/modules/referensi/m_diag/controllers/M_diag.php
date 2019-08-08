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
 * Description of M_diag
 *
 * @author adi
 */
class M_diag extends MY_Controller {
    protected $data = '';
    protected $val = '';
    public function __construct()
    {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            
            'submit' => site_url('m_diag/submit'),
            'form' => site_url('m_diag/form'),
            'reload' => site_url('m_diag'),
        );
        $this->load->model('m_diag_qry');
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
        $columns = array( 'id', 'kd', 'code_icd', 'nm');
        $table = ' rs.m_diag ';
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function submit() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate($id,$stat) == TRUE){
            $res = $this->m_diag_qry->submit();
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
           'kd'=> array(
                    'placeholder' => 'Kode Terapi',
                    'id'          => 'kd',
                    'name'        => 'kd',
                    'value'       => set_value('kd'),
                    'class'       => 'form-control form-control-sm ',
                    'autocomplete' => 'off',
                    'readonly'    => '',
            ),
           'nm'=> array(
                    'placeholder' => 'Nama Terapi',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       => set_value('nm'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
                    'autofocus'   => '',
            ),
           'code_icd' => array(
                    'attr'        => array(
                        'id'    => 'code_icd',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => set_value('code_icd'),
                    'name'     => 'code_icd',
                    'placeholder' => 'Kode ICD-10',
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
           'kd'=> array(
                    'placeholder' => 'Kode Terapi',
                    'id'          => 'kd',
                    'name'        => 'kd',
                    'value'       =>  $this->val[0]['kd'],
                    'class'       => 'form-control form-control-sm ',
                    'autocomplete' => 'off',
                    'readonly'    => '',
            ),
           'nm'=> array(
                    'placeholder' => 'Nama Terapi',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       =>  $this->val[0]['nm'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
                    'autofocus'   => '',
            ),
           'code_icd' => array(
                    'attr'        => array(
                        'id'    => 'code_icd',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => $this->val[0]['code_icd'],
                    'name'     => 'code_icd',
                    'placeholder' => 'Kode ICD-10',
            ),
        );
    }
    
    private function _check_id($id){
        if(empty($id)){
            return false;
        }
        
        $this->val= $this->m_diag_qry->select_data($id);
        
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
                    'label' => 'Nama Diagnosa',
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
