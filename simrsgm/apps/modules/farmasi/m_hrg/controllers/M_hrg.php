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
 * Description of M_hrg
 *
 * @author adi
 */
class M_hrg extends MY_Controller {
    protected $data = '';
    protected $val = '';
    protected $lks_id = '1';
    protected $hrg_beli_bersih = '0';
    public function __construct()
    {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            
            'submit' => site_url('m_hrg/submit'),
            'form' => site_url('m_hrg/form'),
            'reload' => site_url('m_hrg'),
        );
        $this->load->model('m_hrg_qry');
    }
    
    public function index(){
        $this->load->view('index', $this->data, false);
    }
    
    public function json_dgview() {
        $columns = array( 'id', 'kd', 'nm', 'stk_min', 'kd_sat', 'nm_ktg', 'nm_jns', );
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
                        FROM farma.vw_m_brg
                    ) m_hrg ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    
    // Begin:: Master Data Satuan    
    public function json_dgview_harga() {
        $brg_id = $this->input->post('brg_id');
        $columns = array( 'id', 'jns', 'ps_hrg', 'hrg_sbp','hrg_stp','nm_jns' );
        $table = " (
                SELECT id
                , brg_id
                , jns
                , CASE 
                    WHEN jns = 'UM' THEN 'Umum'
                    WHEN jns = 'DK' THEN 'Dokter'
                    WHEN jns = 'RS' THEN 'Resep'
                    ELSE '-' 
                  END AS nm_jns
                , ps_hrg
                , hrg_sbp
                , is_act
                , tgl_upd
                , lks_id
                , hrg_stp
                  FROM farma.m_hrg
                WHERE m_hrg.brg_id = '".intval($brg_id)."'
                    AND m_hrg.lks_id = '".intval($this->lks_id)."'
                ) as trn_sat_brg ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function form_harga() {
        $brg_id = $this->input->get('id');
        $this->val = $this->m_hrg_qry->select_detail_barang($brg_id);
        $this->hrg_beli_bersih = $this->m_hrg_qry->get_harga_beli_akhir($brg_id);
        $this->_init_add_harga();
        echo $this->load->view('form_harga',$this->data,false);
    }
    
    private function _init_add_harga(){
        $this->data['form'] = array(
           'id'=> array(
                    'type'        => 'hidden',
                    'placeholder' => 'ID',
                    'id'          => 'id',
                    'name'        => 'id',
                    'value'       => set_value('id'),
                    'class'       => 'form-control form-control-sm ',
            ),
           'hrg_beli_akhir'=> array(
                    'placeholder' => ($this->hrg_beli_bersih===false) ? 'Harga Pembelian Terakhir' : 'Harga Pembelian Terakhir / ' . $this->hrg_beli_bersih->kd_sat,
                    'id'          => 'hrg_beli_akhir',
                    'name'        => '',
                    'value'       => ($this->hrg_beli_bersih===false) ? '0' : number_format($this->hrg_beli_bersih->hrg_sat_bersih, 0, ',', '.'),
                    'class'       => 'form-control form-control-sm ',
                    'readonly'   => '',
            ),
           'brg_id'=> array(
                    'type'        => 'hidden',
                    'placeholder' => 'ID',
                    'id'          => 'brg_id',
                    'name'        => 'brg_id',
                    'value'       => $this->val[0]['id'],
                    'class'       => 'form-control form-control-sm ',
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
           'ps_hrg'=> array(
                    'placeholder' => 'Markup Harga (%)',
                    'id'          => 'ps_hrg',
                    'name'        => 'ps_hrg',
                    'value'       => set_value('ps_hrg'),
                    'class'       => 'form-control form-control-sm ',
            ),
           'rp_hrg'=> array(
                    'placeholder' => 'Markup Harga (Rp)',
                    'id'          => 'rp_hrg',
                    'name'        => '',
                    'value'       => set_value('rp_hrg'),
                    'class'       => 'form-control form-control-sm ',
                    'readonly'   => '',
            ),
           'tax_hrg'=> array(
                    'placeholder' => 'PPn (%)',
                    'id'          => 'tax_hrg',
                    'name'        => 'tax_hrg',
                    'value'       => '0',
                    'class'       => 'form-control form-control-sm ',
            ),
           'rptax_hrg'=> array(
                    'placeholder' => 'PPn (Rp)',
                    'id'          => 'rptax_hrg',
                    'name'        => '',
                    'value'       => set_value('rptax_hrg'),
                    'class'       => 'form-control form-control-sm ',
                    'readonly'   => '',
            ),
           'hrg_sbp'=> array(
                    'placeholder' => 'Harga Jual Sebelum Pembulatan',
                    'id'          => 'hrg_sbp',
                    'name'        => 'hrg_sbp',
                    'value'       => set_value('hrg_sbp'),
                    'class'       => 'form-control form-control-sm ',
                    'required'    => '',
                    'autocomplete' => 'off',
                    'readonly'   => '',
            ),
           'hrg_stp'=> array(
                    'placeholder' => 'Harga Jual Setelah Pembulatan',
                    'id'          => 'hrg_stp',
                    'name'        => 'hrg_stp',
                    'value'       => set_value('hrg_stp'),
                    'class'       => 'form-control form-control-sm money',
                    'required'    => '',
                    'autocomplete' => 'off',
            ),
        );
    }
    
    public function submit_harga() {  
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        
        if($this->validate_harga($id,$stat) == TRUE){
            $res = $this->m_hrg_qry->submit_harga();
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
    
    private function validate_harga($id,$stat) {
        if(!empty($id) && !empty($stat)){
            return true;
        }
        $config = array(
            array(
                    'field' => 'brg_id',
                    'label' => 'ID Barang',
                    'rules' => 'required|integer|max_length[45]',
                ),
            array(
                    'field' => 'jns',
                    'label' => 'Jenis Harga',
                    'rules' => 'required|max_length[2]',
                ),
            array(
                    'field' => 'brg_id',
                    'label' => 'ID Barang',
                    'rules' => 'required|integer|max_length[45]',
                ),
            array(
                    'field' => 'ps_hrg',
                    'label' => 'Markup (%)',
                    'rules' => 'required|max_length[5]',
                ),
            array(
                    'field' => 'hrg_sbp',
                    'label' => 'Harga Jual Sebelum Pembulatan',
                    'rules' => 'required|integer|max_length[45]',
                ),
            array(
                    'field' => 'hrg_stp',
                    'label' => 'Harga Jual Setelah Pembulatan',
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
