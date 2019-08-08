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
 * Description of Rpt_rekap_poli_qry
 *
 * @author adi
 */
class Rpt_rekap_poli_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function submit() {
        $array = $this->input->post();
        $array['periode_awal'] = $this->apps->dateconvert($array['periode_awal']);
        $array['periode_akhir'] = $this->apps->dateconvert($array['periode_akhir']);
        // Data Kunjungan
        // Kunjungan akan dihitung berdasarkan status selesai tindakan
        $str_kunj = "SELECT COUNT(trn_daftar.id) AS psn_jml
                            , SUM(CASE WHEN trn_daftar.stat = 3 THEN 1 ELSE 0 END) AS kunjungan
                            , SUM(CASE WHEN trn_daftar.bl = 'b' AND trn_daftar.stat = 3 THEN 1 ELSE 0 END) AS psn_baru
                            , SUM(CASE WHEN trn_daftar.bl = 'l' AND trn_daftar.stat = 3  THEN 1 ELSE 0 END) AS psn_lama
                            , SUM(CASE WHEN lower(m_psn.klmn) = 'perempuan' AND trn_daftar.stat = 3  THEN 1 ELSE 0 END) AS psn_p
                            , SUM(CASE WHEN lower(m_psn.klmn) = 'laki-laki' AND trn_daftar.stat = 3  THEN 1 ELSE 0 END) AS psn_l
                          FROM rs.trn_daftar
                          JOIN rs.m_psn ON m_psn.id = trn_daftar.psn_id
                          LEFT JOIN rs.trn_rm_psn ON trn_rm_psn.daftar_id = trn_daftar.id
                        WHERE to_char(trn_daftar.tgl_trn,'YYYY-MM-DD') 
                            BETWEEN '" . $array['periode_awal'] . "' AND '" . $array['periode_akhir'] . "'
                        AND trn_daftar.poli_id = '3'";
        $qry_kunj = $this->db->query($str_kunj);
        if ($qry_kunj->num_rows() > 0) {
            $res_kunj = $qry_kunj->result_array();
        } else {
            $res_kunj = null;
        }
        
        // Data Diagnosa
        $str_diag = "SELECT m_diag.nm
                            , m_diag.code_icd
                            , COUNT(m_diag.id) AS jml
                      FROM rs.trn_daftar
                      JOIN rs.m_psn ON m_psn.id = trn_daftar.psn_id
                      JOIN rs.trn_rm_psn ON trn_rm_psn.daftar_id = trn_daftar.id
                      JOIN rs.trn_odon_tindak ON trn_odon_tindak.rm_psn_id = trn_rm_psn.id
                      JOIN rs.m_diag ON m_diag.id = trn_odon_tindak.diag_id
                      WHERE to_char(trn_daftar.tgl_trn,'YYYY-MM-DD') 
                        BETWEEN '" . $array['periode_awal'] . "' AND '" . $array['periode_akhir'] . "'
                    AND trn_daftar.poli_id = '3'
                    AND trn_daftar.stat = '3'
                    GROUP BY m_diag.nm
                            , m_diag.code_icd
                    ORDER BY COUNT(m_diag.id) DESC";
        $qry_diag = $this->db->query($str_diag);
        if ($qry_diag->num_rows() > 0) {
            $res_diag = $qry_diag->result_array();
        } else {
            $res_diag = null;
        }
        
        // Data Tindakan
        $str_tind = "SELECT m_trp_gigi.nm
                            , COUNT(m_trp_gigi.id) AS jml
                      FROM rs.trn_daftar
                      JOIN rs.m_psn ON m_psn.id = trn_daftar.psn_id
                      JOIN rs.trn_rm_psn ON trn_rm_psn.daftar_id = trn_daftar.id
                      JOIN rs.trn_odon_tindak ON trn_odon_tindak.rm_psn_id = trn_rm_psn.id
                      JOIN rs.m_trp_gigi ON m_trp_gigi.id = trn_odon_tindak.trp_gigi_id
                      WHERE to_char(trn_daftar.tgl_trn,'YYYY-MM-DD') 
                        BETWEEN '" . $array['periode_awal'] . "' AND '" . $array['periode_akhir'] . "'
                    AND trn_daftar.poli_id = '3'
                    AND trn_daftar.stat = '3'
                    GROUP BY m_trp_gigi.nm
                    ORDER BY COUNT(m_trp_gigi.id) DESC";
        $qry_tind = $this->db->query($str_tind);
        if ($qry_tind->num_rows() > 0) {
            $res_tind = $qry_tind->result_array();
        } else {
            $res_tind = null;
        }
        
        // Data DPJP
        $str_dpjp = "SELECT m_peg.nm
                            , COUNT(m_peg.id) AS jml
                      FROM rs.trn_daftar
                      JOIN rs.m_psn ON m_psn.id = trn_daftar.psn_id
                      JOIN rs.trn_rm_psn ON trn_rm_psn.daftar_id = trn_daftar.id
                      JOIN rs.m_peg ON m_peg.id = trn_rm_psn.id_dpjp
                      WHERE to_char(trn_daftar.tgl_trn,'YYYY-MM-DD') 
                        BETWEEN '" . $array['periode_awal'] . "' AND '" . $array['periode_akhir'] . "'
                    AND trn_daftar.poli_id = '3'
                    AND trn_daftar.stat = '3'
                    GROUP BY m_peg.nm
                    ORDER BY COUNT(m_peg.id) DESC";
        $qry_dpjp = $this->db->query($str_dpjp);
        if ($qry_dpjp->num_rows() > 0) {
            $res_dpjp = $qry_dpjp->result_array();
        } else {
            $res_dpjp = null;
        }

        $res = array(
            'kunj' => $res_kunj,
            'diag' => $res_diag,
            'tind' => $res_tind,
            'dpjp' => $res_dpjp,
        );
        return $res;
    }

}
