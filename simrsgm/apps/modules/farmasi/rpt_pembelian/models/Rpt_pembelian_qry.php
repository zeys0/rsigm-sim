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
 * Description of Rpt_pembelian_qry
 *
 * @author adi
 */
class Rpt_pembelian_qry extends CI_Model {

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
        $str_kunj = " SELECT id, kd, ref_kd, nm_sup, ket, tgl_trn, exp_kredit, is_krdt, is_lunas, 
                            tgl_byr, kd_brg, nm_brg, disc_brg, tgl_exp, qty, kd_sat, hrg_sat, 
                            ppn, sub_ttl, ttl_ktr, disc_rp, disc_ps, ppn_rp, ppn_ps, ttl
                       FROM farma.vw_pembelian
                      WHERE (to_char(tgl_trn,'YYYY-MM-DD') BETWEEN '" . $array['periode_awal'] . "' AND '" . $array['periode_akhir'] . "')";
        $qry = $this->db->query($str_kunj);
        if ($qry->num_rows() > 0) {
            $arr = $qry->result_array();
            $header = array();
            $footer = array();
            foreach ($arr as $value) {
                $header[$value['id']] = array(
                    'id' => $value['id'],
                    'kd' => $value['kd'],                  
                    'ref_kd' => $value['ref_kd'],          
                    'nm_sup' => $value['nm_sup'],          
                    'ket' => $value['ket'],          
                    'tgl_trn' => $value['tgl_trn'],  
                    'exp_kredit' => $value['exp_kredit'],  
                    'is_krdt' => $value['is_krdt'],     
                    'is_lunas' => $value['is_lunas'],     
                    'tgl_byr' => $value['tgl_byr'],                  
                );
                $footer[$value['id']] = array(
                    'id' => $value['id'],
                    'ttl_ktr' => $value['ttl_ktr'],                  
                    'disc_rp' => $value['disc_ps'],          
                    'disc_rp' => $value['disc_rp'],          
                    'ppn_rp' => $value['ppn_rp'],          
                    'ppn_ps' => $value['ppn_ps'],  
                    'ttl' => $value['ttl'],  
                );
            }
            $res = array(
                'header' => $header,
                'footer' => $footer,
                'detail' => $arr,
            );
        } else {
            $res = null;
        }
        return $res;
    }
}
