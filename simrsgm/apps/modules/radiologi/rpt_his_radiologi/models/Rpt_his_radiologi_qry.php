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
 * Description of Rpt_his_radiologi_qry
 *
 * @author adi
 */
class Rpt_his_radiologi_qry extends CI_Model {

    //put your code here
    protected $res = "";

    public function __construct() {
        parent::__construct();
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
            $res = $this->select_header_luar($id);
            if($res){
                return $res;
            }else{
                return false;
            }
        }
    }

    private function select_header_luar($id) {
        $str = "SELECT trn_rujukan.id, 
                        trn_rujukan.psn_id,
                            trn_rujukan.kd AS kd_tran,
                            m_psn_luar.kd AS kd_psn,
                            m_psn_luar.nm AS nm_psn,
                            m_psn_luar.almt AS almt_psn,
                            m_psn_luar.klmn AS klmn_psn,
                            m_psn_luar.tgl_lhr AS tgl_lhr_psn,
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
    
    public function select_detail($id) {
        $str = "SELECT trn_rujukan_radiologi.id, 
                        trn_rujukan_radiologi.radiografis_id, 
                        m_radiografis.nm,
                        trn_rujukan_radiologi.ket, 
                        trn_rujukan_radiologi.dosis, 
                        trn_rujukan_radiologi.tgl_add, 
                        trn_rujukan_radiologi.user_id, 
                        trn_rujukan_radiologi.tgl_update, 
                        trn_rujukan_radiologi.user_update_id
                    FROM rs.trn_rujukan_radiologi
                    JOIN rs.m_radiografis ON m_radiografis.id = trn_rujukan_radiologi.radiografis_id
                    WHERE trn_rujukan_radiologi.rujukan_id = '".intval($id)."'";
        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            return $query->result_array();
        } else {
            return false;
        }
    }
}
