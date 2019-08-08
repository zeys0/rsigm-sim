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
 * Description of Trn_resep_dgm_qry
 *
 * @author adi
 */
class Trn_resep_dgm_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }
    
    public function get_pasien($id_pasien) {
        $this->db->where("id", $id_pasien);
        $query = $this->db->get('rs.m_psn');
        if($query->num_rows()>0){
            return (array) $query->row();
        }else{
            return null;
        }
    }
    
    
    // Begin Resep Obat
    public function cek_transaksi() {
        $psn_id = $this->input->post("psn_id");
        $user_id = $this->session->userdata('userid');
        $this->db->select("trn_rsp_hd.*");
        $this->db->where('trn_rsp_hd.s_aktif', NULL);
        $this->db->where("trn_rsp_hd.psn_id",$psn_id);
        $this->db->where("trn_rsp_hd.user_id",$user_id);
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
                            , CASE WHEN trn_rsp_dt.is_racikan THEN 'Racikan' ELSE '' END AS is_racikan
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
                
                $this->db->insert("farma.trn_rsp_hd",$dataheader);
                $id_header = $this->db->get_where("farma.trn_rsp_hd", array("kd" => $dataheader["kd"]))->row();
                $trn_rsp_hd_id = $id_header->id;
                $datadetail = array(
                    "trn_rsp_hd_id" => $trn_rsp_hd_id,
                    "brg_id" => $array['brg_id'],
                    "qty" => $array['qty'],
                    "sat_id" => $array['sat_id'],
                    "aturan" => $array['aturan'],
                    "dosis" => $array['dosis'],
                    "is_racikan" => $array['is_racikan'],
                );
//                var_dump($datadetail);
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
                
                $this->db->where("id", $array['id']);
                $this->db->update("farma.trn_rsp_hd",$dataheader);
                
                $datadetail = array(
                    "trn_rsp_hd_id" => $array['id'],
                    "brg_id" => $array['brg_id'],
                    "qty" => $array['qty'],
                    "sat_id" => $array['sat_id'],
                    "aturan" => $array['aturan'],
                    "dosis" => $array['dosis'],
                    "is_racikan" => $array['is_racikan'],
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
    
    public function batal_resep() {
        try {
            $array = $this->input->post();
            if(!empty($array['id'])){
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

    /*
     * Untuk input ke kasir menunggu apabila sistem sudah stabil sehingga dari
     * DGM pada saat mengisi resep akan langsung otomatis muncul di tagihan
     */
    
    
    private function submit_keuangan($trn_hd_id) {
        try {
            $array = $this->input->post();
            if(!empty($array['id'])){
                $this->db->trans_begin(); 
                
                // Begin Insert ke transaksi keuangan
                $qry_trn_hd = $this->db->get_where("farma.trn_hd",array("id" => $trn_hd_id, ))->row();
                $ref_kd_hd = $qry_trn_hd->kd;
                $dataheader_keu = array(
                    "kd" => $this->generate_code_bill(),
                    "ref_kd" => $ref_kd_hd,
                    "peg_id" => $array['krm_id'],
                    "psn_id" => $array['trm_id'],
                    "tgl_trn" => date("Y-m-d H:i:s"),
                    "tgl_add" => date("Y-m-d H:i:s"),
                    "jns" => $this->jns,
                    "user_id" => $this->session->userdata('userid'),
                );
                $this->db->insert("rs.trn_keu_hd", $dataheader_keu);
                
                $row_header = $this->db->get_where("rs.trn_keu_hd", array("kd" => $dataheader_keu["kd"]))->row();
                $trn_keu_hd_id = $row_header->id;
                $str_barang = "SELECT m_brg.id
                                , m_brg.nm
                                , trn_dt.qty
                                , trn_dt.sat_id
                                , trn_dt.batch
                                , trn_dt.tgl_exp
                                , trn_dt.hrg_sat
                                , trn_dt.sub_ttl
                                , trn_dt.uq_kd
                                , trn_dt.rak_id
                                  FROM farma.trn_dt
                                JOIN farma.m_brg ON m_brg.id = trn_dt.brg_id
                                JOIN farma.m_sat ON m_sat.id = trn_dt.sat_id
                                WHERE trn_hd_id = '".$array['id']."'";
                $qry_barang = $this->db->query($str_barang);
                
                if ($qry_barang->num_rows() > 0) {
                    $arr_barang = $qry_barang->result();
                    foreach ($arr_barang as $value) {
                        $datadetail = array(
                            "trn_hd_id" => $trn_keu_hd_id,
                            "item_id" => $value->id,
                            "item_jns" => "OBT",
                            "item_nm" => $value->nm,
                            "qty" => (float) $value->qty,
                            "sat_id" => $value->sat_id,
                            "batch" => $value->batch,
                            "tgl_exp" => $value->tgl_exp,
                            "hrg_sat" => (float) $value->hrg_sat,
                            "disc_rp" => '0',
                            "disc_ps" => '0',
                            "ppn" => '0',
                            "sub_ttl" => (float) $value->sub_ttl,
                            "uq_kd" => $value->uq_kd,
                            "rak_id" => $value->rak_id,
                        );
                        $this->db->insert("rs.trn_keu_dt", $datadetail);
                    }
                }
                
                $datafooter_keu = array(
                    "trn_hd_id" => $trn_keu_hd_id,
                    "ttl_ktr" => $res_subtotal->sub_ttl,
                    "disc_rp" => 0,
                    "disc_ps" => 0,
                    "ppn_ps" => 0,
                    "ttl" => $res_subtotal->sub_ttl,  
                    "pmb" => $res_subtotal->sub_ttl,      
                );
                $this->db->insert("rs.trn_keu_ft",$datafooter_keu);      
                // End Insert ke transaksi keuangan
                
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

            }else{
                $this->db->trans_rollback();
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
            'state' => $this->state,
            'msg' => $this->msg,
            'csrf_return' => $this->security->get_csrf_hash(),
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
}
