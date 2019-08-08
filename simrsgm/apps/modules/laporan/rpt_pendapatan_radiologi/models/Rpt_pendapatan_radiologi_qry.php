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
 * Description of Rpt_pendapatan_radiologi_qry
 *
 * @author adi
 */
class Rpt_pendapatan_radiologi_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
    }

    public function get_dokter_radiologi() {
        $str = "SELECT peg_id, nm FROM rs.vw_rkp_poli_radiologi GROUP BY peg_id, nm ORDER BY COUNT(peg_id) DESC";
        $qry = $this->db->query($str);
        if($qry->num_rows()>0){
            return $qry->result_array();
        }else{
            return false;
        }
    }

    public function submit() {
        $array = $this->input->post();
        $array['periode_awal'] = $this->apps->dateconvert($array['periode_awal']);
        $array['periode_akhir'] = $this->apps->dateconvert($array['periode_akhir']);
        // Data Rincian Honor
        $str = " SELECT kd_tran, tgl_trn, kd_psn, nm_psn, item_nm, nm, hrg_jual, jasmed, sub_ttl
                        , peg_id, nm AS nm_peg
                        FROM rs.vw_rkp_poli_radiologi
                        WHERE to_char(tgl_trn, 'YYYY-MM-DD') 
                        BETWEEN '".$array['periode_awal']."'
                        AND '".$array['periode_akhir']."'
                        ORDER BY peg_id, tgl_trn ASC";
        $qry = $this->db->query($str);
        if ($qry->num_rows() > 0) {
            $arr = $qry->result_array();
            $header = array();
            $pasien = array();
            foreach ($arr as $value) {
                $header[$value['peg_id']] = array(
                    'kd_tran' => $value['kd_tran'],
                    'peg_id' => $value['peg_id'],                  
                    'nm_peg' => $value['nm_peg'],                  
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
