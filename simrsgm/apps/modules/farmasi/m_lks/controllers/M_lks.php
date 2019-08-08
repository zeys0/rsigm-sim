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
 * Description of M_lks
 *
 * @author adi
 */
class M_lks extends MY_Controller {
    protected $data = '';
    protected $val = '';
    public function __construct()
    {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            
            'submit' => site_url('m_lks/submit'),
            'form' => site_url('m_lks/form'),
            'reload' => site_url('m_lks'),
        );
        $this->load->model('m_lks_qry');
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
        $columns = array( 'id', 'kd', 'nm', 'pml', 'tlp', 'ket', 's_aktif',);
        $table = ' farma.m_lks ';
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function json_dgview_rak() {
        $lks_id = $this->input->post('lks_id');
        $columns = array( 'id', 'nm_lks', 'kd', 'nm', );
        $table = " (
                SELECT m_rak.id, m_rak.kd, m_rak.nm, m_lks.nm as nm_lks FROM farma.m_rak 
                    JOIN farma.m_lks ON m_lks.id = m_rak.lks_id
                WHERE lks_id = '".intval($lks_id)."'
                ) as m_rak ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function submit() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate($id,$stat) == TRUE){
            $res = $this->m_lks_qry->submit();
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
                    'placeholder' => 'Kode Lokasi',
                    'id'          => 'kd',
                    'name'        => 'kd',
                    'value'       => set_value('kd'),
                    'class'       => 'form-control form-control-sm ',
                    'autocomplete' => 'off',
                    'readonly'    => '',
            ),
           'nm'=> array(
                    'placeholder' => 'Nama Lokasi',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       => set_value('nm'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
                    'autofocus'   => '',
            ),
           'pml'=> array(
                    'placeholder' => 'Penanggung Jawab',
                    'id'          => 'pml',
                    'name'        => 'pml',
                    'value'       => set_value('pml'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'tlp'=> array(
                    'placeholder' => 'No. Telp',
                    'id'          => 'tlp',
                    'name'        => 'tlp',
                    'value'       => set_value('tlp'),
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
           's_aktif'=> array(
                    'placeholder' => 'Status Lokasi',
                    'type'        => 'checkbox',
                    'id'          => 's_aktif',
                    'name'        => 's_aktif',
                    'value'       => true,
                    'class'       => '',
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
                    'placeholder' => 'Kode Lokasi',
                    'id'          => 'kd',
                    'name'        => 'kd',
                    'value'       =>  $this->val[0]['kd'],
                    'class'       => 'form-control form-control-sm ',
                    'autocomplete' => 'off',
                    'readonly'    => '',
            ),
           'nm'=> array(
                    'placeholder' => 'Nama Lokasi',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       =>  $this->val[0]['nm'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
                    'autofocus'   => '',
            ),
           'pml'=> array(
                    'placeholder' => 'Penanggung Jawab',
                    'id'          => 'pml',
                    'name'        => 'pml',
                    'value'       =>  $this->val[0]['pml'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'tlp'=> array(
                    'placeholder' => 'No. Telp',
                    'id'          => 'tlp',
                    'name'        => 'tlp',
                    'value'       =>  $this->val[0]['tlp'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'ket'=> array(
                    'placeholder' => 'Keterangan',
                    'id'          => 'ket',
                    'name'        => 'ket',
                    'value'       =>  $this->val[0]['ket'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'style'       => 'resize: vertical; height: 100px; min-height: 100px',
                    'autocomplete' => 'off',
            ),
           's_aktif'=> array(
                    'placeholder' => 'Status Lokasi',
                    'type'        => 'checkbox',
                    'id'          => 's_aktif',
                    'name'        => 's_aktif',
                    'value'       => true,
                    'class'       => '',
            ),
        );
    }
    
    private function _check_id($id){
        if(empty($id)){
            return false;
        }
        
        $this->val= $this->m_lks_qry->select_data($id);
        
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
                    'label' => 'Nama Lokasi',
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
    
    // Begin:: Master Data Rak
    public function form_rak() {
        $this->data['lks_id'] = $this->input->get('id');
        $this->_init_add_rak();
        echo $this->load->view('form_rak',$this->data,false);
    }
    
    private function _init_add_rak(){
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
                    'placeholder' => 'Kode Rak',
                    'id'          => 'kd',
                    'name'        => 'kd',
                    'value'       => set_value('kd'),
                    'class'       => 'form-control form-control-sm ',
                    'autocomplete' => 'off',
            ),
           'nm'=> array(
                    'placeholder' => 'Nama Rak Barang',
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
                    'value'       =>  set_value('ket'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'style'       => 'resize: vertical; height: 100px; min-height: 100px',
                    'autocomplete' => 'off',
            ),
            'lks_id'=> array(
                    'attr'        => array(
                        'id'    => 'lks_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => set_value('lks_id'),
                    'name'     => 'lks_id',
                    'placeholder' => 'Lokasi Barang',
            ),
           's_aktif'=> array(
                    'placeholder' => 'Status Lokasi',
                    'type'        => 'checkbox',
                    'id'          => 's_aktif',
                    'name'        => 's_aktif',
                    'value'       => true,
                    'class'       => '',
            ),
        );
    }
    
    public function submit_rak() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate_rak($id,$stat) == TRUE){
            $res = $this->m_lks_qry->submit_rak();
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
    
    private function validate_rak($id,$stat) {
        if(!empty($id) && !empty($stat)){
            return true;
        }
        $config = array(
            array(
                    'field' => 'nm',
                    'label' => 'Nama Lokasi',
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
    // End:: Master Data Rak
}
