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
 * Description of Rpt_deposit_akt_qry
 *
 * @author adi
 */
class Rpt_deposit_akt_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function get_angkatan() {
        $dbrsgm = $this->load->database("rsgm", true);
        $dbrsgm->order_by('id');
        $query = $dbrsgm->get("default_kelompok");
        $this->load->database("rsgm", false);
        return $query->result_array();
    }

    public function get_mahasiswa_angkatan() {
        $angkatan_id = $this->input->post('angkatan_id');
        $dbrsgm = $this->load->database("rsgm", true);
        $dbrsgm->where('kelompok_id', $angkatan_id);
        $query = $dbrsgm->get("default_kelompok_mahasiswa");
        $this->load->database("rsgm", false);
        if($query->num_rows()>0){
            $array = array();
            $res = $query->result_array();
            foreach ($res as $value) {
                $array[] = $value['mahasiswa_id'];
            }
            return $array;
        }else{
            return false;
        }
    }

}
