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
 * Description of Register_pasien_luar_qry
 *
 * @author adi
 */
class Register_pasien_luar_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    // Begin Method Reference
    public function ref_m_kel_psn() {
        $this->db->where("s_aktif", "1");
        $this->db->order_by('urut', 'ASC');
        $query = $this->db->get('rs.m_kel_psn');
        return $query->result_array();
    }

    public function ref_pend() {
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get('rs.ref_pend');
        return $query->result_array();
    }

    public function m_gol_drh() {
        $this->db->order_by('urut', 'ASC');
        $query = $this->db->get('rs.m_gol_drh');
        return $query->result_array();
    }

    public function ref_stat_nkh() {
        $this->db->order_by('urut', 'ASC');
        $query = $this->db->get('rs.ref_stat_nkh');
        return $query->result_array();
    }

    public function ref_kerja() {
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get('rs.ref_kerja');
        return $query->result_array();
    }

    public function ref_askes() {
        $this->db->order_by('urut', 'ASC');
        $query = $this->db->get('rs.ref_askes');
        return $query->result_array();
    }

    public function select_data($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('rs.trn_rujukan');
        return $query->result_array();
    }
    
    public function get_m_radiografis() {
        $this->db->where('s_aktif', 't');
        $query = $this->db->get('rs.m_radiografis');
        return $query->result_array();
    }
    
    public function select_detail_pasien_luar($id) {
        $qry = "select 
                    trn_rujukan.kd as kd_tran
                    , trn_rujukan.id
                    , m_psn_luar.kd as kd_psn
                    , m_psn_luar.nm as nm_psn
                    , m_psn_luar.almt
                    , m_psn_luar.telp
                    , m_poli.nm as nm_poli
                    , trn_rujukan.tgl_add as tgl_trn
                    , to_char(m_psn_luar.tgl_lhr,'YYYY-MM-DD') as tgl_lhr
                    , to_char(trn_rujukan.tgl_add,'YYYY-MM-DD') as tgl_trn_id
                    , m_peg.nm as nm_peg
                    , CASE 
                        WHEN trn_rujukan.stat = '1' THEN 'Menunggu'
                        WHEN trn_rujukan.stat = '2' THEN 'Sedang Ditangani'
                        WHEN trn_rujukan.stat = '3' THEN 'Selesai'
                        WHEN trn_rujukan.stat = '99' THEN 'Dibatalkan'
                        END AS ket_stat
                    , trn_rujukan.stat
                    , trn_rujukan.ket_batal
                    , m_poli_center.nm as nm_poli_center
                    , m_poli_dept.nm as nm_poli_dept
                    , m_bng.nm as nm_bangsal
                    , trn_rujukan.psn_luar_id
                    , m_psn_luar.klmn
                    , trn_rujukan.nm_instansi
                    , trn_rujukan.nm_pengirim
                from rs.trn_rujukan
                join rs.m_poli on m_poli.id = trn_rujukan.poli_tuju_id
                left join rs.m_poli_center on m_poli_center.id = trn_rujukan.poli_center_id
                left join rs.m_poli_dept on m_poli_dept.id = trn_rujukan.poli_dept_id
                left join rs.m_bng on m_bng.id = trn_rujukan.bng_id
                left join rs.m_peg on m_peg.id = trn_rujukan.id_dpjp
                join rs.m_psn_luar on trn_rujukan.psn_luar_id = m_psn_luar.id
                WHERE trn_rujukan.id = '{$id}'";
        $query = $this->db->query($qry);
        return $query->result_array();
    }

    public function get_m_psn() {
        $q = $this->input->get('q');
        $psn_id = $this->input->get('psn_id');
        if ($psn_id) {
            $this->db->where('id', (int) $psn_id);
        } else {
            $this->db->where("(LOWER(REPLACE(kd,'-','')) like '%" . str_replace("-", "", strtolower($q)) . "%' OR LOWER(nm) like '%" . strtolower($q) . "%')");
        }
        $this->db->where("del", "0");
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("id", 'DESC');
        $this->db->select('id, kd, nm, tmp_lhr, tgl_lhr, almt');
        $query = $this->db->get('rs.m_psn_luar');
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => strtoupper($value['nm']),
                    'kd' => $value['kd'],
                    'tmp_lhr' => $value['tmp_lhr'],
                    'tgl_lhr' => $value['tgl_lhr'],
                    'almt' => $value['almt'],
                );
            }
            $data = array(
                'total_count' => $query->num_rows(),
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        } else {
            $d_arr[] = array(
                'id' => '',
                'text' => '',
                'kd' => '',
                'tmp_lhr' => '',
                'tgl_lhr' => '',
                'almt' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }

    public function get_m_psn_terdaftar() {
        $nm = $this->input->get('nm');
        if (!empty($nm)) {
            $data = array("CONCAT('<a href=\"#\" onclick=\"load_url(''" . site_url('register_pasien_luar/rm_lama/?id=') . "',id,''',''Registrasi Pasien Lama'', ''Registrasi pasien yang sudah terdaftar'')\" class=\"btn btn-primary btn-sm btn-pilih\"><i class=\"flaticon-user\"></i> Pilih</a>') pilih",
                "kd",
                "nm",
                "to_char(tgl_lhr,'DD-MM-YYYY') tgl_lhr",
                "almt",);
            $this->db->select($data);
            $this->db->where("del", "0");
            $this->db->where("( LOWER(nm) like '%" . strtolower($nm) . "%' )");

            $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($nm) . "' then 1
                                when LOWER(nm) like '" . strtolower($nm) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($nm) . "' then 3
                                else 4 end");
            $query = $this->db->get('rs.m_psn_luar');
            if ($query->num_rows() > 0) {
                $res = $query->result_array();
                $this->load->library('table');
                $this->table->set_heading(array('Pilih', 'No. RM', 'Nama', 'Tanggal Lahir', 'Alamat'));
                $template = array(
                    'table_open' => '<table class="table table-bordered table-condensed table-hover table-datapasien">',
                    'thead_open' => '<thead>',
                    'thead_close' => '</thead>',
                    'heading_row_start' => '<tr>',
                    'heading_row_end' => '</tr>',
                    'heading_cell_start' => '<th>',
                    'heading_cell_end' => '</th>',
                    'tbody_open' => '<tbody>',
                    'tbody_close' => '</tbody>',
                    'row_start' => '<tr>',
                    'row_end' => '</tr>',
                    'cell_start' => '<td>',
                    'cell_end' => '</td>',
                    'row_alt_start' => '<tr>',
                    'row_alt_end' => '</tr>',
                    'cell_alt_start' => '<td>',
                    'cell_alt_end' => '</td>',
                    'table_close' => '</table>'
                );

                $this->table->set_template($template);
                return $this->table->generate($res);
            } else {
                return '-';
            }
        } else {
            return '-';
        }
    }

    public function get_m_peg() {
        $q = $this->input->get('q');
        $peg_id = $this->input->get('peg_id');
        $poli_id = $this->input->get('poli_id');
        $kel_psn = $this->input->get('kel_psn');
        if (strpos($kel_psn, "BKGN") === false) {
            if ($poli_id == "1") {
                // Mahasiswa
                $this->db->where('users_groups.group_id', '3');
            } else {
                $this->db->where_in('users_groups.group_id', array('1', '2'));
            }
        }
        if ($peg_id) {
            $this->db->where('m_peg.id', (int) $peg_id);
        } else {
            $this->db->where("(LOWER(m_peg.nm) like '%" . strtolower($q) . "%' OR LOWER(m_peg.kd) like '%" . strtolower($q) . "%')");
        }
        $this->db->order_by("case
                                when LOWER(m_peg.nm) like '" . strtolower($q) . "' then 1
                                when LOWER(m_peg.nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(m_peg.nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("m_peg.kd");
        $this->db->select('m_peg.id, m_peg.ref_id, m_peg.kd,  m_peg.nm,users_groups.group_id');
        $this->db->join('rbac.users', 'm_peg.ref_id = users.id');
        $this->db->join('rbac.users_groups', 'users.id = users_groups.user_id');
        $query = $this->db->get('rs.m_peg');
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => ($value['group_id'] == "3") ? $value['kd'] . ' - ' . ucwords($value['nm']) : ucwords($value['nm']),
                    'kode' => $value['kd'],
                );
            }
            $data = array(
                'total_count' => $query->num_rows(),
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        } else {
            $d_arr[] = array(
                'id' => '',
                'text' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }

    // End Method Reference
    // Begin Method Transaction 
    public function submit_baru() {
        try {
            $array = $this->input->post();
            $this->db->trans_begin();
            $array['tgl_lhr'] = $this->apps->dateMask($array['tgl_lhr']);
            $pasien = array(
                'kd' => $this->generate_code(),
                'nm' => strtoupper($array['nm']),
                'kel_psn_id' => $array['kel_psn_id'],
                'klmn' => $array['klmn'],
                'tmp_lhr' => strtoupper($array['tmp_lhr']),
                'tgl_lhr' => $array['tgl_lhr'],
                'almt' => strtoupper($array['almt']),
                'nm_instansi' => strtoupper($array['nm_instansi']),
                'nm_pengirim' => $array['nm_pengirim'],
                'telp' => $array['telp'],
                'tgl_daftar' => date('Y-m-d H:i:s'),
                'user_id' => $this->session->userdata('userid'),
            );
            $this->db->insert('rs.m_psn_luar', $pasien);
            $psn_id = $this->db->insert_id();
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $err = $this->db->error();
                $this->title = "Kesalahan";
                $this->msg = " Kesalahan : Tidak dapat menginput pasien pada sistem lama";
                $this->state = "0";
            }
//            echo $this->db->last_query();
            $reg_id = $this->submit_poli($array, $psn_id, "RBL");

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $err = $this->db->error();
                $this->title = "Kesalahan";
                $this->msg = " Kesalahan : " . $this->apps->err_code($err['message']);
                $this->state = "0";
            } else {
                $this->db->trans_commit();
                $this->title = "Berhasil";
                $this->msg = "Data Berhasil Disimpan";
                $this->state = "1";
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
            'reg_id' => $reg_id,
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }

    public function submit_lama() {
        try {
            $reg_id = 0;
            $array = $this->input->post();
            $this->db->trans_begin();
            if (!empty($array['id'])) {
                $pasien = array(
                    'jenis_hrg_id' => '2',
                    'psn_luar_id' => (!empty($psn_id)) ? $psn_id : $array['psn_id'],
                    'nm_instansi' => strtoupper($array['nm_instansi']),
                    'nm_pengirim' => $array['nm_pengirim'],
                    'poli_tuju_id' => $array['poli_id'],
                    'poli_center_id' => (isset($array['poli_center_id'])) ? $array['poli_center_id'] : null,
                    'poli_dept_id' => (isset($array['poli_dept_id'])) ? $array['poli_dept_id'] : null,
                    'bng_id' => (isset($array['bng_id'])) ? $array['bng_id'] : null,
                    'id_dpjp' => @$array['peg_id'],
                    'stat' => '1',
                    'tgl_update' => date('Y-m-d H:i:s'),
                    'user_id' => $this->session->userdata('userid'),
                );
                $this->db->where('id', $array['id']);
                $this->db->update('rs.trn_rujukan', $pasien);
                $dt_keu = $this->db->get_where("rs.trn_keu_hd", array("ref_kd" => $array['kd']))->row();
                if ($dt_keu) {

                    $this->db->set("peg_id", $array['peg_id']);
                    $this->db->set("psn_id", $array['psn_id']);
                    $this->db->where("id", $dt_keu->id);
                    $this->db->update("rs.trn_keu_hd");

                    $dt_reg = $this->db->get_where("rs.trn_rujukan", array("id" => $array['id']))->row();
                    if ($dt_reg->bl == "b") {
                        $stat_reg = "RBL";
                    } else {
                        $stat_reg = "RLL";
                    }

                    $this->db->where("trn_hd_id", $dt_keu->id);
                    $this->db->where_in("item_jns", array("RBL", "RLL"));
                    $this->db->delete("rs.trn_keu_dt");

                    // Mencari tarif dasar pendaftaran disini
                    $qry_reg = $this->db->get_where("rs.m_tarif_dasar", array("kd" => $stat_reg));
                    $res_reg = $qry_reg->row();
                    if (!isset($res_reg)) {
                        throw new Exception("Tarif dasar pasien tidak ditemukan!");
                    }
                    $datadetail = array(
                        "trn_hd_id" => $dt_keu->id,
                        "item_id" => $res_reg->id,
                        "item_jns" => $stat_reg,
                        "item_nm" => "Registrasi Pasien Luar", //$res_reg->nm,
                        "qty" => "1",
                        "batch" => '',
                        "hrg_sat" => $res_reg->fix_cost,
                        "disc_ps" => '0',
                        "ppn" => '0',
                        "sub_ttl" => $res_reg->fix_cost,
                    );
                    $this->db->insert("rs.trn_keu_dt", $datadetail);
                } else {
                    throw new Exception("Data di keuangan tidak ada!");
                }
            } 
            else {
                $reg_id = $this->submit_poli($array, null, "RLL");
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $err = $this->db->error();
                $this->title = "Kesalahan";
                $this->msg = " Kesalahan : " . $this->apps->err_code($err['message']);
                $this->state = "0";
            } else {
                $this->db->trans_commit();
                $this->title = "Berhasil";
                $this->msg = "Data Berhasil Disimpan";
                $this->state = "1";
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->title = "Kesalahan";
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => $this->title,
            'msg' => $this->msg,
            'state' => $this->state,
            'reg_id' => $reg_id,
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }

    public function submit_batal() {
        try {
            $array = $this->input->post();
            $this->db->trans_begin();
            $pasien = array(
                'ket_batal' => $array['ket_batal'],
                'stat' => '99',
                'tgl_update' => date('Y-m-d H:i:s'),
                'user_id' => $this->session->userdata('userid'),
            );
            $this->db->where('id', $array['id']);
            $this->db->update('rs.trn_rujukan', $pasien);

            $qry_reg = $this->db->get_where("rs.trn_rujukan", array("id" => $array['id'],));
            if ($qry_reg->num_rows() > 0) {
                $res_reg = $qry_reg->row();
                $kd_reg = $res_reg->kd;
                // Jika dibatalkan maka akan mengupdate transaksi keuangan menjadi -1
                $this->db->set("s_aktif", "-1");
                $this->db->set("tgl_add", date("Y-m-d H:i:s"));
                $this->db->set("user_id", $this->session->userdata('userid'));
                $this->db->where("ref_kd", $kd_reg);
                $this->db->update("rs.trn_keu_hd");
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $err = $this->db->error();
                $this->title = "Kesalahan";
                $this->msg = " Kesalahan : " . $this->apps->err_code($err['message']);
                $this->state = "0";
            } else {
                $this->db->trans_commit();
                $this->title = "Berhasil";
                $this->msg = "Data Berhasil Disimpan";
                $this->state = "1";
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

    private function submit_poli($array, $psn_id = null, $stat_reg) {
        $his_psn = $this->db->get_where("rs.trn_rujukan", array("psn_luar_id" => (!empty($psn_id)) ? $psn_id : $array['psn_id']))->num_rows();
        $pasien = array(
            'kd' => $this->generate_code_rujukan(),
            'jenis_hrg_id' => '2',
            'psn_luar_id' => (!empty($psn_id)) ? $psn_id : $array['psn_id'],
            'nm_instansi' => strtoupper($array['nm_instansi']),
            'nm_pengirim' => $array['nm_pengirim'],
            'poli_tuju_id' => $array['poli_id'],
            'poli_center_id' => (isset($array['poli_center_id'])) ? $array['poli_center_id'] : null,
            'poli_dept_id' => (isset($array['poli_dept_id'])) ? $array['poli_dept_id'] : null,
            'bng_id' => (isset($array['bng_id'])) ? $array['bng_id'] : null,
            'id_dpjp' => @$array['peg_id'],
            'bl' => ($his_psn=="0") ? "b" : "l",
            'stat' => '1',
            'tgl_add' => date('Y-m-d H:i:s'),
            'user_id' => $this->session->userdata('userid'),
        );
        $this->db->insert('rs.trn_rujukan', $pasien);
        $reg_id = $this->db->insert_id();
        $this->submit_trn_keu($pasien['kd'], $pasien['id_dpjp'], $pasien['psn_luar_id'], $stat_reg);
        if ($this->db->trans_status() === FALSE) {
            $err = $this->db->error();
            throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
        } else {
            return $reg_id;
        }
    }

    private function submit_trn_keu($ref_kd, $peg_id, $psn_id, $stat_reg) {
        $this->db->trans_begin();
        if (!$stat_reg) {
            // Jika pendaftaran di edit nama dokter atau pasien maka hanya mengupdate header tagihan saja
            $this->db->set("peg_id", $peg_id);
            $this->db->set("psn_id", $psn_id);
            $this->db->where("ref_kd", $ref_kd);
            $this->db->update("rs.trn_keu_hd");
        } else {
            $dataheader = array(
                "kd" => $this->generate_code_bill(),
                "ref_kd" => $ref_kd,
                "peg_id" => $peg_id,
                "psn_id" => $psn_id,
                "tgl_trn" => date("Y-m-d H:i:s"),
                "tgl_add" => date("Y-m-d H:i:s"),
                "jns" => "300",
                "user_id" => $this->session->userdata('userid'),
            );

            $this->db->insert("rs.trn_keu_hd", $dataheader);
            $trn_hd_id = $this->db->insert_id();

            // Mencari tarif dasar pendaftaran disini
            $qry_reg = $this->db->get_where("rs.m_tarif_dasar", array("kd" => $stat_reg));
            $res_reg = $qry_reg->row();
            if (!isset($res_reg)) {
                throw new Exception("Tarif dasar pasien tidak ditemukan!");
            }
            $datadetail = array(
                "trn_hd_id" => $trn_hd_id,
                "item_id" => $res_reg->id,
                "item_jns" => $stat_reg,
                "item_nm" => "Registrasi Pasien Luar", //$res_reg->nm,
                "qty" => "1",
                "batch" => '',
                "hrg_sat" => $res_reg->fix_cost,
                "disc_ps" => '0',
                "ppn" => '0',
                "sub_ttl" => $res_reg->fix_cost,
            );
            $this->db->insert("rs.trn_keu_dt", $datadetail);
        }

        if ($this->db->trans_status() === FALSE) {
            $err = $this->db->error();
            $this->db->trans_rollback();
            throw new Exception(" Error : " . $this->apps->err_code($err['message']));
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    private function generate_code() {
        // Generate kode pasien untuk pasien luar
        $str = "SELECT max(substr(kd,7,4)) AS urut
                    FROM rs.m_psn_luar
                WHERE substr(kd,1,6) = to_char(now(),'YYMMDD')";

        $query = $this->db->query($str);
        if ($query->num_rows() <> 0) {
            //jika kode ternyata sudah ada.      
            $data = $query->row();
            $kode = intval($data->urut) + 1;
        } else {
            //jika kode belum ada      
            $kode = 1;
        }
        $res = date('ymd') . str_pad($kode, 4, "0", STR_PAD_LEFT);
        return $res;
    }

    private function generate_code_rujukan() {
        $kodejenistran = "RJK";
        $str = "SELECT max(substring(kd,10,8)) AS urut
                    FROM rs.trn_rujukan
                WHERE substring(kd,1,9) = '" . $kodejenistran . date('ymd') . "'";
        $query = $this->db->query($str);
        if ($query->num_rows() <> 0) {
            //jika kode ternyata sudah ada.      
            $data = $query->row();
            $kode = intval($data->urut) + 1;
        } else {
            //jika kode belum ada      
            $kode = 1;
        }
        $res = $kodejenistran . date('ymd') . str_pad($kode, 4, "0", STR_PAD_LEFT);
        return $res;
    }

    private function generate_code_bill() {
        $str = "SELECT max(substring(kd,7,8)) AS urut
                    FROM rs.trn_keu_hd
                WHERE substring(kd,1,6) = '" . date('ymd') . "'";
        $query = $this->db->query($str);
        if ($query->num_rows() <> 0) {
            //jika kode ternyata sudah ada.      
            $data = $query->row();
            $kode = intval($data->urut) + 1;
        } else {
            //jika kode belum ada      
            $kode = 1;
        }
        $res = date('ymd') . str_pad($kode, 4, "0", STR_PAD_LEFT);
        return $res;
    }

    // End Method Transaction 
}
