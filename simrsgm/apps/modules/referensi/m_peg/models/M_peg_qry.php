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
 * Description of M_peg_qry
 *
 * @author adi
 */
class M_peg_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function get_peg_trp() {
        $this->db->where('s_aktif', "t");
        $this->db->order_by("kd");
        $query = $this->db->get('rs.m_trp_gigi');
        return $query->result_array();
    }
    
    public function get_selected_peg_trp($id) {
        $this->db->where('peg_id', $id);
        $query = $this->db->get('rs.trn_peg_trp');
        return $query->result_array();
    }    
    
    public function select_data($param) {
        $this->db->where('id', $param);
        $query = $this->db->get('rs.m_peg');
        return $query->result_array();
    }
    
    public function ref_mstgroup() {
        $this->db->order_by('name','ASC');
        $query = $this->db->get('rbac.groups');
        return $query->result_array();
    }

    public function submit_peg_trp() {
        try {
            $array = $this->input->post();
            $data_array = array();
            if (!empty($array['peg_id'])) {
                $this->db->trans_begin();
                
                $this->db->delete('rs.trn_peg_trp', array('peg_id' => $array['peg_id']));

                if (is_array($array['trp_gigi_id'])) {
                    foreach ($array['trp_gigi_id'] as $value) {
                        if (empty($value)) {
                            throw new Exception("Data Terapi Tidak Boleh Kosong");
                        }
                        $data_array[] = array(
                            'peg_id' => $array['peg_id'],
                            'trp_gigi_id' => $value,
                            'tgl_add' => date("Y-m-d H:i:s"),
                            'user_id' => $this->session->userdata('userid'),
                        );
                    }
                    //var_dump($data_array);
                    $res = $this->db->insert_batch('rs.trn_peg_trp', $data_array);
                } else {
                    //var_dump($array);
                    if (empty($array['trp_gigi_id'])) {
                        throw new Exception("Data Terapi Tidak Boleh Kosong");
                    }
                    $array['tgl_add'] = date("Y-m-d H:i:s");
                    $array['user_id'] = $this->session->userdata('userid');
                    $res = $this->db->insert('rs.trn_peg_trp', $array);
                }
                if (!$res) {
                    $this->db->trans_rollback();
                    $err = $this->db->error();
                    throw new Exception(" Error : " . $this->apps->err_code($err['message']));
                } else {
                    $this->db->trans_commit();
                    $this->title = "Berhasil";
                    $this->msg = "Data Tersimpan";
                    $this->state = "1";
                }
            } else {
                throw new Exception("Variabel tidak sesuai");
            }
        } catch (Exception $e) {
            $this->title = "Kesalahan";
            $this->db->trans_rollback();
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => $this->title,
            'msg' => $this->msg,
            'state' => $this->state,
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }
    
    public function submit() {
        try {
            $array = $this->input->post();
            if (empty($array['id'])) {
                if ($this->rbac->module_access('add') === false) {
                    throw new Exception('Anda tidak berhak menambah data');
                }
                unset($array['id']);
                if($array['kd']===""){
                    $array['kd'] = $this->get_kode();
                }
                
                $additional_data = array(
                                        'full_name' => $array['nm'],
                                        );
                
                $group = array($array['group_id']); // Sets user to admin.
                $id = $this->ion_auth->register($array['kd'], $array['kd'], $array['email'], $additional_data, $group); 
                unset($array['email']);
                unset($array['group_id']);
                $array['ref_id'] = $id;
                $resl = $this->db->insert('rs.m_peg', $array);
                
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan";
                    $this->state = "1";
                }
            } 
            elseif (!empty($array['id']) && empty($array['stat'])) {
                if ($this->rbac->module_access('edit') === false) {
                    throw new Exception('Anda tidak berhak mengedit data');
                }
                if($array['kd']===""){
                    $array['kd'] = $this->get_kode();
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->update('rs.m_peg', $array);
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Diupdate";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && ($array['stat'] == "delete")) {
                if ($this->rbac->module_access('del') === false) {
                    throw new Exception('Anda tidak berhak menghapus data');
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->delete('rs.m_peg');
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Dihapus";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && ($array['stat'] == "deleteall")) {
                if ($this->rbac->module_access('del') === false) {
                    throw new Exception('Anda tidak berhak menghapus data');
                }
                $this->db->trans_begin();
                foreach ($array['id'] as $value) {
                    $this->db->where('id', $value);
                    $resl = $this->db->delete('rs.m_peg');
                    if (!$resl) {
                        $this->db->trans_rollback();
                        $err = $this->db->error();
                        throw new Exception($this->apps->err_code($err['message']));
                    }
                }
                $this->db->trans_commit();
                $this->title = "Berhasil";
                $this->msg = "Data Berhasil Dihapus";
                $this->state = "1";
            } else {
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
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }
    
    private function get_kode() {  
        $str = "SELECT max(substring(kd,7,8)) AS urut
                    FROM rs.m_peg
                WHERE substring(kd,1,6) = '" . date('ymd') . "'";
        $query = $this->db->query($str);
        if ($query->num_rows() <> 0) {
            //jika kode ternyata sudah ada.      
            $data = $query->row();
            $kode = intval($data->urut) + 1;
        } else {
            //jika kode belum ada      
            $kode = 1;
        }
        $res = date('ymd') . str_pad($kode, 4, "0", STR_PAD_LEFT);
        return $res;
    }

}
