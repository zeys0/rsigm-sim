<?php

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
 * Description of Trn_deposit_qry
 *
 * @author adi
 */
class Trn_deposit_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }
    
    public function select_data($param) {
        $this->db->where('id', $param);
        $query = $this->db->get('rs.m_peg');
        return $query->result_array();
    }
    
    public function edit_data() {
        $id = $this->input->post("id");
        $this->db->where("id", $id);
        $query = $this->db->get("sia.trn_deposit_log");
        return $query->result_array();
    }    
    
    public function select_bukti_bayar($param) {
        $str = "SELECT trn_deposit.tgl_trn
                , m_peg.kd AS kd_peg
                , upper(m_peg.nm) AS nm_peg
                , trn_deposit.kd AS kd_tran
                , trn_deposit.tgl_add
                , trn_deposit.ket
                , trn_deposit.item_kd
                , trn_deposit.item_nm
                , trn_deposit.sub_ttl
                , trn_deposit.user_id
                FROM sia.trn_deposit
                JOIN rs.m_peg ON m_peg.id = trn_deposit.peg_id
                WHERE trn_deposit.s_aktif = '1'
                AND trn_deposit.id = {$param}";
        $query = $this->db->query($str);
        return $query->result_array();
    }
    
    public function submit() {
        try {
            $array = $this->input->post();
            
            $id = "";
            if (empty($array['id'])) {
                if ($this->rbac->module_access('add') === false) {
                    throw new Exception('Anda tidak berhak menambah data');
                }
                unset($array['id']);
                $data = array(
                    'peg_id' => $array['peg_id'],
                    'kd' => $array['kd'],
                    'ket' => $array['ket'],
                    'item_kd' => $array['item_kd'],
                    'sub_ttl' => $array['sub_ttl'],
                    'item_nm' => $array['item_nm'],  
                    'tgl_trn' => date('Y-m-d H:i:s'),   
                    'tgl_add' => date('Y-m-d H:i:s'),   
                    's_aktif' => '1',   
                    'user_id' => $this->session->userdata('userid'),            
                );
                
                if($data['kd']===""){
                    $data['kd'] = $this->generate_code_bill();
                }
                
                $resl = $this->db->insert("sia.trn_deposit", $data);
                $id = $this->db->insert_id();
                
                $this->submit_deposit_log($data);
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan" ;
                    $this->state = "1";
                }
            } 
            elseif (!empty($array['id']) && empty($array['stat'])) {
                if ($this->rbac->module_access('edit') === false) {
                    throw new Exception('Anda tidak berhak mengedit data');
                }
                $data = array(
                    'peg_id' => $array['peg_id'],
                    'kd' => $array['kd'],
                    'ket' => $array['ket'],
                    'sub_ttl' => $array['sub_ttl'],
                    'tgl_trn' => date('Y-m-d H:i:s'),   
                    's_aktif' => '1',   
                    'user_id' => $this->session->userdata('userid'),            
                );
                
                $this->db->where('id',$array['id']);
                $resl = $this->db->update("sia.trn_deposit", $data);                
                $this->submit_deposit_log($data);
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Diupdate";
                    $this->state = "1";
                }
            } 
            elseif (!empty($array['id']) && ($array['stat'] == "delete")) {
                if ($this->rbac->module_access('del') === false) {
                    throw new Exception('Anda tidak berhak menghapus data');
                }
                $this->db->set("tgl_trn", date('Y-m-d H:i:s'));
                $this->db->set("user_id", $this->session->userdata('userid'));
                $this->db->set("s_aktif", "-1");
                $this->db->set("ket", " ket || 'Alasan Hapus : ".$array['ket']."' ", false);
                $this->db->where('kd',$array['kd']);
                $resl = $this->db->update("sia.trn_deposit");                
                $this->submit_deposit_log($array, $array['stat']);
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Dihapus";
                    $this->state = "1";
                }
            } 
            else {
                $this->title = "Kesalahan";
                $this->msg = "Variabel Tidak Sesuai";
                $this->state = "0";
            }
        } catch (Exception $e) {
            $this->title = "Kesalahan";
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => $this->title,
            'msg' => $this->msg,
            'state' => $this->state,
            'id' => $id,
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }
    
    private function submit_deposit_log($array, $stat = null) {
        try {
            if($stat==="delete"){
                $this->db->set("s_aktif", '-1');
                $this->db->where("ref_kd", $array['kd']);
                $resl = $this->db->update("sia.trn_deposit_log"); 
            }else{
                $this->db->order_by("tgl_trn","desc");
                $this->db->limit(1);
                $last_saldo = $this->db->get_where("sia.trn_deposit_log"
                        , array(
                            "peg_id" => $array['peg_id'],
                            "s_aktif" => "1",
                            )
                        )->row();
                if($last_saldo){
                    // Jika saldo mahasiswa ini sudah ada maka tinggal ditambahkan dengansaldo terakhir
                    $log = $this->db->get_where("sia.trn_deposit_log"
                            , array(
                                "ref_kd" => $array['kd'],
                                "s_aktif" => "1",)
                            )->row();
                    if($log){
                        $saldo_akhir = ((float) $log->saldo - (float) $log->debet);
                        $dt = array(
                            "peg_id" => $array['peg_id'],
                            "tgl_trn" => $array['tgl_trn'],
                            "tgl_ref" => $array['tgl_trn'],
                            "ket" => $array['ket'],
                            "debet" => $array['sub_ttl'],
                            "kredit" => 0,
                            "saldo" => ((float) $array['sub_ttl'] + (float) $saldo_akhir),
                            "s_aktif" => '1',
                        );                
                        $this->db->where("ref_kd", $array['kd']);
                        $resl = $this->db->update("sia.trn_deposit_log", $dt); 
                    }else{
                        $dt = array(
                            "peg_id" => $array['peg_id'],
                            "tgl_trn" => $array['tgl_trn'],
                            "tgl_ref" => $array['tgl_trn'],
                            "ket" => $array['ket'],
                            "debet" => $array['sub_ttl'],
                            "kredit" => 0,
                            "saldo" => ((float) $array['sub_ttl'] + (float) $last_saldo->saldo),
                            "ref_kd" => $array['kd'],
                            "s_aktif" => '1',
                        );                
                        $resl = $this->db->insert("sia.trn_deposit_log", $dt);     
                    }
                }else{
                    // Jika saldo mahasiswa ini belum ada maka tinggal tambah saldo baru
                    $dt = array(
                        "peg_id" => $array['peg_id'],
                        "tgl_trn" => $array['tgl_trn'],
                        "tgl_ref" => $array['tgl_trn'],
                        "ket" => $array['ket'],
                        "debet" => $array['sub_ttl'],
                        "kredit" => 0,
                        "saldo" => ((float) $array['sub_ttl']),
                        "ref_kd" => $array['kd'],
                        "s_aktif" => '1',
                    );                
                    $resl = $this->db->insert("sia.trn_deposit_log", $dt); 
                }      
            }     
            if (!$resl) {                
                $err = $this->db->error();
                throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
            } 
        } catch (Exception $e) {
            $this->title = "Kesalahan";
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        return true;
    }
    
    private function generate_code_bill() {
        $kodejenistran = "DEP";        
        $str = "SELECT max(substring(kd,10,8)) AS urut
                    FROM sia.trn_deposit
                WHERE substring(kd,1,9) = '" . $kodejenistran.date('ymd') . "'";
        $query = $this->db->query($str);
        if ($query->num_rows() <> 0) {
            //jika kode ternyata sudah ada.      
            $data = $query->row();
            $kode = intval($data->urut) + 1;
        } else {
            //jika kode belum ada      
            $kode = 1;
        }
        $res = $kodejenistran.date('ymd') . str_pad($kode, 4, "0", STR_PAD_LEFT);
        return $res;
    }
}
