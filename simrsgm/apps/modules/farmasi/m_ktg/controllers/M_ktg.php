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
 * Description of M_ktg
 *
 * @author adi
 */
class M_ktg extends MY_Controller {
    protected $data = '';
    protected $val = '';
    public function __construct()
    {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            
            'submit' => site_url('m_ktg/submit'),
            'form' => site_url('m_ktg/form'),
            'reload' => site_url('m_ktg'),
        );
        $this->load->model('m_ktg_qry');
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
        $columns = array( 'id', 'nm', 'ket',);
        $table = ' farma.m_ktg ';
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function json_dgview_jenis() {
        $ktg_id = $this->input->post('ktg_id');
        $columns = array( 'id', 'nm_ktg', 'nm', );
        $table = " (
                SELECT m_jns.id, m_jns.nm, m_ktg.nm as nm_ktg FROM farma.m_jns 
                    JOIN farma.m_ktg ON m_ktg.id = m_jns.ktg_id
                WHERE ktg_id = '".intval($ktg_id)."'
                    
                ) as m_jns ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function submit() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate($id,$stat) == TRUE){
            $res = $this->m_ktg_qry->submit();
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
                    'placeholder' => 'Nama Kategori',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       => set_value('nm'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'ket'=> array(
                    'placeholder' => 'Keterangan',
                    'id'          => 'ket',
                    'name'        => 'ket',
                    'value'       => set_value('ket'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'style'       => 'resize: vertical; height: 100px; min-height: 100px',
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
                    'placeholder' => 'Nama Kategori',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       => $this->val[0]['nm'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'ket'=> array(
                    'placeholder' => 'Keterangan',
                    'id'          => 'ket',
                    'name'        => 'ket',
                    'value'       => $this->val[0]['ket'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'style'       => 'resize: vertical; height: 100px; min-height: 100px',
                    'autocomplete' => 'off',
            ),
        );
    }
    
    private function _check_id($id){
        if(empty($id)){
            return false;
        }
        
        $this->val= $this->m_ktg_qry->select_data($id);
        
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
                    'label' => 'Nama Kategori',
                    'rules' => 'required|max_length[45]',
                ),
            array(
                    'field' => 'ket',
                    'label' => 'Keterangan',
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
    
    // Begin:: Master Data Jenis
    public function form_jenis() {
        $this->data['ktg_id'] = $this->input->get('id');
        $this->_init_add_jenis();
        echo $this->load->view('form_jenis',$this->data,false);
    }
    
    private function _init_add_jenis(){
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
                    'placeholder' => 'Nama Jenis Barang',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       => set_value('nm'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
            'ktg_id'=> array(
                    'attr'        => array(
                        'id'    => 'ktg_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => set_value('ktg_id'),
                    'name'     => 'ktg_id',
                    'placeholder' => 'Kategori Barang',
            ),
        );
    }
    
    public function submit_jenis() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate_jenis($id,$stat) == TRUE){
            $res = $this->m_ktg_qry->submit_jenis();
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
    
    private function validate_jenis($id,$stat) {
        if(!empty($id) && !empty($stat)){
            return true;
        }
        $config = array(
            array(
                    'field' => 'nm',
                    'label' => 'Nama Kategori',
                    'rules' => 'required|max_length[45]',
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
    // End:: Master Data Jenis
}
