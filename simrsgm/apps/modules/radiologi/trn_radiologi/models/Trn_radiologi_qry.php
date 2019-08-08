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
 * Description of Trn_radiologi_qry
 *
 * @author adi
 */
class Trn_radiologi_qry extends CI_Model {

    //put your code here
    protected $res = "";

    public function __construct() {
        parent::__construct();
    }

    public function get_jenis_pasien() {
        $query = $this->db->get('rs.ref_jenis_hrg');
        return $query->result_array();
    }
    
    public function select_header($id) {
        $str = "SELECT trn_rujukan.id, 
                        trn_rujukan.psn_id,
                            trn_rujukan.kd AS kd_tran,
                            m_psn.kd AS kd_psn,
                            m_psn.nm AS nm_psn,
                            m_psn.almt AS almt_psn,
                            m_psn.klmn AS klmn_psn,
                            m_psn.tgl_lhr AS tgl_lhr_psn,
                            m_peg.nm AS nm_dpjp,
                            trn_rujukan.diag_ket, 
                            trn_rujukan.rujukan_ket, 
                            trn_rujukan.hasil_ket, 
                            trn_rujukan.elemen_gigi, 
                            trn_rujukan.dingin, 
                            trn_rujukan.sondasi, 
                            trn_rujukan.perkusi, 
                            trn_rujukan.tekan, 
                            trn_rujukan.mobility, 
                            trn_rujukan.jaringan, 
                            trn_rujukan.hasil_ket, 
                            trn_rujukan.tgl_add, 
                            trn_rujukan.tgl_update, 
                            CASE 
                                    WHEN trn_rujukan.stat = 1 THEN 'Menunggu'
                                    WHEN trn_rujukan.stat = 2 THEN 'Selesai'
                                    ELSE 'Tidak Diketahui'
                            END AS stat
                      FROM rs.trn_rujukan
                    JOIN rs.m_psn ON trn_rujukan.psn_id = m_psn.id
                    JOIN rs.m_peg ON trn_rujukan.id_dpjp = m_peg.id
                    LEFT JOIN rs.m_poli ON m_poli.id = trn_rujukan.poli_asal_id
                    WHERE trn_rujukan.poli_tuju_id = '8'
                    AND trn_rujukan.stat <> '-1'
                    AND trn_rujukan.id = '{$id}'";
        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }

    public function select_header_rujukan($id) {
        $str = "SELECT trn_rujukan.id, 
                        trn_rujukan.psn_luar_id,
                            trn_rujukan.kd AS kd_tran,
                            m_psn_luar.kd AS kd_psn,
                            m_psn_luar.nm AS nm_psn,
                            m_psn_luar.almt AS almt_psn,
                            m_psn_luar.klmn AS klmn_psn,
                            m_psn_luar.tgl_lhr AS tgl_lhr_psn,
                            m_peg.nm AS nm_dpjp,
                            trn_rujukan.daftar_id, 
                            trn_rujukan.jenis_hrg_id, 
                            trn_rujukan.diag_ket, 
                            trn_rujukan.rujukan_ket, 
                            trn_rujukan.hasil_ket, 
                            trn_rujukan.elemen_gigi, 
                            trn_rujukan.dingin, 
                            trn_rujukan.sondasi, 
                            trn_rujukan.perkusi, 
                            trn_rujukan.tekan, 
                            trn_rujukan.mobility, 
                            trn_rujukan.jaringan, 
                            trn_rujukan.hasil_ket, 
                            trn_rujukan.tgl_add, 
                            trn_rujukan.tgl_update, 
                            CASE 
                                    WHEN trn_rujukan.stat = 1 THEN 'Menunggu'
                                    WHEN trn_rujukan.stat = 2 THEN 'Selesai'
                                    ELSE 'Tidak Diketahui'
                            END AS stat
                      FROM rs.trn_rujukan
                    JOIN rs.m_psn_luar ON trn_rujukan.psn_luar_id = m_psn_luar.id
                    JOIN rs.m_peg ON trn_rujukan.id_dpjp = m_peg.id
                    LEFT JOIN rs.m_poli ON m_poli.id = trn_rujukan.poli_asal_id
                    WHERE trn_rujukan.poli_tuju_id = '8'
                    AND trn_rujukan.stat <> '-1'
                    AND trn_rujukan.id = '{$id}'";
        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }

    public function submit() {
        try {
            $array = $this->input->post();
            if (!empty($array['id'])) {
                $this->db->trans_begin();
                
                $this->db->where("rujukan_id", $array['id']);
                $this->db->where(" ( dosis is null ) ");
                $cek_dosis = $this->db->get("rs.trn_rujukan_radiologi")->num_rows();
                if($cek_dosis > 0){
                    throw new Exception("Maaf, dosis pada tindakan radiologi belum diisi!");
                }
                
                $data = array(
                    "peg_id" => $array['peg_id'], 
                    "hasil_ket" => $array['hasil_ket'], 
                    "tgl_update" => date("Y-m-d H:i:s"),
                    "user_update_id" => $this->session->userdata('userid'),
                    "stat" => '2',
                );
                $this->db->where("id", $array['id']);
                $this->db->update("rs.trn_rujukan", $data);
                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    throw new Exception(" Error : " . $this->apps->err_code($err['message']));
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                }
            } 
            else {
                throw new Exception("Variable yang dikirim tidak sesuai dengan ketentuan");
            }
        } catch (Exception $e) {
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

    public function submit_radiologi() {
        try {
            $array = $this->input->post();
            if (!empty($array['id'])) {
                $this->db->trans_begin();

                $data = array(
                    "dosis" => $array['dosis'], 
                    "tgl_update" => date("Y-m-d H:i:s"),
                    "user_update_id" => $this->session->userdata('userid'),
                );
                $this->db->where("id", $array['id']);
                $this->db->update("rs.trn_rujukan_radiologi", $data);
                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                }
            } 
            else {
                $this->msg = "Variable yang dikirim tidak sesuai dengan ketentuan";
                $this->state = "0";
            }
        } catch (Exception $e) {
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

    public function submit_rujukan() {
        try {
            $array = $this->input->post();
            if (!empty($array['id'])) {
                $this->db->trans_begin();

                $data = array(
                    "peg_id" => $array['peg_id'], 
                    "diag_ket" => $array['diag_ket'],
                    "rujukan_ket" => $array['rujukan_ket'],
                    "hasil_ket" => $array['hasil_ket'],
                      
                    "elemen_gigi" => $array['elemen_gigi'],
                    "dingin" => $array['dingin'],
                    "sondasi" => $array['sondasi'],
                    "perkusi" => $array['perkusi'],
                    "tekan" => $array['tekan'],
                    "mobility" => $array['mobility'],
                    "jaringan" => $array['jaringan'],
                    
                    "tgl_update" => date("Y-m-d H:i:s"),
                    "user_update_id" => $this->session->userdata('userid'),
                    "stat" => '2',
                );
                $this->db->where("id", $array['id']);
                $this->db->update("rs.trn_rujukan", $data);
                
                if(count($array['table'])===0){
                    throw new Exception("Jenis Radio grafis beserta dosis wajib di isi!");
                }else{
                    $this->db->where("rujukan_id", $array['id']);
                    $this->db->delete("rs.trn_rujukan_radiologi");
                    foreach ($array['table'] as $value) {
                        $data_detail = array(
                            "rujukan_id" => $array['id'], 
                            "radiografis_id" => $value['radiografis_id'], 
                            "ket" => $value['ket'], 
                            "dosis" => $value['dosis'], 
                            "tgl_add" => date("Y-m-d H:i:s"),
                            "user_id" => $this->session->userdata('userid'),
                            "tgl_update" => date("Y-m-d H:i:s"),
                            "user_update_id" => $this->session->userdata('userid'),
                        );
                        $this->db->insert("rs.trn_rujukan_radiologi", $data_detail);
                    }
                }
                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                }
            } 
            else {
                $this->msg = "Variable yang dikirim tidak sesuai dengan ketentuan";
                $this->state = "0";
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => "Informasi",
            'msg' => $this->msg,
            'state' => $this->state,
            'data' => $array,
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }
}
