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
 * Description of M_brg
 *
 * @author adi
 */
class M_brg extends MY_Controller {
    protected $data = '';
    protected $val = '';
    public function __construct()
    {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            
            'submit' => site_url('m_brg/submit'),
            'form' => site_url('m_brg/form'),
            'reload' => site_url('m_brg'),
        );
        $this->load->model('m_brg_qry');
        
        $rak_id = $this->m_brg_qry->get_m_rak();
        $this->data['rak_id'][""] = "-- Pilih Rak --";
        foreach ($rak_id as $value) {
            $this->data["rak_id"][$value["id"]] = $value["nm"];
        }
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
    
    public function form_upload_excel() {
        $this->_init_add();
        echo $this->load->view('form_upload_excel',$this->data,false);
    }
    
    public function json_dgview() {
        $columns = array( 'id', 'id','kd', 'nm', 'stk_min', 'kd_sat', 'nm_ktg', 'nm_jns', 'konversi');
        $table = " (SELECT id
                        , jns_id
                        , ktg_id
                        , sat_id
                        , kd
                        , nm
                        , stk_min
                        , des
                        , s_aktif
                        , nm_ktg
                        , kd_sat
                        , nm_jns
                        , konversi
                        FROM farma.vw_m_brg
                    ) m_brg ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function submit() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate($id,$stat) == TRUE){
            $res = $this->m_brg_qry->submit();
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
    
    public function submit_excel() {
        $res = $this->m_brg_qry->submit_excel();
        echo $res;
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
                    'autocomplete' => 'off',
            ),
            'jns_id'=> array(
                    'attr'        => array(
                        'id'    => 'jns_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => set_value('jns_id'),
                    'name'     => 'jns_id',
                    'placeholder' => 'Jenis Barang',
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
            'sat_id'=> array(
                    'attr'        => array(
                        'id'    => 'sat_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => set_value('sat_id'),
                    'name'     => 'sat_id',
                    'placeholder' => 'Satuan Terkecil',
            ),
           'kd'=> array(
                    'placeholder' => 'Kode',
                    'id'          => 'kd',
                    'name'        => 'kd',
                    'value'       => set_value('kd'),
                    'class'       => 'form-control form-control-sm ',
                    'maxlength'  => '4',
                    'autofocus'   => '',
                    'autocomplete' => 'off',
            ),
           'nm'=> array(
                    'placeholder' => 'Nama Barang',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       => set_value('nm'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'stk_min'=> array(
                    'placeholder' => 'Stok Minimal',
                    'id'          => 'stk_min',
                    'name'        => 'stk_min',
                    'value'       => set_value('stk_min'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
           'des'=> array(
                    'placeholder' => 'Keterangan',
                    'id'          => 'des',
                    'name'        => 'des',
                    'value'       => set_value('des'),
                    'class'       => 'form-control form-control-sm ',
                    'autocomplete' => 'off',
                    'style'       => 'resize: vertical; height: 100px; min-height: 100px',
            ),
           's_aktif'=> array(
                    'placeholder' => 'Status Barang',
                    'type'        => 'checkbox',
                    'id'          => 's_aktif',
                    'name'        => 's_aktif',
                    'value'       => true,
                    'class'       => '',
            ),
            'jns'=> array(
                    'attr'        => array(
                        'id'    => 'jns',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(
                        'UM' => 'Umum',
                        'DK' => 'Dokter',
                        'RS' => 'Resep',
                    ),
                    'value'   => set_value('jns'),
                    'name'     => 'jns',
                    'placeholder' => 'Jenis Harga',
            ),
            'rak_id'=> array(
                    'attr'        => array(
                        'id'    => 'rak_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => $this->data["rak_id"],
                    'value'   => set_value('rak_id'),
                    'name'     => 'rak_id',
                    'placeholder' => 'Rak Barang',
            ),
           'file_excel'=> array(
                    'placeholder' => 'File Excel',
                    'id'          => 'file_excel',
                    'name'        => 'file_excel',
                    'value'       => set_value('file_excel'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
                    'type'      => 'file'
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
            'jns_id'=> array(
                    'attr'        => array(
                        'id'    => 'jns_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => $this->val[0]['jns_id'],
                    'name'     => 'jns_id',
                    'placeholder' => 'Jenis Barang',
            ),
            'ktg_id'=> array(
                    'attr'        => array(
                        'id'    => 'ktg_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => $this->val[0]['ktg_id'],
                    'name'     => 'ktg_id',
                    'placeholder' => 'Kategori Barang',
            ),
            'sat_id'=> array(
                    'attr'        => array(
                        'id'    => 'sat_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => $this->val[0]['sat_id'],
                    'name'     => 'sat_id',
                    'placeholder' => 'Satuan Barang',
            ),
           'kd'=> array(
                    'placeholder' => 'Kode',
                    'id'          => 'kd',
                    'name'        => 'kd',
                    'value'       => $this->val[0]['kd'],
                    'class'       => 'form-control form-control-sm ',
                    'maxlength'  => '4',
                    'autofocus'   => ''
            ),
           'nm'=> array(
                    'placeholder' => 'Nama Barang',
                    'id'          => 'nm',
                    'name'        => 'nm',
                    'value'       => $this->val[0]['nm'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
            ),
           'stk_min'=> array(
                    'placeholder' => 'Stok Minimal',
                    'id'          => 'stk_min',
                    'name'        => 'stk_min',
                    'value'       => $this->val[0]['stk_min'],
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
            ),
           'des'=> array(
                    'placeholder' => 'Keterangan',
                    'id'          => 'des',
                    'name'        => 'des',
                    'value'       => $this->val[0]['des'],
                    'class'       => 'form-control form-control-sm ',
                    'style'       => 'resize: vertical; height: 100px; min-height: 100px',
            ),
            'rak_id'=> array(
                    'attr'        => array(
                        'id'    => 'rak_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => $this->data["rak_id"],
                    'value'   => $this->val[0]['rak_id'],
                    'name'     => 'rak_id',
                    'placeholder' => 'Rak Barang',
            ),
           's_aktif'=> array(
                    'placeholder' => 'Status Barang',
                    'type'        => 'checkbox',
                    'id'          => 's_aktif',
                    'name'        => 's_aktif',
                    'value'       => $this->val[0]['s_aktif'],
                    'class'       => '',
            ),
        );
    }
    
    private function _check_id($id){
        if(empty($id)){
            return false;
        }
        
        $this->val= $this->m_brg_qry->select_data($id);
        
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
                    'field' => 'kd',
                    'label' => 'Kode',
                    'rules' => 'integer|max_length[15]',
                ),
            array(
                    'field' => 'nm',
                    'label' => 'Nama Barang',
                    'rules' => 'required|max_length[100]',
                ),
            array(
                    'field' => 'stk_min',
                    'label' => 'Stok Minimal',
                    'rules' => 'required|integer|max_length[4]',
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
    
    
    
    // Begin:: Master Data Satuan    
    public function json_dgview_satuan() {
        $brg_id = $this->input->post('brg_id');
        $columns = array( 'id', 'ket', 'kd', 'jml','kd_asl','brg_id','sat_id','sat_asl', );
        $table = " (
                SELECT trn_sat_brg.id
                        , m_sat.kd
                        , trn_sat_brg.jml
                        , m_sat_asl.kd  AS kd_asl
                        , trn_sat_brg.brg_id
                        , trn_sat_brg.sat_id
                        , trn_sat_brg.sat_asl
                        , '1 ' || m_sat.kd || ' = ' || trn_sat_brg.jml || ' ' || m_sat_asl.kd AS ket
                  FROM farma.trn_sat_brg
                JOIN farma.m_brg ON m_brg.id = trn_sat_brg.brg_id
                JOIN farma.m_sat ON m_sat.id = trn_sat_brg.sat_id
                JOIN farma.m_sat AS m_sat_asl ON m_sat_asl.id = trn_sat_brg.sat_asl
                WHERE trn_sat_brg.brg_id = '".intval($brg_id)."'
                    
                ) as trn_sat_brg ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function form_satuan() {
        $brg_id = $this->input->get('id');
        $this->val = $this->m_brg_qry->select_detail_barang($brg_id);
        $this->data['satuan'] = $this->val;
        $this->_init_add_satuan();
        echo $this->load->view('form_satuan',$this->data,false);
    }
    
    private function _init_add_satuan(){
        $this->data['form'] = array(
           'id'=> array(
                    'type'        => 'hidden',
                    'placeholder' => 'ID',
                    'id'          => 'id',
                    'name'        => 'id',
                    'value'       => set_value('id'),
                    'class'       => 'form-control form-control-sm ',
            ),
           'brg_id'=> array(
                    'type'        => 'hidden',
                    'placeholder' => 'ID',
                    'id'          => 'brg_id',
                    'name'        => 'brg_id',
                    'value'       => $this->val[0]['id'],
                    'class'       => 'form-control form-control-sm ',
            ),
           'sat_asl'=> array(
                    'type'        => 'hidden',
                    'placeholder' => 'ID',
                    'id'          => 'sat_asl',
                    'name'        => 'sat_asl',
                    'value'       => $this->val[0]['sat_id'],
                    'class'       => 'form-control form-control-sm ',
            ),
           'jml'=> array(
                    'placeholder' => 'Jumlah',
                    'id'          => 'jml',
                    'name'        => 'jml',
                    'value'       => set_value('jml'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
            'sat_id'=> array(
                    'attr'        => array(
                        'id'    => 'sat_id',
                        'class' => 'form-control form-control-sm ',
                    ),
                    'data'     => array(),
                    'value'   => set_value('sat_id'),
                    'name'     => 'sat_id',
                    'placeholder' => 'Satuan Per Barang',
            ),
        );
    }
    
    public function submit_satuan() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate_satuan($id,$stat) == TRUE){
            $res = $this->m_brg_qry->submit_satuan();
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
    
    private function validate_satuan($id,$stat) {
        if(!empty($id) && !empty($stat)){
            return true;
        }
        $config = array(
            array(
                    'field' => 'jml',
                    'label' => 'Jumlah Barang',
                    'rules' => 'required|integer|max_length[45]',
                ),
            array(
                    'field' => 'sat_id',
                    'label' => 'Satuan',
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
    // End:: Master Data Satuan
}
