<?php defined('BASEPATH') OR exit('No direct script access allowed');
/*
 * ***************************************************************
 *  Script : 
 *  Version : 
 *  Date :
 *  Author : Pudyasto Adi W.
 *  Email : mr.pudyasto@gmail.com
 *  Description : Module ini hanya untuk menampilkan data secara public seperti 
 *                  referensi provinsi, kabupaten, kecamatan, kelurahan dan lainnya
 * ***************************************************************
 */

/**
 * Description of R_data
 *
 * @author adi
 */
class R_data extends CI_Controller {
    protected $data = '';
    protected $val = '';
    
    public function __construct(){
        parent::__construct();
        $this->load->model('r_data_qry');
    }
    
    public function index(){
        $this->load->view('index', $this->data, false);
    }
    
    public function get_prov() {
        echo $this->r_data_qry->get_prov();
    }
    
    public function get_kab() {
        echo $this->r_data_qry->get_kab();
    }
    
    public function get_kec() {
        echo $this->r_data_qry->get_kec();
    }
    
    public function get_kel() {
        echo $this->r_data_qry->get_kel();
    }
    
    public function get_m_poli() {
        echo $this->r_data_qry->get_m_poli();
    }
    
    public function get_m_poli_center() {
        echo $this->r_data_qry->get_m_poli_center();
    }
    
    public function get_m_poli_dept() {
        echo $this->r_data_qry->get_m_poli_dept();
    }
    
    public function get_m_bng() {
        echo $this->r_data_qry->get_m_bng();
    }
    
    public function get_m_sisi_gigi() {
        echo $this->r_data_qry->get_m_sisi_gigi();
    }
    
    public function get_m_diag() {
        echo $this->r_data_qry->get_m_diag();
    }
    
    public function get_m_trp_gigi() {
        echo $this->r_data_qry->get_m_trp_gigi();
    }
    
    public function get_ref_perawat() {
        echo $this->r_data_qry->get_ref_perawat();
    }
    
    public function get_ref_dokter() {
        echo $this->r_data_qry->get_ref_dokter();
    }
    
    public function get_m_psn_gol() {
        echo $this->r_data_qry->get_m_psn_gol();
    }
    
    public function get_m_ktg() {
        echo $this->r_data_qry->get_m_ktg();
    }
    
    public function get_m_jns() {
        echo $this->r_data_qry->get_m_jns();
    }
    
    public function get_m_sat() {
        echo $this->r_data_qry->get_m_sat();
    }
    
    public function get_m_sat_trn() {
        echo $this->r_data_qry->get_m_sat_trn();
    }
    
    public function get_m_lks() {
        echo $this->r_data_qry->get_m_lks();
    }
    
    public function get_m_sup() {
        echo $this->r_data_qry->get_m_sup();
    }
    
    public function get_m_psn() {
        echo $this->r_data_qry->get_m_psn();
    }
    
    public function get_m_brg() {
        echo $this->r_data_qry->get_m_brg();
    }
    
    public function get_m_brg_stok() {
        echo $this->r_data_qry->get_m_brg_stok();
    }
    
    public function get_m_brg_stok_tgl() {
        echo $this->r_data_qry->get_m_brg_stok_tgl();
    }
    
    public function get_ref_jenis_hrg() {
        echo $this->r_data_qry->get_ref_jenis_hrg();
    }
    
    public function get_m_radiografis() {
        echo $this->r_data_qry->get_m_radiografis();
    }
    
    public function get_m_radiografis_poli() {
        echo $this->r_data_qry->get_m_radiografis_poli();
    }
    
    public function get_code_icd() {
        echo $this->r_data_qry->get_code_icd();
    }
    
    public function get_m_rak_trn() {
        echo $this->r_data_qry->get_m_rak_trn();
    }
}
