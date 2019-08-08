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
 * Description of M_radiografis_qry
 *
 * @author adi
 */
class M_radiografis_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function select_data($param) {
        $this->db->where('id', $param);
        $query = $this->db->get('rs.m_radiografis');
        return $query->result_array();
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
                    $array['kd'] = $this->get_kode($array['nm']);
                }
                $resl = $this->db->insert('rs.m_radiografis', $array);
                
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
                    $array['kd'] = $this->get_kode($array['nm']);
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->update('rs.m_radiografis', $array);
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
                $resl = $this->db->delete('rs.m_radiografis');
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
                    $resl = $this->db->delete('rs.m_radiografis');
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
    
    private function get_kode($nm) {  
        $kd = substr($nm, 0, 1);
        $str = "SELECT max(substring(kd,3,5)) AS urut
                    FROM rs.m_radiografis
                WHERE lower(substring(kd,1,1)) = '" . strtolower($kd) . "'";
        $query = $this->db->query($str);
        if ($query->num_rows() <> 0) {
            //jika kode ternyata sudah ada.      
            $data = $query->row();
            $kode = intval($data->urut) + 1;
        } else {
            //jika kode belum ada      
            $kode = 1;
        }
        $res = strtoupper($kd). "-" . str_pad($kode, 3, "0", STR_PAD_LEFT);
        return $res;
    }
    
    public function submit_tarif() {
        try {
            $array = $this->input->post();
            unset($array['total_cost']);
            $array['tgl_add'] = date("Y-m-d H:i:s");
            $array['user_id'] = $this->session->userdata('userid');
            if (empty($array['id'])) {
                if ($this->rbac->module_access('add') === false) {
                    throw new Exception('Anda tidak berhak menambah data');
                }
                unset($array['id']);
                $resl = $this->db->insert('rs.m_tarif_radiografis', $array);
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && empty($array['stat'])) {
                if ($this->rbac->module_access('edit') === false) {
                    throw new Exception('Anda tidak berhak mengedit data');
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->update('rs.m_tarif_radiografis', $array);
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
                $resl = $this->db->delete('rs.m_tarif_radiografis');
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
                    $resl = $this->db->delete('rs.m_tarif_radiografis');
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
    
    public function select_data_tarif($param) {
        $this->db->where('id', $param);
        $query = $this->db->get('rs.m_tarif_radiografis');
        return $query->result_array();
    }

}
