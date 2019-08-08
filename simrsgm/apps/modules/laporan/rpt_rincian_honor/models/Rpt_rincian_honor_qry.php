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
 * Description of Rpt_rincian_honor_qry
 *
 * @author adi
 */
class Rpt_rincian_honor_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
    }



    public function submit() {
        $array = $this->input->post();
        $array['periode_awal'] = $this->apps->dateconvert($array['periode_awal']);
        $array['periode_akhir'] = $this->apps->dateconvert($array['periode_akhir']);
        // Data Rincian Honor
        $str_kunj = " SELECT trn_keu_hd.id,
                        trn_keu_hd.tgl_trn,
                        trn_keu_hd.ref_kd,
                        trn_keu_hd.peg_id,
                        m_peg.nm AS nm_peg,
                        m_poli.nm::text AS poli_nm,
                        m_psn.kd AS no_rm,
                        m_psn.nm AS nm_psn,
                        trn_keu_dt.item_jns ,
                        trn_keu_dt.item_nm AS item,
                        CASE WHEN trn_keu_dt.item_jns IN ('TDP') THEN trn_keu_dt.jasmed ELSE -(trn_keu_dt.sub_ttl) END sub_ttl
                       FROM rs.trn_keu_hd
                         JOIN rs.m_psn ON m_psn.id = trn_keu_hd.psn_id
                         JOIN rs.trn_keu_dt ON trn_keu_dt.trn_hd_id = trn_keu_hd.id
                         JOIN rs.m_peg ON m_peg.id = trn_keu_hd.peg_id
                         LEFT JOIN rs.m_tarif_trp_gigi ON trn_keu_dt.item_id = m_tarif_trp_gigi.id
                         LEFT JOIN rs.m_poli ON m_poli.id =
                            CASE
                                WHEN m_tarif_trp_gigi.poli_id = 2 THEN 3
                                ELSE m_tarif_trp_gigi.poli_id
                            END
                      WHERE trn_keu_hd.s_aktif = 1 
                      AND (to_char(trn_keu_hd.tgl_trn,'YYYY-MM-DD') BETWEEN '" . $array['periode_awal'] . "' AND '" . $array['periode_akhir'] . "')
                      AND ( (trn_keu_dt.item_jns IN ('TDP', 'DSJ'))
                        AND (m_tarif_trp_gigi.poli_id IN (2,3))
                        OR (m_tarif_trp_gigi.poli_id = 1 AND trn_keu_dt.item_jns = 'DSJ' ) )
                      ORDER BY trn_keu_hd.tgl_trn ASC
                      , CASE WHEN trn_keu_dt.item_jns = 'TDP' THEN 0 ELSE 99 END ";
        $qry = $this->db->query($str_kunj);
        if ($qry->num_rows() > 0) {
            $arr = $qry->result_array();
            $header = array();
            $pasien = array();
            foreach ($arr as $value) {
                $header[$value['peg_id']] = array(
                    'id' => $value['id'],
                    'peg_id' => $value['peg_id'],                  
                    'nm_peg' => $value['nm_peg'],                  
                );
                $pasien[$value['id']] = array(
                    'id' => $value['id'],
                    'peg_id' => $value['peg_id'],                  
                    'nm_peg' => $value['nm_peg'],  
                    'no_rm' => $value['no_rm'],
                    'nm_psn' => $value['nm_psn'],  
                    'tgl_trn' => $value['tgl_trn'],
                    'ref_kd' => $value['ref_kd'],
                    'poli_nm' => $value['poli_nm'],
                    'no_rm' => $value['no_rm'],
                    'nm_psn' => $value['nm_psn'],                    
                );
            }
            $res = array(
                'header' => $header,
                'pasien' => $pasien,
                'detail' => $arr,
            );
        } else {
            $res = null;
        }
        return $res;
    }
}
