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
 * Description of M_brg_qry
 *
 * @author adi
 */
class M_brg_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function select_data($param) {
        $this->db->where('id', $param);
        $query = $this->db->get('farma.m_brg');
        return $query->result_array();
    }
    
    public function get_m_rak() {
        $this->db->where("s_aktif", "1");
        $query = $this->db->get('farma.m_rak');
        return $query->result_array();
    }

    public function submit() {
        try {
            $array = $this->input->post();
            if (empty($array['id'])) {
                if ($this->rbac->module_access('add') === false) {
                    throw new Exception('Anda tidak berhak menambah data');
                }
                unset($array['id']);
                if(empty($array['kd'])){
                    $array['kd'] = $this->get_kode($array['ktg_id']);
                }
                $resl = $this->db->insert('farma.m_brg', $array);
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
                if(empty($array['kd'])){
                    $array['kd'] = $this->get_kode($array['ktg_id']);
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->update('farma.m_brg', $array);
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
                $resl = $this->db->delete('farma.m_brg');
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
                    $resl = $this->db->delete('farma.m_brg');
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
            $ktg_id = $array['ktg_id'];
            $jns = $array['jns'];
            $lks_id = "1";
            $this->load->library('upload');
            array_map('unlink', glob("./files/m_barang_*"));
            require_once APPPATH . 'libraries/PHPExcel.php';
            
            if (isset($_FILES['file_excel']) == TRUE) {
                $filename = 'm_barang_' . date('Ymdhis') . rand(1, 999);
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
                        $nm = $this->db->escape_str($v[1]);
                        $sat_id = $this->db->escape_str($v[4]);
                        
                        $ps_hrg = 22;
                        $hrg_sbp = $this->db->escape_str($v[9]);
                        $hrg_stp = $this->db->escape_str($v[10]);
                        
                        // Begin master satuan
                        $this->db->where("trim(lower(replace(kd,' ',''))) = ", trim(strtolower(str_replace(" ", "", $sat_id))));
                        $query = $this->db->get("farma.m_sat");
                        $res = $query->row();
                        if(isset($res)){
                            $sat_id = $res->id;
                        }else{
                            $dt_satuan['kd'] = $sat_id;
                            $this->db->insert("farma.m_sat", $dt_satuan);
                            $sat_id = $this->db->insert_id();
                            if ($this->db->trans_status() === FALSE) {
                                $err = $this->db->error();
                                throw new Exception(" Kesalahan 001 : " . $this->apps->err_code($err['message']));
                            }
                        }
                        // End master satuan
                        
                        if(!empty($nm)){
                            // Melakukan select pada master Barang
                            $id = "";
                            if(!$id){
                                $this->db->where("trim(lower(replace(nm,' ',''))) = ", trim(strtolower(str_replace(" ", "", $nm))));
                                $query = $this->db->get("farma.m_brg");
                                $res = $query->row();
                                if(isset($res)){
                                    $id = $res->id;
                                }
                            }
                            
                            // Begin master data barang
                            if($id){
                                // Mengupdate barang by ID
                                $this->db->set("nm", ucwords(strtolower($nm)));
                                $this->db->where("id", $id);
                                $this->db->update("farma.m_brg");
                                if ($this->db->trans_status() === FALSE) {
                                    $err = $this->db->error();
                                    throw new Exception(" Kesalahan 002: " . $this->apps->err_code($err['message']));
                                }
                            }else{
                                // Insert barang baru
                                $dt_obat['ktg_id'] = $ktg_id;
                                $dt_obat['sat_id'] = $sat_id;
                                $dt_obat['kd'] = $this->get_kode($ktg_id);
                                $dt_obat['nm'] = ucwords(strtolower($nm));
                                $dt_obat['stk_min'] = "1";
                                $this->db->insert("farma.m_brg", $dt_obat);
                                $id = $this->db->insert_id();
                                if ($this->db->trans_status() === FALSE) {
                                    $err = $this->db->error();
                                    throw new Exception(" Kesalahan 003 : " . $this->apps->err_code($err['message']));
                                }
                            }
                            // End master data barang
                            
                            // Begin harga barang
                            $m_hrg_id = "";
                            $query = $this->db->get_where("farma.m_hrg", array("brg_id" => $id, "jns" => $jns, "lks_id" => $lks_id))->row();
                            if(isset($query)){
                                $m_hrg_id = $query->id;
                            }
                            if($m_hrg_id){
                               // Mengupdate harga barang by ID
                                $this->db->set("ps_hrg", (float) $ps_hrg);
                                $this->db->set("hrg_sbp", round((float) $hrg_sbp));
                                $this->db->set("hrg_stp", round((float) $hrg_stp));
                                $this->db->set("tgl_upd", date("Y-m-d H:i:s"));
                                $this->db->where("id", (float) $m_hrg_id);
                                $this->db->update("farma.m_hrg");
                                if ($this->db->trans_status() === FALSE) {
                                    $err = $this->db->error();
                                    throw new Exception(" Kesalahan 004 : " . $this->apps->err_code($err['message']));
                                }
                            }else{
                                // Insert harga barang baru
                                $this->db->set("brg_id", $id);
                                $this->db->set("jns", $jns);
                                $this->db->set("lks_id", $lks_id);
                                $this->db->set("ps_hrg", (float) $ps_hrg);
                                $this->db->set("hrg_sbp", (float) $hrg_sbp);
                                $this->db->set("hrg_stp", (float) $hrg_stp);
                                $this->db->set("tgl_upd", date("Y-m-d H:i:s"));
                                $this->db->insert("farma.m_hrg");
                                $id = $this->db->insert_id();
                                if ($this->db->trans_status() === FALSE) {
                                    $err = $this->db->error();
                                    throw new Exception(" Kesalahan 005 : " . $this->apps->err_code($err['message']));
                                }
                            }
                            // End harga barang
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
    
    public function select_detail_barang($param) {
        $this->db->select("m_brg.id, m_brg.kd, m_brg.nm, m_brg.sat_id,  m_sat.kd AS nm_sat");
        $this->db->where('m_brg.id', $param);
        $this->db->join("farma.m_sat", "m_sat.id = m_brg.sat_id");
        $query = $this->db->get('farma.m_brg');
        return $query->result_array();
    }
    
    private function get_kode($ktg_id) {
        $query = $this->db->get_where("farma.m_brg", array("substring(kd,1,3)" => str_pad($ktg_id, 3, "0", STR_PAD_LEFT)));
        $jml = $query->num_rows();
        if ($jml>0) {
            $kode_final = "";
            $no = 1;
            for ($x = 0; $x <= $jml; $x++) {
                // Melakukan cek kode secara berurutan apakah ada kode yang kosong atau tidak
                $kode_awal = str_pad($ktg_id, 3, "0", STR_PAD_LEFT);
                $kode_final = $kode_awal . str_pad($no, 5, "0", STR_PAD_LEFT);
                $rows = $this->db->get_where("farma.m_brg", array('kd' => $kode_final))->num_rows();
                if ($rows == 0) {
                    // Jika ada kode akun yang belum dipake maka akan dikembalikan sebagai result
                    return $kode_final;
                }
                $no++;
            }
            return str_pad($ktg_id, 3, "0", STR_PAD_LEFT) . str_pad($no, 5, "0", STR_PAD_LEFT);
        } else {
            return str_pad($ktg_id, 3, "0", STR_PAD_LEFT) . "00001";
        }
    }
    
    public function submit_satuan() {
        try {
            $array = $this->input->post();
            if (empty($array['id'])) {
                if ($this->rbac->module_access('add') === false) {
                    throw new Exception('Anda tidak berhak menambah data');
                }
                unset($array['id']);
                $resl = $this->db->insert('farma.trn_sat_brg', $array);
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Disimpan";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && empty ($array['stat'])) {
                if ($this->rbac->module_access('edit') === false) {
                    throw new Exception('Anda tidak berhak mengedit data');
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->update('farma.trn_sat_brg', $array);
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
                $resl = $this->db->delete('farma.trn_sat_brg');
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
                    $resl = $this->db->delete('farma.trn_sat_brg');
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

}
