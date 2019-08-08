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
 * Description of Rpt_demografi_qry
 *
 * @author adi
 */
class Rpt_demografi_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function submit() {
        $array = $this->input->post();
        $array['periode_awal'] = $this->apps->monthConvert($array['periode_awal']);
        $array['periode_akhir'] = $this->apps->monthConvert($array['periode_akhir']);
        
        // Data Periode
        $str_kunj = "SELECT to_char(vw_reg_psn_all.tgl_trn,'YYYY-MM') AS tgl_trn
                        , to_char(vw_reg_psn_all.tgl_trn,'FMMonth_YYYY') AS tgl_nm
                    FROM rs.vw_reg_psn_all
                    WHERE to_char(vw_reg_psn_all.tgl_trn,'YYYY-MM') 
                        BETWEEN '" . $array['periode_awal'] . "' AND '" . $array['periode_akhir'] . "'
                    GROUP BY to_char(vw_reg_psn_all.tgl_trn,'YYYY-MM')
                     , to_char(vw_reg_psn_all.tgl_trn,'FMMonth_YYYY')";
        
        $qry_kunj = $this->db->query($str_kunj);
        if ($qry_kunj->num_rows() > 0) {
            $dt_tgl =  $qry_kunj->result_array();
        } else {
            $dt_tgl = null;
        }
        
        if($dt_tgl){
            $periode = "";
            $no = 1;
            $total = ", ";
            foreach ($dt_tgl as $value) {
                $periode .= ", SUM(CASE WHEN to_char(vw_reg_psn_all.tgl_trn,'YYYY-MM') = '".$value['tgl_trn']."' THEN 1 ELSE 0 END) AS " . $value['tgl_nm'];
                $total .= "+ SUM(CASE WHEN to_char(vw_reg_psn_all.tgl_trn,'YYYY-MM') = '".$value['tgl_trn']."' THEN 1 ELSE 0 END) ";
                $no++;
            }
            $total .= " AS total";
            
            // Data Demografi
            $str = "SELECT * FROM (
                            SELECT ".$array['jenis']." AS nama
                            $periode
                            $total
                              FROM rs.vw_reg_psn_all
                              WHERE to_char(vw_reg_psn_all.tgl_trn,'YYYY-MM') 
                                BETWEEN '" . $array['periode_awal'] . "' AND '" . $array['periode_akhir'] . "'
                            GROUP BY ".$array['jenis']."
                            ) AS a ORDER BY total DESC";
//            echo $str;
            $qry = $this->db->query($str);
            if ($qry->num_rows() > 0) {
                return $qry->result_array();
            } else {
                return null;
            }
        }
    }

}
