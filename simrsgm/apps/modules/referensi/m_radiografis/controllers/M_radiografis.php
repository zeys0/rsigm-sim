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
 * Description of M_radiografis
 *
 * @author adi
 */
class M_radiografis extends MY_Controller {
    protected $data = '';
    protected $val = '';
    public function __construct()
    {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            
            'submit' => site_url('m_radiografis/submit'),
            'form' => site_url('m_radiografis/form'),
            'reload' => site_url('m_radiografis'),
        );
        $this->load->model('m_radiografis_qry');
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
        $columns = array( 'id', 'id', 'kd', 'nm', 's_aktif');
        $table = ' rs.m_radiografis ';
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function submit() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate($id,$stat) == TRUE){
            $res = $this->m_radiografis_qry->submit();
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
           's_aktif'=> array(
                    'placeholder' => 'Status Aktif',
                    'type'        => 'checkbox',
                    'id'          => 's_aktif',
                    'name'        => 's_aktif',
                    'value'       => true,
                    'data-value'       => true,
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
           's_aktif'=> array(
                    'placeholder' => 'Status Aktif',
                    'type'        => 'checkbox',
                    'id'          => 's_aktif',
                    'name'        => 's_aktif',
                    'value'       => true,
                    'data-value'       => $this->val[0]['s_aktif'],
                    'class'       => '',
            ),
        );
    }
    
    private function _check_id($id){
        if(empty($id)){
            return false;
        }
        
        $this->val= $this->m_radiografis_qry->select_data($id);
        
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
                    'label' => 'Nama Teknik Radiografis',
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
    
    // Begin:: Master Data Tarif
    public function json_dgview_tarif() {
        $radiografis_id = $this->input->post('radiografis_id');
        $columns = array( 'id', 'nm', 'fix_cost', 'var_cost','total_cost','laba'
            , 'hrg_jual', 'jasmed','tarif','tarif_fix', 'jenis_hrg_id', 'radiografis_id' );
        $table = " (
                SELECT m_tarif_radiografis.id
                , ref_jenis_hrg.nm
                
                , m_tarif_radiografis.fix_cost
                , m_tarif_radiografis.var_cost
                , (m_tarif_radiografis.fix_cost + m_tarif_radiografis.var_cost) AS total_cost
                , m_tarif_radiografis.laba
                
                , m_tarif_radiografis.hrg_jual
                , m_tarif_radiografis.jasmed
                , m_tarif_radiografis.tarif
                , m_tarif_radiografis.tarif_fix
                , m_tarif_radiografis.jenis_hrg_id
                , m_tarif_radiografis.radiografis_id
                FROM rs.m_tarif_radiografis 
                    JOIN rs.m_radiografis ON m_radiografis.id = m_tarif_radiografis.radiografis_id
                    JOIN rs.ref_jenis_hrg ON ref_jenis_hrg.id = m_tarif_radiografis.jenis_hrg_id
                WHERE radiografis_id = '".intval($radiografis_id)."'
                ) as m_tarif_radiografis ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function form_tarif() {
        $this->data['radiografis_id'] = $this->input->get('id');
        $this->_init_add_tarif();
        echo $this->load->view('form_tarif',$this->data,false);
    }
    
    private function _init_add_tarif(){
        $this->data['form'] = array(
           'id'=> array(
                    'type'        => 'hidden',
                    'placeholder' => 'ID',
                    'id'          => 'id',
                    'name'        => 'id',
                    'value'       => set_value('id'),
                    'class'       => 'form-control form-control-sm ',
            ),
            'jenis_hrg_id'=> array(
                    'attr'        => array(
                        'id'    => 'jenis_hrg_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => set_value('jenis_hrg_id'),
                    'name'     => 'jenis_hrg_id',
                    'placeholder' => 'Jenis Tarif',
            ),
            'radiografis_id'=> array(
                    'attr'        => array(
                        'id'    => 'radiografis_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => set_value('radiografis_id'),
                    'name'     => 'radiografis_id',
                    'placeholder' => 'Nama Radiografis',
            ),
           'fix_cost'=> array(
                    'placeholder' => 'Fixed Cost',
                    'id'          => 'fix_cost',
                    'name'        => 'fix_cost',
                    'value'       => 0,
                    'class'       => 'form-control form-control-sm money',
                    'autocomplete' => 'off',
            ),
           'var_cost'=> array(
                    'placeholder' => 'Variable Cost',
                    'id'          => 'var_cost',
                    'name'        => 'var_cost',
                    'value'       => 0,
                    'class'       => 'form-control form-control-sm money',
                    'autocomplete' => 'off',
            ),
           'laba'=> array(
                    'placeholder' => 'Laba',
                    'id'          => 'laba',
                    'name'        => 'laba',
                    'value'       => 0,
                    'class'       => 'form-control form-control-sm money',
                    'autocomplete' => 'off',
            ),
           'total_cost'=> array(
                    'placeholder' => 'Total Cost',
                    'id'          => 'total_cost',
                    'name'        => 'total_cost',
                    'value'       => 0,
                    'class'       => 'form-control form-control-sm money',
                    'autocomplete' => 'off',
                    'readonly'  => '',
            ),
           'hrg_jual'=> array(
                    'placeholder' => 'Harga Jual (RS)',
                    'id'          => 'hrg_jual',
                    'name'        => 'hrg_jual',
                    'value'       => 0,
                    'class'       => 'form-control form-control-sm money',
                    'autocomplete' => 'off',
            ),
           'jasmed'=> array(
                    'placeholder' => 'Jasa Medis (Interpretasi)',
                    'id'          => 'jasmed',
                    'name'        => 'jasmed',
                    'value'       => 0,
                    'class'       => 'form-control form-control-sm money',
                    'autocomplete' => 'off',
            ),
           'tarif'=> array(
                    'placeholder' => 'Tarif',
                    'id'          => 'tarif',
                    'name'        => 'tarif',
                    'value'       => 0,
                    'class'       => 'form-control form-control-sm money',
                    'autocomplete' => 'off',
                    'readonly'  => '',
            ),
           'tarif_fix'=> array(
                    'placeholder' => 'Pembulatan',
                    'id'          => 'tarif_fix',
                    'name'        => 'tarif_fix',
                    'value'       => 0,
                    'class'       => 'form-control form-control-sm money',
                    'autocomplete' => 'off',
            ),
        );
    }
    
    public function submit_tarif() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate_tarif($id,$stat) == TRUE){
            $res = $this->m_radiografis_qry->submit_tarif();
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
    
    private function validate_tarif($id,$stat) {
        if(!empty($id) && !empty($stat)){
            return true;
        }
        $config = array(
            array(
                    'field' => 'jenis_hrg_id',
                    'label' => 'Nama Terapi',
                    'rules' => 'required|max_length[45]',
                ),
            array(
                    'field' => 'radiografis_id',
                    'label' => 'Nama Poli',
                    'rules' => 'required|max_length[45]',
                ),
            array(
                    'field' => 'tarif_fix',
                    'label' => 'Tarif Pembulatan',
                    'rules' => 'required|integer|max_length[45]',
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
    // End:: Master Data Tarif
}
