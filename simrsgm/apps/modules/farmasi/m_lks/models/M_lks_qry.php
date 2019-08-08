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
 * Description of M_lks_qry
 *
 * @author adi
 */
class M_lks_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function select_data($param) {
        $this->db->where('id', $param);
        $query = $this->db->get('farma.m_lks');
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
                    $array['kd'] = $this->get_kode();
                }
                $resl = $this->db->insert('farma.m_lks', $array);
                
                $insert_id = $this->db->insert_id();
                $detail_rak = array(
                    'lks_id' => $insert_id,
                    'kd' =>  $this->get_kode_rak($insert_id),
                    'nm' => 'Umum',
                    'ket' => 'Rak Umum',
                );
                $this->db->insert('farma.m_rak', $detail_rak);
                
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
                $resl = $this->db->update('farma.m_lks', $array);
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
                $resl = $this->db->delete('farma.m_lks');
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
                    $resl = $this->db->delete('farma.m_lks');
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
        $query = $this->db->get("farma.m_lks");
        $jml = $query->num_rows();
        if ($jml>0) {
            $kode_final = "";
            $no = 1;
            for ($x = 0; $x <= $jml; $x++) {
                // Melakukan cek kode secara berurutan apakah ada kode yang kosong atau tidak
                $kode_final = str_pad($no, 3, "0", STR_PAD_LEFT);
                $rows = $this->db->get_where("farma.m_lks", array('kd' => $kode_final))->num_rows();
                if ($rows == 0) {
                    // Jika ada kode akun yang belum dipake maka akan dikembalikan sebagai result
                    return $kode_final;
                }
                $no++;
            }
            return str_pad($no, 3, "0", STR_PAD_LEFT);
        } else {
            return "001";
        }
    }
    
    public function submit_rak() {
        try {
            $array = $this->input->post();
            if (empty($array['id'])) {
                if ($this->rbac->module_access('add') === false) {
                    throw new Exception('Anda tidak berhak menambah data');
                }
                unset($array['id']);
                if($array['kd']===""){
                    $array['kd'] = $this->get_kode_rak($array['lks_id']);
                }
                $resl = $this->db->insert('farma.m_rak', $array);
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
                if($array['kd']===""){
                    $array['kd'] = $this->get_kode_rak($array['lks_id']);
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->update('farma.m_rak', $array);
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
                $resl = $this->db->delete('farma.m_rak');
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
                    $resl = $this->db->delete('farma.m_rak');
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
    
    private function get_kode_rak($lks_id) {
        // Start:: Mendapatkan kode lokasi
        $qry_lks = $this->db->get_where("farma.m_lks", array("id" => $lks_id));
           
        $kd_awal = $qry_lks->row();
        // End:: Mendapatkan Kode lokasi
        
        $query = $this->db->get_where("farma.m_rak", array("lks_id" => $lks_id));
        $jml = $query->num_rows();
        if ($jml>0) {
            $kode_final = "";
            $no = 1;
            for ($x = 0; $x <= $jml; $x++) {
                // Melakukan cek kode secara berurutan apakah ada kode yang kosong atau tidak
                $kode_final = $kd_awal->kd . str_pad($no, 4, "0", STR_PAD_LEFT);
                $rows = $this->db->get_where("farma.m_rak", array('kd' => $kode_final))->num_rows();
                if ($rows == 0) {
                    // Jika ada kode akun yang belum dipake maka akan dikembalikan sebagai result
                    return $kode_final;
                }
                $no++;
            }
            return $kd_awal->kd . str_pad($no, 4, "0", STR_PAD_LEFT);
        } else {
            return $kd_awal->kd . "0001";
        }
    }
    
    public function select_data_rak($param) {
        $this->db->where('id', $param);
        $query = $this->db->get('farma.m_rak');
        return $query->result_array();
    }

}
