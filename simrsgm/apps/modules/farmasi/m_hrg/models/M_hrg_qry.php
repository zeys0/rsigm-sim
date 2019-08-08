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
 * Description of M_hrg_qry
 *
 * @author adi
 */
class M_hrg_qry extends CI_Model {

    protected $lks_id = '1';

    public function __construct() {
        parent::__construct();
    }

    public function get_harga_beli_akhir($param) {
        // Mendapatkan harga beli bersih (Setelah diskon dan pajak) terakhir
        $this->db->select(" (CASE WHEN trn_sat.kd IS NULL THEN m_sat.kd ELSE trn_sat.kd END) AS kd_sat"
                . ", (trn_dt.sub_ttl / (trn_dt.qty * CASE WHEN trn_sat_brg.jml IS NULL THEN 1 ELSE trn_sat_brg.jml END)) AS hrg_sat_bersih");
        $this->db->join("farma.trn_hd", "trn_dt.trn_hd_id = trn_hd.id");
        $this->db->join("farma.trn_sat_brg", "trn_sat_brg.sat_id = trn_dt.sat_id AND trn_sat_brg.brg_id = trn_dt.brg_id", "LEFT");
        $this->db->join("farma.m_sat AS trn_sat", "trn_sat_brg.sat_asl = trn_sat.id", "LEFT");
        $this->db->join("farma.m_sat", "trn_dt.sat_id = m_sat.id", "LEFT");
        $this->db->where("trn_hd.jns", "100");
        $this->db->where("trn_hd.s_aktif", "1");
        $this->db->where("trn_hd.trm_id", $this->lks_id);
        $this->db->where("trn_dt.brg_id", $param);
        $this->db->order_by("trn_hd.tgl_trn", "desc");
        $this->db->order_by("trn_dt.trn_hd_id", "desc");
        $this->db->limit("1");
        $qry = $this->db->get("farma.trn_dt");
        if($qry->num_rows()>0){
            $res =  $qry->row();
            return $res;
        }else{
            return false;
        }
    }
    
    public function select_detail_barang($param) {
        $this->db->select("m_brg.id, m_brg.kd, m_brg.nm, m_brg.sat_id");
        $this->db->where('m_brg.id', $param);
        $query = $this->db->get('farma.m_brg');
        return $query->result_array();
    }

    public function submit_harga() {
        try {
            $array = $this->input->post();
            $array['tgl_upd'] = date('Y-m-d H:i:s');
            $array['lks_id'] = $this->lks_id;
            if(!$array['tax_hrg']){
                unset($array['tax_hrg']);
            }
            if (empty($array['id'])) {
                if ($this->rbac->module_access('add') === false) {
                    throw new Exception('Anda tidak berhak menambah data');
                }
                unset($array['id']);
                $resl = $this->db->insert('farma.m_hrg', $array);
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
                $resl = $this->db->update('farma.m_hrg', $array);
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
                $resl = $this->db->delete('farma.m_hrg');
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
                    $resl = $this->db->delete('farma.m_hrg');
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

}
