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
 * Description of Trn_poli_sp_qry
 *
 * @author adi
 */
class Trn_poli_sp_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }
    
    public function get_ref_adl() {
        $this->db->order_by('urut','asc');
        $query = $this->db->get('rs.ref_adl');
        return $query->result_array();
    }
    
    public function get_ref_res_jatuh() {
        $this->db->order_by('urut','asc');
        $query = $this->db->get('rs.ref_res_jatuh');
        return $query->result_array();
    }
    
    public function get_ref_nyeri() {
        $this->db->select('nm');
        $this->db->order_by('urut','asc');
        $query = $this->db->get('rs.ref_skl_nyeri');
        return $query->result_array();
    }
    
    public function get_ref_skala_nyeri() {
        $this->db->order_by('urut','asc');
        $query = $this->db->get('rs.ref_skl_nyeri');
        return $query->result_array();
    }
    
    public function get_ref_edukasi() {
        $this->db->order_by('urut','asc');
        $query = $this->db->get('rs.ref_edukasi');
        return $query->result_array();
    }
    
    public function get_ref_p_nutrisi() {
        $this->db->order_by('urut','asc');
        $query = $this->db->get('rs.ref_p_nutrisi');
        return $query->result_array();
    }
    
    public function get_ref_perawat() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('m_peg.id', (int) $id);
        } else {
            $this->db->where("LOWER(m_peg.nm) like '%" . strtolower($q) . "%'");
        }
        
        $this->db->order_by("case
                                when LOWER(m_peg.nm) like '" . strtolower($q) . "' then 1
                                when LOWER(m_peg.nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(m_peg.nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->select("m_peg.id, m_peg.nm");
        $this->db->join("rbac.users", "users.id = m_peg.ref_id");
        $this->db->join("rbac.users_groups", "users_groups.user_id = users.id");
        $this->db->join("rbac.groups", "users_groups.group_id = groups.id");
        $this->db->where("users_groups.group_id <>", "1");
        $this->db->where("users_groups.group_id <>", "2");
        $this->db->where("m_peg.del", "false");
        $this->db->where("users.username !~ '[0-9]'");
        $this->db->order_by("m_peg.nm","asc");
        $query = $this->db->get("rs.m_peg");
        
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
                );
            }
            $data = array(
                'total_count' => $query->num_rows(),
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        } else {
            $d_arr[] = array(
                'id' => '',
                'text' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_trn_odon_awal() {
        $psn_id = $this->input->post('psn_id');
        $this->db->select("trn_odon_awal.id"
                . ", trn_odon_awal.psn_id"
                . ", trn_odon_awal.elemen_gigi"
                . ", trn_odon_awal.sisi_gigi"
                . ", trn_odon_awal.diag_id"
                . ", trn_odon_awal.trp_gigi_id"
                . ", trn_odon_awal.tgl_trn"
                . ", trn_odon_awal.user_id"
                . ", trn_odon_awal.posisi"
                . ", trn_odon_awal.x"
                . ", trn_odon_awal.y"
                . ", m_trp_gigi.nm AS nm_trp_gigi");
        $this->db->join("rs.m_trp_gigi", "m_trp_gigi.id = trn_odon_awal.trp_gigi_id");
        $this->db->where('psn_id', $psn_id);
        $query = $this->db->get('rs.trn_odon_awal');
        return $query->result_array();
    }
    
    public function get_trn_odon_tindak() {
        $rm_psn_id = $this->input->post('rm_psn_id');
        $psn_id = $this->input->post('psn_id');
        $id = $this->input->post('id');
        $str = "select trn_odon_awal.id
                        , trn_odon_awal.psn_id
                        , trn_odon_awal.elemen_gigi
                        , trn_odon_awal.sisi_gigi
                        , m_sisi_gigi.nm AS nm_sisi_gigi
                        , trn_odon_awal.diag_id
                        , m_diag.nm AS nm_diag
                        , trn_odon_awal.trp_gigi_id
                        , trn_odon_awal.tgl_trn
                        , trn_odon_awal.user_id
                        , trn_odon_awal.posisi
                        , trn_odon_awal.x
                        , trn_odon_awal.y
                        , m_trp_gigi.nm AS nm_trp_gigi
                        , 'awal' AS stat_odon
                from rs.trn_odon_awal
                    join rs.m_trp_gigi 
                        on m_trp_gigi.id = trn_odon_awal.trp_gigi_id
                    join rs.m_sisi_gigi
                        on m_sisi_gigi.id = trn_odon_awal.sisi_gigi
                    join rs.m_diag
                        on m_diag.id = trn_odon_awal.diag_id
                where psn_id = '".intval($psn_id)."'
                    
                union all
                
                select trn_odon_tindak.id
                        , trn_odon_tindak.psn_id
                        , trn_odon_tindak.elemen_gigi
                        , trn_odon_tindak.sisi_gigi
                        , m_sisi_gigi.nm AS nm_sisi_gigi
                        , trn_odon_tindak.diag_id
                        , m_diag.nm AS nm_diag
                        , trn_odon_tindak.trp_gigi_id
                        , trn_odon_tindak.tgl_trn
                        , trn_odon_tindak.user_id
                        , trn_odon_tindak.posisi
                        , trn_odon_tindak.x
                        , trn_odon_tindak.y
                        , m_trp_gigi.nm AS nm_trp_gigi
                        , 'periksa_sekarang' AS stat_odon
                from rs.trn_odon_tindak
                    join rs.m_trp_gigi 
                        on m_trp_gigi.id = trn_odon_tindak.trp_gigi_id
                    join rs.trn_rm_psn 
                        on trn_odon_tindak.rm_psn_id = trn_rm_psn.id
                            and trn_odon_tindak.psn_id = trn_rm_psn.psn_id
                    join rs.m_sisi_gigi
                        on m_sisi_gigi.id = trn_odon_tindak.sisi_gigi
                    join rs.m_diag
                        on m_diag.id = trn_odon_tindak.diag_id
                where trn_odon_tindak.psn_id = '".intval($psn_id)."'
                    and trn_odon_tindak.rm_psn_id ='".intval($rm_psn_id)."'";
        /*
         *
                select trn_odon_tindak.id
                        , trn_odon_tindak.psn_id
                        , trn_odon_tindak.elemen_gigi
                        , trn_odon_tindak.sisi_gigi
                        , m_sisi_gigi.nm AS nm_sisi_gigi
                        , trn_odon_tindak.diag_id
                        , m_diag.nm AS nm_diag
                        , trn_odon_tindak.trp_gigi_id
                        , trn_odon_tindak.tgl_trn
                        , trn_odon_tindak.user_id
                        , trn_odon_tindak.posisi
                        , trn_odon_tindak.x
                        , trn_odon_tindak.y
                        , m_trp_gigi.nm AS nm_trp_gigi
                        , 'periksa_sebelum' AS stat_odon
                from rs.trn_odon_tindak
                    join rs.m_trp_gigi 
                        on m_trp_gigi.id = trn_odon_tindak.trp_gigi_id
                    join rs.trn_rm_psn 
                        on trn_odon_tindak.rm_psn_id = trn_rm_psn.id
                            and trn_odon_tindak.psn_id = trn_rm_psn.psn_id
                    join rs.m_sisi_gigi
                        on m_sisi_gigi.id = trn_odon_tindak.sisi_gigi
                    join rs.m_diag
                        on m_diag.id = trn_odon_tindak.diag_id
                where trn_odon_tindak.psn_id = '".intval($psn_id)."'
                    and trn_odon_tindak.rm_psn_id < '".intval($rm_psn_id)."'  
                        
                union all 
         */
        $query = $this->db->query($str);
//        echo $str;
        return $query->result_array();
    }
    
    public function get_table_odon_tindak() {
        $rm_psn_id = $this->input->post('rm_psn_id');
        $psn_id = $this->input->post('psn_id');
        $this->db->select("trn_odon_tindak.id"
                . ", trn_odon_tindak.psn_id"
                . ", trn_odon_tindak.elemen_gigi"
                . ", trn_odon_tindak.sisi_gigi"
                . ", m_sisi_gigi.nm AS nm_sisi_gigi"
                . ", trn_odon_tindak.diag_id"
                . ", m_diag.nm AS nm_diag"
                . ", trn_odon_tindak.trp_gigi_id"
                . ", trn_odon_tindak.tgl_trn"
                . ", trn_odon_tindak.user_id"
                . ", trn_odon_tindak.posisi"
                . ", trn_odon_tindak.x"
                . ", trn_odon_tindak.y"
                . ", m_trp_gigi.nm AS nm_trp_gigi");
        $this->db->join("rs.m_trp_gigi", "m_trp_gigi.id = trn_odon_tindak.trp_gigi_id");
        $this->db->join("rs.m_sisi_gigi", "m_sisi_gigi.id = trn_odon_tindak.sisi_gigi");
        $this->db->join("rs.m_diag", "m_diag.id = trn_odon_tindak.diag_id");
        $this->db->where('rm_psn_id', intval($rm_psn_id));
        $this->db->where('psn_id', intval($psn_id));
        $query = $this->db->get('rs.trn_odon_tindak');
        return $query->result_array();
    }
    
    public function select_data($id) {        
        $this->db->where("id", $id);
        $this->db->set("stat", "2");
        $this->db->update("rs.trn_daftar");
        
        $this->db->where('id', $id);
        $this->db->select("id AS daftar_id, kd, psn_id, poli_id, bng_id, tgl_trn"
                . ", askes_id, no_askes, stat, user_id, ket_batal, tgl_add"
                . ", tgl_edit, peg_id, poli_center_id, poli_dept_id");
        $query = $this->db->get('rs.trn_daftar');
        return $query->result_array();
    }
    
    public function select_tindakan($daftar_id) {
        $this->db->where("daftar_id", intval($daftar_id));
        $query = $this->db->get("rs.trn_rm_psn");
        if($query->num_rows()>0){
            $res = $query->result_array();
            return $res[0];
        }else{
            return false;
        }
    }
    
    public function select_detail_pasien($id) {
        $qry = "select 
                        trn_daftar.kd as kd_tran
                        , trn_daftar.id as daftar_id
                        , m_psn.kd as kd_psn
                        , m_psn.nm as nm_psn
                        , m_psn.almt
                        , m_psn.tgl_lhr
                        , m_psn.klmn
                        , m_psn.telp
                        , m_poli.nm as nm_poli
                        , ref_askes.nm as nm_askes
                        , trn_daftar.tgl_trn as tgl_trn
                        , m_peg.nm as nm_peg
                        , CASE 
                            WHEN trn_daftar.stat = '1' THEN 'Menunggu'
                            WHEN trn_daftar.stat = '2' THEN 'Sedang Ditangani'
                            WHEN trn_daftar.stat = '3' THEN 'Selesai'
                            WHEN trn_daftar.stat = '99' THEN 'Dibatalkan'
                            END AS ket_stat
                        , trn_daftar.stat
                        , trn_daftar.ket_batal
                        , m_poli_center.nm as nm_poli_center
                        , m_poli_dept.nm as nm_poli_dept
                        , m_bng.nm as nm_bangsal
                        , trn_daftar.psn_id
                    from rs.trn_daftar
                    join rs.m_poli on m_poli.id = trn_daftar.poli_id
                    left join rs.m_poli_center on m_poli_center.id = trn_daftar.poli_center_id
                    left join rs.m_poli_dept on m_poli_dept.id = trn_daftar.poli_dept_id
                    left join rs.m_bng on m_bng.id = trn_daftar.bng_id
                    left join rs.m_peg on m_peg.id = trn_daftar.peg_id
                    
                    join rs.m_psn on trn_daftar.psn_id = m_psn.id
                    join rs.ref_askes on trn_daftar.askes_id = ref_askes.id
                    WHERE trn_daftar.id = '{$id}'";
        $query = $this->db->query($qry);
        return $query->result_array();
    }

    public function submit_odon_awal() {
        try {
            $array = $this->input->post();
            $array['tgl_trn'] = date('Y-m-d H:i:s');
            $array['user_id'] = $this->session->userdata('userid');
            if(empty($array['id']) && empty($array['stat'])){
                $this->db->trans_begin();
                $this->db->insert('rs.trn_odon_awal', $array);
                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->db->trans_commit();
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan";
                    $this->state = "1";
                }    
            }elseif(!empty($array['id']) && (!empty($array['stat']) && $array['stat']=="delete")){
                $this->db->trans_begin();
                $this->db->where('id',$array['id']);
                $this->db->delete('rs.trn_odon_awal');
                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->db->trans_commit();
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Dihapus";
                    $this->state = "1";
                } 
            }else{
                    throw new Exception(" Kesalahan : variabel tidak sesuai");
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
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
    
    public function submit() {
        try {
            $array = $this->input->post();
            $table = "";
            if(isset($array['table'])){
                $table = $array['table'];
                unset($array['table']);
            }
            
            if(!isset($array['riwayat_alergi'])){
                $array['ket_riwayat_alergi'] = "";
            }elseif(isset($array['riwayat_alergi']) && $array['riwayat_alergi']==="0"){
                $array['ket_riwayat_alergi'] = "";
            }
            foreach ($array as $key => $value) {
                if($array[$key]===""){
                    unset($array[$key]);
                }
            }
            
            // Begin update data pegawai yang memeriksa pasien
            $this->db->where("id", $array['daftar_id']);
            $this->db->set("peg_id", $array['id_dpjp']);
            $this->db->update("rs.trn_daftar");
//            echo $this->db->last_query();
            // End update data pegawai yang memeriksa pasien
                        
            if (empty($array['id'])) {
                // Insert
                unset($array['id']);
                $this->db->trans_begin();
                $array['tgl_trn'] = date('Y-m-d H:i:s');
                $array['kd'] = $this->generate_code();
                $array['stat'] = '1';
                $array['tgl_add'] = date('Y-m-d H:i:s');
                $array['user_id'] = $this->session->userdata('userid');
                $array['edukasi'] = (isset($array['edukasi'])) ? implode(",", $array['edukasi']) : '';
                $this->db->insert('rs.trn_rm_psn', $array);
                $rm_psn_id = $this->db->insert_id();
                $this->submit_odon_tindak($table, $rm_psn_id, $array['psn_id']);
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $err = $this->db->error();
                    $this->title = "Kesalahan";
                    $this->msg = " Kesalahan : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->db->trans_commit();
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan";
                    $this->state = "1";
                }
            } 
            elseif (!empty($array['id']) && empty($array['stat'])) {
                // Update
                $this->db->trans_begin();
                $array['stat'] = '1';
                $array['tgl_edit'] = date('Y-m-d H:i:s');
                $array['user_id'] = $this->session->userdata('userid');
                $array['edukasi'] = (isset($array['edukasi'])) ? implode(",", $array['edukasi']) : '';
                
                $this->db->where('id', $array['id']);
                $this->db->update('rs.trn_rm_psn', $array);
                $this->submit_odon_tindak($table, $array['id'], $array['psn_id']);
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $err = $this->db->error();
                    $this->title = "Kesalahan";
                    $this->msg = " Kesalahan : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->db->trans_commit();
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan";
                    $this->state = "1";
                }
            } 
            elseif (!empty($array['id']) && !empty($array['stat'])) {
                // Delete
                $this->db->trans_begin();
                $array['kd'] = $this->generate_code();
                $array['stat'] = '1';
                $array['tgl_edit'] = date('Y-m-d H:i:s');
                $array['user_id'] = $this->session->userdata('userid');
                $array['edukasi'] = implode(",", $array['edukasi']);
                
                $this->db->where('id', $array['id']);
                $this->db->update('rs.trn_rm_psn', $array);
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $err = $this->db->error();
                    $this->title = "Kesalahan";
                    $this->msg = " Kesalahan : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->db->trans_commit();
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan";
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
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }
    
    public function submit_selesai_tindakan() {
        try {
            $array = $this->input->post();            
            if (!empty($array['id'])) {
                $this->db->trans_begin();
                $this->db->where("id", $array['id']);
                $this->db->set("stat", "3");
                $this->db->update("rs.trn_daftar");
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $err = $this->db->error();
                    $this->title = "Kesalahan";
                    $this->msg = " Kesalahan : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->db->trans_commit();
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan";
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
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }
    
    private function submit_odon_tindak($table, $rm_psn_id, $psn_id){      
        $this->db->where("rm_psn_id", $rm_psn_id);
        $this->db->where("psn_id", $psn_id);
        $this->db->delete("rs.trn_odon_tindak");
        
        $data = json_decode($table, true);
        foreach ($data as $value) {
            $this->db->set("rm_psn_id", $rm_psn_id);
            $this->db->set("psn_id", $psn_id);
            $this->db->set("elemen_gigi", $value['elemen_gigi']);
            $this->db->set("sisi_gigi", $value['sisi_gigi']);
            $this->db->set("diag_id", $value['diag_id']);
            $this->db->set("trp_gigi_id", $value['trp_gigi_id']);
            $this->db->set("posisi", $value['posisi']);
            $this->db->set("x", $value['x']);
            $this->db->set("y", $value['y']);
            $this->db->set("tgl_trn", date('Y-m-d H:i:s'));
            $this->db->set("user_id", $this->session->userdata('userid'));
            $this->db->insert("rs.trn_odon_tindak");
            
            if ($this->db->trans_status() === FALSE) {
                $err = $this->db->error();
                throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
            }
        }
    }
    
    private function generate_code() {
        $str = "SELECT max(substring(kd,7,8)) AS urut
                    FROM rs.trn_rm_psn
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

    
    // Begin Resep Obat
    public function cek_transaksi() {
        $daftar_id = $this->input->post("daftar_id");
        $user_id = $this->session->userdata('userid');
        $this->db->select("trn_rsp_hd.*");
        $this->db->where("trn_rm_psn.daftar_id",$daftar_id);
        $this->db->where("trn_rsp_hd.user_id",$user_id);
        $this->db->join("rs.trn_rm_psn", "trn_rm_psn.id = trn_rsp_hd.ref_id");
        $query = $this->db->get('farma.trn_rsp_hd');
        if ($query->num_rows() > 0) {
            $data = $query->result_array();
            $res = array(
                'data' => $data,
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        } else {
            $res = array(
                'data' => "",
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        }
        return json_encode($res);
    }

    public function cek_list() {
        $id = $this->input->post('id');
        $this->db->select("trn_rsp_dt.id AS trn_rsp_dt_id
                            , m_brg.nm AS nm_obat
                            , m_sat.kd AS kd_sat
                            , trn_rsp_dt.qty
                            , trn_rsp_dt.aturan
                            , trn_rsp_dt.dosis
                            ");
        $this->db->where('trn_rsp_dt.trn_rsp_hd_id',$id);
        $this->db->join("farma.m_brg", 'm_brg.id = trn_rsp_dt.brg_id');
        $this->db->join("farma.m_sat", 'm_sat.id = trn_rsp_dt.sat_id');
        $this->db->order_by("trn_rsp_dt.id","asc");
        $query = $this->db->get("farma.trn_rsp_dt");
        if ($query->num_rows() > 0) {
            $data = $query->result_array();
            $res = array(
                'data' => $data,
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        } else {
            $res = array(
                'data' => "",
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        }
        return json_encode($res);
    }
    
    public function update_list() {
        try {
            $array = $this->input->post();
            if(empty($array['id'])){
                $this->db->trans_begin();
                
                $dataheader=array(
                    "kd" => $this->generate_kode_tran_resep(),
                    "psn_id" => $array['psn_id'],
                    "peg_id" => $array['peg_id'],
                    "tgl_trn" => date("Y-m-d H:i:s"),
                    "user_id" => $this->session->userdata('userid'),
                    "ket" => $array['ket'],
                );
                
                if($this->_get_kd_ref($array['daftar_id'])){
                    $row = $this->_get_kd_ref($array['daftar_id']);
                    $dataheader['ref_kd'] = $row->kd;
                    $dataheader['ref_id'] = $row->id;
                }else{
                    throw new Exception("Tindakan medis pasien belum di isi, silahkan lakukan pengisian dan simpan!");
                }
                
                $this->db->insert("farma.trn_rsp_hd",$dataheader);
                $trn_rsp_hd_id = $this->db->insert_id();
                $datadetail = array(
                    "trn_rsp_hd_id" => $trn_rsp_hd_id,
                    "brg_id" => $array['brg_id'],
                    "qty" => $array['qty'],
                    "sat_id" => $array['sat_id'],
                    "aturan" => $array['aturan'],
                    "dosis" => $array['dosis'],
                );
                
                $resl = $this->db->insert("farma.trn_rsp_dt",$datadetail);
                                
                if($this->db->trans_status() === FALSE){
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : ". $this->apps->err_code($err['message']);
                    $this->state = "0";
                }else{
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di tambahkan";
                    $this->state = "1";
                    $this->header = $dataheader;
                    $this->detail = $datadetail;
                }

            }
            elseif(!empty($array['id']) && empty($array['stat'])){
                $this->db->trans_begin();
                
                $dataheader=array(
                    "kd" => $this->generate_kode_tran_resep(),
                    "psn_id" => $array['psn_id'],
                    "peg_id" => $array['peg_id'],
                    "tgl_trn" => date("Y-m-d H:i:s"),
                    "user_id" => $this->session->userdata('userid'),
                    "ket" => $array['ket'],
                );
                
                if($this->_get_kd_ref($array['daftar_id'])){
                    $row = $this->_get_kd_ref($array['daftar_id']);
                    $dataheader['ref_kd'] = $row->kd;
                    $dataheader['ref_id'] = $row->id;
                }
                
                $this->db->where("id", $array['id']);
                $this->db->update("farma.trn_rsp_hd",$dataheader);
                
                $datadetail = array(
                    "trn_rsp_hd_id" => $array['id'],
                    "brg_id" => $array['brg_id'],
                    "qty" => $array['qty'],
                    "sat_id" => $array['sat_id'],
                    "aturan" => $array['aturan'],
                    "dosis" => $array['dosis'],
                );
                                
                if(!empty($array['trn_dt_id'])){
                    // Jika ada id trans detail maka akan mengupdate barang
                    $this->db->where('id', $array['trn_dt_id']);
                    $resl = $this->db->update("farma.trn_rsp_dt",$datadetail);
                }else{
                    // Jika tidak akan menambah barang barang
                    $resl = $this->db->insert("farma.trn_rsp_dt",$datadetail);
                }

                if($this->db->trans_status() === FALSE){
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : ". $this->apps->err_code($err['message']);
                    $this->state = "0";
                }else{
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di ubah";
                    $this->state = "1";
                    $dataheader["tgl_trn"] = $this->apps->dateConvert($dataheader['tgl_trn']);
                    $this->header = $dataheader;
                    $this->detail = $datadetail;
                }
            }
            elseif(!empty($array['id']) && !empty($array['stat'])){
                $this->db->set('s_aktif', 'deleted');
                $this->db->where('id', $array['id']);
                $resl = $this->db->update("farma.trn_rsp_hd");
                if( ! $resl){
                    $err = $this->db->error();
                    $this->msg = " Error : ". $this->apps->err_code($err['message']);
                    $this->state = "0";
                }else{
                    $this->msg = "Data berhasil di hapus";
                    $this->state = "1";
                }
            }
            else{
                $this->msg = "Variable yang dikirim tidak sesuai dengan ketentuan";
                $this->state = "0";
            }

        }catch (Exception $e) {
            $this->header = "";
            $this->detail = "";
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => "Informasi",
            'msg' => $this->msg,
            'state' => $this->state,
            'csrf_return' => $this->security->get_csrf_hash(),
            'header' => $this->header,
            'detail' => $this->detail,
        );        
        return json_encode($arr);
    }
    
    public function hapus_list() {
        $trn_dt_id = $this->input->post('trn_dt_id');
        $this->db->delete("farma.trn_rsp_dt", array('id' => $trn_dt_id));
        if ($this->db->trans_status() === FALSE) {

            $err = $this->db->error();
            $this->title = "Kesalahan";
            $this->msg = " Kesalahan : " . $this->apps->err_code($err['message']);
            $this->state = "0";
        } else {
            $this->title = "Berhasil";
            $this->msg = "Data berhasil di simpan";
            $this->state = "1";
        }

        $arr = array(
            'title' => $this->title,
            'msg' => $this->msg,
            'state' => $this->state,
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }
    
    public function submit_resep() {
        try {
            $array = $this->input->post();
            if(!empty($array['id']) && empty($array['stat'])){
                $this->db->trans_begin();
                
                $dataheader=array(
                    "kd" => $this->generate_kode_tran_resep(),
                    "psn_id" => $array['psn_id'],
                    "peg_id" => $array['peg_id'],
                    "tgl_trn" => date("Y-m-d H:i:s"),
                    "user_id" => $this->session->userdata('userid'),
                    "ket" => $array['ket'],
                    "s_aktif" => "1",
                );
                
                if($this->_get_kd_ref($array['daftar_id'])){
                    $row = $this->_get_kd_ref($array['daftar_id']);
                    $dataheader['ref_kd'] = $row->kd;
                    $dataheader['ref_id'] = $row->id;
                }else{
                    throw new Exception("Tindakan medis pasien belum di isi, silahkan lakukan pengisian dan simpan!");
                }
                $this->db->where("id", $array['id']);
                $this->db->update("farma.trn_rsp_hd",$dataheader);

                if($this->db->trans_status() === FALSE){
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : ". $this->apps->err_code($err['message']);
                    $this->state = "0";
                }else{
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                    $dataheader["tgl_trn"] = $this->apps->dateConvert($dataheader['tgl_trn']);
                    $this->header = $dataheader;
                }
            }
            elseif(!empty($array['id']) && !empty($array['stat'])){
                $this->db->set('s_aktif', '-1');
                $this->db->where('id', $array['id']);
                $resl = $this->db->update("farma.trn_rsp_hd");
                if( ! $resl){
                    $err = $this->db->error();
                    $this->msg = " Error : ". $this->apps->err_code($err['message']);
                    $this->state = "0";
                }else{
                    $this->msg = "Data berhasil di hapus";
                    $this->state = "1";
                }
            }
            else{
                $this->msg = "Variable yang dikirim tidak sesuai dengan ketentuan";
                $this->state = "0";
            }

        }catch (Exception $e) {
            $this->db->trans_rollback();
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => "Informasi",
            'msg' => $this->msg,
            'state' => $this->state,
            'csrf_return' => $this->security->get_csrf_hash(),
            'header' => $this->header,
        );        
        return json_encode($arr);
    }
    
    private function _get_kd_ref($daftar_id){
        $this->db->where("daftar_id", $daftar_id);
        $this->db->order_by("tgl_trn", "desc");
        $query = $this->db->get_where("rs.trn_rm_psn");
        if($query->num_rows()>0){
            return $query->row();
        }else{
            return false;
        }
    }
    
    private function generate_kode_tran_resep() {
        $kodejenistran = "RSP";
        $str = "SELECT max(substring(kd,10,8)) AS urut
                    FROM farma.trn_rsp_hd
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
    // End Resep Obat
    
    // Begin Rujukan Radiologi
    public function edit_radiologi() {
        $array = $this->input->post();
        $dt_rujukan = $this->db->get_where("rs.trn_rujukan", array("id" => $array['id']))->result_array();
        
        $this->db->select("trn_rujukan_radiologi.radiografis_id, trn_rujukan_radiologi.ket, m_radiografis.nm");
        $this->db->join("rs.m_radiografis", "m_radiografis.id = trn_rujukan_radiologi.radiografis_id");
        $this->db->where("trn_rujukan_radiologi.rujukan_id",$array['id']);
        $dt_radiologi = $this->db->get("rs.trn_rujukan_radiologi")->result_array();
        if($dt_rujukan){
            $arr = array(
                'title' => "Informasi",
                'msg' => "Data ditemukan",
                'state' => "1",
                'rujukan' => $dt_rujukan,
                'rujukan_radiologi' => $dt_radiologi,
                'csrf_return' => $this->security->get_csrf_hash(),
            );  
        }else{     
            $arr = array(
                'title' => "Informasi",
                'msg' => "Data tidak ditemukan",
                'state' => "0",
                'rujukan' => "",
                'rujukan_radiologi' => "",
                'csrf_return' => $this->security->get_csrf_hash(),
            );  
        }         
        return json_encode($arr);
    }
    
    public function submit_radiologi() {
        try {
            $array = $this->input->post();
            if(empty($array['id'])){
                // Menambah rujukan baru
                $this->db->trans_begin();
                
                $rm_psn = $this->db->get_where("rs.trn_rm_psn", array("daftar_id" => $array['daftar_id']))->row();
                if (!$rm_psn) {
                    throw new Exception(" Kesalahan : Data rekam medis pasien tidak ditemukan");
                }
                
                $dataheader=array(
                    "kd" => $this->generate_kode_rujukan(),
                    "jenis_hrg_id" => $array['jenis_hrg_id'], // Jenis harga untuk pasien spesialis
                    "rm_psn_id" => $rm_psn->id,
                    "psn_id" => $array['psn_id'],
                    "daftar_id" => $array['daftar_id'],
                    "poli_asal_id" => $array['poli_asal_id'],
                    "poli_tuju_id" => '8', // Poli Radiologi
                    "diag_ket" => $array['diag_ket'],
                    "rujukan_ket" => $array['rujukan_ket'],
                    
                    "elemen_gigi" => $array['elemen_gigi'],
                    "dingin" => $array['dingin'],
                    "sondasi" => $array['sondasi'],
                    "perkusi" => $array['perkusi'],
                    "tekan" => $array['tekan'],
                    "mobility" => $array['mobility'],
                    "jaringan" => $array['jaringan'],
                    "stat" => '1',
                    
                    "id_dpjp" => $rm_psn->id_dpjp,
                    
                    "tgl_add" => date("Y-m-d H:i:s"),
                    "user_id" => $this->session->userdata('userid'),
                );

                $this->db->insert("rs.trn_rujukan",$dataheader);
                $rujukan_id = $this->db->insert_id();
                if(count($array['table'])>0){
                    foreach ($array['table'] as $value) {
                        $this->db->set("rujukan_id", $rujukan_id);
                        $this->db->set("radiografis_id", $value['radiografis_id']);
                        $this->db->set("ket", $value['ket']);
                        $this->db->set("tgl_add", date('Y-m-d H:i:s'));
                        $this->db->set("user_id", $this->session->userdata('userid'));
                        $this->db->insert("rs.trn_rujukan_radiologi");

                        if ($this->db->trans_status() === FALSE) {
                            $err = $this->db->error();
                            throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                        }
                    }
                }else{
                    throw new Exception("Teknik Radiografi tidak boleh kosong!");
                }
                if($this->db->trans_status() === FALSE){
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : ". $this->apps->err_code($err['message']);
                    $this->state = "0";
                }else{
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                }
            }
            elseif(!empty($array['id']) && empty($array['stat'])){
                // Mengedit rujukan baru
                $this->db->trans_begin();
                
                $rm_psn = $this->db->get_where("rs.trn_rm_psn", array("daftar_id" => $array['daftar_id']))->row();
                if (!$rm_psn) {
                    throw new Exception(" Kesalahan : Data rekam medis pasien tidak ditemukan");
                }
                
                $dataheader=array(
                    "jenis_hrg_id" => $array['jenis_hrg_id'], // Jenis harga untuk pasien spesialis
                    "rm_psn_id" => $rm_psn->id,
                    "psn_id" => $array['psn_id'],
                    "daftar_id" => $array['daftar_id'],
                    "poli_asal_id" => $array['poli_asal_id'],
                    "poli_tuju_id" => '8', // Poli Radiologi
                    "diag_ket" => $array['diag_ket'],
                    "rujukan_ket" => $array['rujukan_ket'],
                    
                    "elemen_gigi" => $array['elemen_gigi'],
                    "dingin" => $array['dingin'],
                    "sondasi" => $array['sondasi'],
                    "perkusi" => $array['perkusi'],
                    "tekan" => $array['tekan'],
                    "mobility" => $array['mobility'],
                    "jaringan" => $array['jaringan'],
                    "stat" => '1',
                    
                    "id_dpjp" => $rm_psn->id_dpjp,
                    
                    "tgl_add" => date("Y-m-d H:i:s"),
                    "user_id" => $this->session->userdata('userid'),
                );
                $this->db->where('id', $array['id']);
                $this->db->update("rs.trn_rujukan",$dataheader);
                if(count($array['table'])>0){
                    $this->db->where('rujukan_id', $array['id']);
                    $this->db->delete("rs.trn_rujukan_radiologi");
                    
                    foreach ($array['table'] as $value) {
                        $this->db->set("rujukan_id", $array['id']);
                        $this->db->set("radiografis_id", $value['radiografis_id']);
                        $this->db->set("ket", $value['ket']);
                        $this->db->set("tgl_add", date('Y-m-d H:i:s'));
                        $this->db->set("user_id", $this->session->userdata('userid'));
                        $this->db->insert("rs.trn_rujukan_radiologi");

                        if ($this->db->trans_status() === FALSE) {
                            $err = $this->db->error();
                            throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                        }
                    }
                }else{
                    throw new Exception("Teknik Radiografi tidak boleh kosong!");
                }
                if($this->db->trans_status() === FALSE){
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : ". $this->apps->err_code($err['message']);
                    $this->state = "0";
                }else{
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                }
            }
            elseif(!empty($array['id']) && !empty($array['stat'])){
                // Menghapus Rujukan
                $this->db->set('stat', '99');
                $this->db->where('id', $array['id']);
                $this->db->update("rs.trn_rujukan");
                if($this->db->trans_status() === FALSE){
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : ". $this->apps->err_code($err['message']);
                    $this->state = "0";
                }else{
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di hapus";
                    $this->state = "1";
                }
            }
            else{
                $this->msg = "Variable yang dikirim tidak sesuai dengan ketentuan";
                $this->state = "0";
            }

        }
        catch (Exception $e) {
            $this->db->trans_rollback();
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => "Informasi",
            'msg' => $this->msg,
            'state' => $this->state,
            'csrf_return' => $this->security->get_csrf_hash(),
        );        
        return json_encode($arr);
    }
    
    private function generate_kode_rujukan() {
        $kodejenistran = "RJK";
        $str = "SELECT max(substring(kd,10,8)) AS urut
                    FROM rs.trn_rujukan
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
    // End Rujukan Radiologi
}
