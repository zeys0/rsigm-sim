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
 * Description of M_trp_gigi_qry
 *
 * @author adi
 */
class M_trp_gigi_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function select_data($param) {
        $this->db->where('id', $param);
        $query = $this->db->get('rs.m_trp_gigi');
        return $query->result_array();
    }

    public function submit() {
        try {
            $array = $this->input->post();
            if(!isset($array['s_aktif'])){
                $array['s_aktif'] = '0';
            }
            if(!isset($array['is_disc'])){
                $array['is_disc'] = '0';
            }
            if(!isset($array['is_assr'])){
                $array['is_assr'] = '0';
            }
            if(!isset($array['is_general'])){
                $array['is_general'] = '0';
            }
            if (empty($array['id'])) {
                if ($this->rbac->module_access('add') === false) {
                    throw new Exception('Anda tidak berhak menambah data');
                }
                unset($array['id']);
                if($array['kd']===""){
                    $array['kd'] = $this->get_kode($array['nm']);
                }
                $resl = $this->db->insert('rs.m_trp_gigi', $array);
                
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan";
                    $this->state = "1";
                }
            } 
            elseif (!empty($array['id']) && empty($array['stat'])) {
                if ($this->rbac->module_access('edit') === false) {
                    throw new Exception('Anda tidak berhak mengedit data');
                }
                if($array['kd']===""){
                    $array['kd'] = $this->get_kode($array['nm']);
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->update('rs.m_trp_gigi', $array);
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Diupdate";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && ($array['stat'] == "delete")) {
                if ($this->rbac->module_access('del') === false) {
                    throw new Exception('Anda tidak berhak menghapus data');
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->delete('rs.m_trp_gigi');
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Dihapus";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && ($array['stat'] == "deleteall")) {
                if ($this->rbac->module_access('del') === false) {
                    throw new Exception('Anda tidak berhak menghapus data');
                }
                $this->db->trans_begin();
                foreach ($array['id'] as $value) {
                    $this->db->where('id', $value);
                    $resl = $this->db->delete('rs.m_trp_gigi');
                    if (!$resl) {
                        $this->db->trans_rollback();
                        $err = $this->db->error();
                        throw new Exception($this->apps->err_code($err['message']));
                    }
                }
                $this->db->trans_commit();
                $this->title = "Berhasil";
                $this->msg = "Data Berhasil Dihapus";
                $this->state = "1";
            } else {
                $this->title = "Kesalahan";
                $this->msg = "Variabel Tidak Sesuai";
                $this->state = "0";
            }
        } catch (Exception $e) {
            $this->title = "Kesalahan";
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => $this->title,
            'msg' => $this->msg,
            'state' => $this->state,
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }
    
    public function submit_excel() {
        try {
            if ($this->rbac->module_access('add') === false) {
                throw new Exception('Anda tidak berhak menambah data');
            }
            $array = $this->input->post();
            $poli_id = $array['poli_id'];
            $this->load->library('upload');
            array_map('unlink', glob("./files/tarif_terapi_*"));
            require_once APPPATH . 'libraries/PHPExcel.php';
            
            if (isset($_FILES['file_excel']) == TRUE) {
                $filename = 'tarif_terapi_' . date('Ymdhis') . rand(1, 999);
                if ($_FILES['file_excel']['name'] != "") {
                    $config = array(
                        'upload_path' => './files/',
                        'allowed_types' => 'xls',
                        'file_name' => $filename,
                        'file_ext_tolower' => TRUE,
                        'overwrite' => TRUE,
                        'max_size' => 20480,
                        'max_width' => 0,
                        'max_height' => 0,
                        'min_width' => 0,
                        'min_height' => 0,
                        'max_filename' => 0,
                        'remove_spaces' => TRUE
                    );
                    $this->upload->initialize($config);
                    if (!$this->upload->do_upload('file_excel')) {
                        $result = array(
                            "state" => "0",
                            "msg" => $this->upload->display_errors(),
                            'csrf_return' => $this->security->get_csrf_hash(),
                        );
                        return json_encode($result);
                    } else {
                        $upload_data = $this->upload->data();
                        $upload_stat = TRUE;
                        unset($array['file_excel']);
                    }
                } else {
                    $result = array(
                        "state" => "0",
                        "msg" => "Ada Masalah saat mengupload file!",
                        'csrf_return' => $this->security->get_csrf_hash(),
                    );
                    return json_encode($result);
                }
            } 
            else {
                $result = array(
                    "state" => "0",
                    "msg" => "File Excel tidak boleh kosong!",
                    'csrf_return' => $this->security->get_csrf_hash(),
                );
                return json_encode($result);
            }
            
            $this->db->trans_begin();
            if ($upload_stat) {
                // Jika upload sukses saatnya membaca file excel dan menghapusnya !
                $objReader = new PHPExcel_Reader_Excel5();
                $inputFileName = $upload_data['full_path'];
                $objPHPExcel = $objReader->load($inputFileName);

                $sheet = $objPHPExcel->getSheet(0);
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                //  Loop through each row of the worksheet in turn
                $result = array();
                for ($row = 2; $row <= $highestRow; $row++) {
                    //  Read a row of data into an array
                    $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row, NULL, TRUE, FALSE);
                    //  Insert row data array into your database of choice here
                    $id = $rowData[0][1];
                    $result[$id] = array($rowData[0]);
                    foreach ($rowData as $v) {
                        $kd = $this->db->escape_str($v[0]);
                        $nm = $this->db->escape_str($v[1]);
                        $fix_cost = $this->db->escape_str($v[2]);
                        $var_cost = $this->db->escape_str($v[3]);
                        $laba = $this->db->escape_str($v[5]);
                        $hrg_jual = $this->db->escape_str($v[6]);
                        $jasmed = $this->db->escape_str($v[7]);
                        $tarif = $this->db->escape_str($v[8]);
                        $tarif_fix = $this->db->escape_str($v[9]);
                        
                        if(!empty($fix_cost) || !empty($var_cost)
                            || !empty($laba) || !empty($hrg_jual)
                            || !empty($jasmed) || !empty($tarif)
                            || !empty($tarif_fix)
                           ){
                            // Melakukan select pada terapi gigi
                            $id = "";
                            if($kd!==""){
                                $this->db->where("trim(lower(replace(kd,' ',''))) = ", trim(strtolower(str_replace(" ", "", $kd))));
                                $query = $this->db->get("rs.m_trp_gigi");
                                $res = $query->row();
                                if(isset($res)){
                                    $id = $res->id;
                                }
                            }
                            if(!$id){
                                $this->db->where("trim(lower(replace(nm,' ',''))) = ", trim(strtolower(str_replace(" ", "", $nm))));
                                $query = $this->db->get("rs.m_trp_gigi");
                                $res = $query->row();
                                if(isset($res)){
                                    $id = $res->id;
                                }
                            }
                            
                            // Begin master data terapi
                            if($id){
                                // Mengupdate terapi by ID
//                                $this->db->set("kd", $kd);
                                $this->db->set("nm", ucwords(strtolower($nm)));
                                $this->db->where("id", $id);
                                $this->db->update("rs.m_trp_gigi");
                                if ($this->db->trans_status() === FALSE) {
                                    $err = $this->db->error();
                                    throw new Exception(" Kesalahan 001 : " . $this->apps->err_code($err['message']));
                                }
                            }else{
                                // Insert terapi baru
                                $dt_terapi['kd'] = $this->get_kode($nm);
                                $dt_terapi['nm'] = ucwords(strtolower($nm));
                                $this->db->insert("rs.m_trp_gigi", $dt_terapi);
                                $id = $this->db->insert_id();
                                if ($this->db->trans_status() === FALSE) {
                                    $err = $this->db->error();
                                    throw new Exception(" Kesalahan 002 : " . $this->apps->err_code($err['message']));
                                }
                            }
                            // End master data terapi
                            
                            // Begin m_tarif_trp_gigi
                            $tarif_trp_gigi_id = "";
                            $query = $this->db->get_where("rs.m_tarif_trp_gigi", array("trp_gigi_id" => $id, "poli_id" => $poli_id))->row();
                            if(isset($query)){
                                $tarif_trp_gigi_id = $query->id;
                            }
                            if($tarif_trp_gigi_id){
                               // Mengupdate tarif terapi by ID
                                $this->db->set("fix_cost", (float) $fix_cost);
                                $this->db->set("var_cost", (float) $var_cost);
                                $this->db->set("laba", (float) $laba);
                                $this->db->set("hrg_jual", (float) $hrg_jual);
                                $this->db->set("jasmed", (float) $jasmed);
                                $this->db->set("tarif", (float) $tarif);
                                $this->db->set("tarif_fix", (float) $tarif_fix);
                                $this->db->where("id", (float) $tarif_trp_gigi_id);
                                $this->db->update("rs.m_tarif_trp_gigi");
                                if ($this->db->trans_status() === FALSE) {
                                    $err = $this->db->error();
                                    throw new Exception(" Kesalahan 003 : " . $this->apps->err_code($err['message']));
                                }
                            }else{
                                // Insert tarif terapi baru
                                $this->db->set("trp_gigi_id", $id);
                                $this->db->set("poli_id", $poli_id);
                                $this->db->set("fix_cost", (float) $fix_cost);
                                $this->db->set("var_cost", (float) $var_cost);
                                $this->db->set("laba", (float) $laba);
                                $this->db->set("hrg_jual", (float) $hrg_jual);
                                $this->db->set("jasmed", (float) $jasmed);
                                $this->db->set("tarif", (float) $tarif);
                                $this->db->set("tarif_fix", (float) $tarif_fix);
                                $this->db->insert("rs.m_tarif_trp_gigi");
                                $id = $this->db->insert_id();
                                if ($this->db->trans_status() === FALSE) {
                                    $err = $this->db->error();
                                    throw new Exception(" Kesalahan 004 : " . $this->apps->err_code($err['message']));
                                }
                            }
                            // End m_tarif_trp_gigi
                        }
                    }
                }
                $this->state = "1";
                $this->res = "Upload Sukses!";
                $this->db->trans_commit();
            } else {
                throw new Exception("Upload Gagal!, Variable yang dikirim tidak sesuai dengan ketentuan");
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->res = $e->getMessage();
            $this->state = "0";
        }
        $arr = array(
            'state' => $this->state,
            'msg' => $this->res,
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }
    
    private function get_kode($nm) {  
        $kd = substr($nm, 0, 1);
        $str = "SELECT max(substring(kd,3,5)) AS urut
                    FROM rs.m_trp_gigi
                WHERE lower(substring(kd,1,1)) = '" . strtolower($kd) . "'";
        $query = $this->db->query($str);
        if ($query->num_rows() <> 0) {
            //jika kode ternyata sudah ada.      
            $data = $query->row();
            $kode = intval($data->urut) + 1;
        } else {
            //jika kode belum ada      
            $kode = 1;
        }
        $res = strtoupper($kd). "-" . str_pad($kode, 3, "0", STR_PAD_LEFT);
        return $res;
    }
    
    public function submit_tarif() {
        try {
            $array = $this->input->post();
            unset($array['total_cost']);
            $array['tgl_add'] = date("Y-m-d H:i:s");
            $array['user_id'] = $this->session->userdata('userid');
            if (empty($array['id'])) {
                if ($this->rbac->module_access('add') === false) {
                    throw new Exception('Anda tidak berhak menambah data');
                }
                unset($array['id']);
                $resl = $this->db->insert('rs.m_tarif_trp_gigi', $array);
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && empty($array['stat'])) {
                if ($this->rbac->module_access('edit') === false) {
                    throw new Exception('Anda tidak berhak mengedit data');
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->update('rs.m_tarif_trp_gigi', $array);
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Diupdate";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && ($array['stat'] == "delete")) {
                if ($this->rbac->module_access('del') === false) {
                    throw new Exception('Anda tidak berhak menghapus data');
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->delete('rs.m_tarif_trp_gigi');
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Dihapus";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && ($array['stat'] == "deleteall")) {
                if ($this->rbac->module_access('del') === false) {
                    throw new Exception('Anda tidak berhak menghapus data');
                }
                $this->db->trans_begin();
                foreach ($array['id'] as $value) {
                    $this->db->where('id', $value);
                    $resl = $this->db->delete('rs.m_tarif_trp_gigi');
                    if (!$resl) {
                        $this->db->trans_rollback();
                        $err = $this->db->error();
                        throw new Exception($this->apps->err_code($err['message']));
                    }
                }
                $this->db->trans_commit();
                $this->title = "Berhasil";
                $this->msg = "Data Berhasil Dihapus";
                $this->state = "1";
            } else {
                $this->title = "Kesalahan";
                $this->msg = "Variabel Tidak Sesuai";
                $this->state = "0";
            }
        } catch (Exception $e) {
            $this->title = "Kesalahan";
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => $this->title,
            'msg' => $this->msg,
            'state' => $this->state,
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }
    
    public function select_data_tarif($param) {
        $this->db->where('id', $param);
        $query = $this->db->get('rs.m_tarif_trp_gigi');
        return $query->result_array();
    }

}
