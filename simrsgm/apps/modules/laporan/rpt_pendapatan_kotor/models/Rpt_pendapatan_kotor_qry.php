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
 * Description of Rpt_pendapatan_kotor_qry
 *
 * @author adi
 */
class Rpt_pendapatan_kotor_qry extends CI_Model {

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
        $str_header_keu = "SELECT  trn_keu_hd.id
                                , trn_keu_hd.kd
                                , trn_keu_hd.ref_kd
                                , to_char(trn_keu_hd.tgl_trn, 'DD-MM-YYYY') AS tgl_trn
                                , trn_keu_hd.jns
                                , m_psn.kd as kd_psn
                                , m_psn.nm as nm_psn
                          FROM rs.trn_keu_hd
                          JOIN rs.m_psn ON m_psn.id = trn_keu_hd.psn_id
                        WHERE trn_keu_hd.jns = '300'
                        AND trn_keu_hd.s_aktif = '1'
                        AND (to_char(trn_keu_hd.tgl_trn,'YYYY-MM-DD') 
                            BETWEEN '" . $array['periode_awal'] . "'
                            AND '" . $array['periode_akhir'] . "')
                        ORDER BY trn_keu_hd.jns DESC, trn_keu_hd.tgl_trn ASC";
        $qry_header_keu = $this->db->query($str_header_keu);
        if ($qry_header_keu->num_rows() > 0) {
            $res_header_keu = $qry_header_keu->result_array();
        } else {
            $res_header_keu = null;
        }
        
        $str_detail_keu = "SELECT  trn_keu_hd.id
                                    , trn_keu_hd.kd
                                    , trn_keu_hd.ref_kd
                                    , trn_keu_hd.tgl_trn
                                    , trn_keu_hd.jns
                                    , m_psn.kd as kd_psn
                                    , m_psn.nm as nm_psn
                                    , trn_keu_dt.item_jns
                                    , trn_keu_dt.item_nm
                                    , trn_keu_dt.hrg_sat
                                    , trn_keu_dt.qty
                                    , trn_keu_dt.sub_ttl  
                            FROM rs.trn_keu_hd
                              JOIN rs.m_psn ON m_psn.id = trn_keu_hd.psn_id
                              JOIN rs.trn_keu_dt ON trn_keu_dt.trn_hd_id = trn_keu_hd.id
                            WHERE trn_keu_hd.jns = '300'
                            AND trn_keu_hd.s_aktif = '1'
                            AND (to_char(trn_keu_hd.tgl_trn,'YYYY-MM-DD') 
                                    BETWEEN '" . $array['periode_awal'] . "'
                                    AND '" . $array['periode_akhir'] . "')
                            AND (trn_keu_dt.item_jns <> 'ASJ' AND trn_keu_dt.item_jns <> 'DSJ')    
                            ORDER BY trn_keu_hd.jns DESC, trn_keu_hd.tgl_trn ASC, trn_keu_dt.id ASC";
        $qry_detail_keu = $this->db->query($str_detail_keu);
        if ($qry_detail_keu->num_rows() > 0) {
            $res_detail_keu = $qry_detail_keu->result_array();
        } else {
            $res_detail_keu = null;
        }
        
        $str_all_keu = "SELECT 
                            kd, ref_kd, tgl_trn, kd_psn, nm_psn
                            , array_to_string(array_agg(item_nm), ', '::text) AS item_nm
                            , SUM(sub_ttl) AS sub_ttl
                            FROM (
                            SELECT  trn_keu_hd.id
                                , trn_keu_hd.kd
                                , trn_keu_hd.ref_kd
                                , to_char(trn_keu_hd.tgl_trn,'DD-MM-YYYY') as tgl_trn
                                , trn_keu_hd.jns
                                , m_psn.kd as kd_psn
                                , m_psn.nm as nm_psn
                                , trn_keu_dt.item_nm
                                , trn_keu_dt.sub_ttl
                            FROM rs.trn_keu_hd
                            JOIN rs.m_psn ON m_psn.id = trn_keu_hd.psn_id
                            JOIN rs.trn_keu_dt ON trn_keu_dt.trn_hd_id = trn_keu_hd.id
                            WHERE trn_keu_hd.jns = '300'
                            AND trn_keu_hd.s_aktif = '1'
                            AND (to_char(trn_keu_hd.tgl_trn,'YYYY-MM-DD') 
                                    BETWEEN '" . $array['periode_awal'] . "'
                                    AND '" . $array['periode_akhir'] . "')
                            AND (trn_keu_dt.item_jns <> 'ASJ' AND trn_keu_dt.item_jns <> 'DSJ')   
                            ORDER BY trn_keu_hd.jns DESC, trn_keu_hd.tgl_trn ASC, trn_keu_dt.id ASC
                            ) AS rekap_tarif
                            GROUP BY kd, ref_kd, tgl_trn, kd_psn, nm_psn";
        $qry_all_keu = $this->db->query($str_all_keu);
        if ($qry_all_keu->num_rows() > 0) {
            $res_all_keu = $qry_all_keu->result_array();
        } else {
            $res_all_keu = null;
        }

        $res = array(
            'header_keu' => $res_header_keu,
            'detail_keu' => $res_detail_keu,
            'all_keu' => $res_all_keu,
        );
        return $res;
    }

}
