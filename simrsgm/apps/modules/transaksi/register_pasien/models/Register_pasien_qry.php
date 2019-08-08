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
 * Description of Register_pasien_qry
 *
 * @author adi
 */
class Register_pasien_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function ref_m_kel_psn() {
        $this->db->where("s_aktif","1");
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
        $query = $this->db->get('rs.trn_daftar');
        return $query->result_array();
    }

    public function select_detail_pasien($id) {
        $qry = "select 
                        trn_daftar.kd as kd_tran
                        , trn_daftar.id
                        , m_psn.kd as kd_psn
                        , m_psn.nm as nm_psn
                        , m_psn.is_yayasan
                        , m_psn.jabatan
                        , m_psn.almt
                        , m_psn.telp
                        , m_poli.nm as nm_poli
                        , ref_askes.nm as nm_askes
                        , trn_daftar.tgl_trn as tgl_trn
                        , to_char(m_psn.tgl_lhr,'YYYY-MM-DD') as tgl_lhr
                        , to_char(trn_daftar.tgl_trn,'YYYY-MM-DD') as tgl_trn_id
                        , m_peg.nm as nm_peg
                        , CASE 
                            WHEN trn_daftar.stat = '1' THEN 'Menunggu'
                            WHEN trn_daftar.stat = '2' THEN 'Sedang Ditangani'
                            WHEN trn_daftar.stat = '3' THEN 'Selesai'
                            WHEN trn_daftar.stat = '99' THEN 'Dibatalkan'
                            END AS ket_stat
                        , trn_daftar.stat
                        , trn_daftar.ket_batal
                        , m_poli_center.nm as nm_poli_center
                        , m_poli_dept.nm as nm_poli_dept
                        , m_bng.nm as nm_bangsal
                        , trn_daftar.psn_id
                        , m_psn.jn_idn
                        , m_psn.no_idn
                        , m_psn.klmn
                        , m_psn.pend
                        , m_psn.kerja
                        , m_psn.agama
                        , ref_stat_nkh.nm AS nm_nkh
                        , CASE WHEN m_psn.gol_drh = 'X' THEN 'Tidak Tahu' ELSE m_psn.gol_drh END AS gol_drh
                        , ref_id_kab.nama AS nm_kota
                        , ref_id_prov.nama AS nm_prov
                        , m_psn.ngr
                        , m_psn.pj_stat
                        , m_psn.pj_nm
                        , m_psn.pj_almt
                        , m_psn.pj_kerja
                        , m_psn.pj_telp
                    from rs.trn_daftar
                    join rs.m_poli on m_poli.id = trn_daftar.poli_id
                    left join rs.m_poli_center on m_poli_center.id = trn_daftar.poli_center_id
                    left join rs.m_poli_dept on m_poli_dept.id = trn_daftar.poli_dept_id
                    left join rs.m_bng on m_bng.id = trn_daftar.bng_id
                    left join rs.m_peg on m_peg.id = trn_daftar.peg_id
                    
                    join rs.m_psn on trn_daftar.psn_id = m_psn.id
                    left join rs.ref_stat_nkh on ref_stat_nkh.id = m_psn.stat_nkh
                    join rs.ref_askes on trn_daftar.askes_id = ref_askes.id
                    left join rs.ref_id_kab on ref_id_kab.id_kab = m_psn.id_kab
                    left join rs.ref_id_prov on ref_id_prov.id_prov = ref_id_kab.id_prov
                    WHERE trn_daftar.id = '{$id}'";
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
        $this->db->where("del","0");
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("id", 'DESC');
        $this->db->select('id, kd, nm, tmp_lhr, tgl_lhr, almt');
        $query = $this->db->get('rs.m_psn');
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
        if(!empty($nm)){
            $data = array("CONCAT('<a href=\"#\" onclick=\"load_url(''".  site_url('register_pasien/rm_lama/?id=') ."',id,''',''Registrasi Pasien Lama'', ''Registrasi pasien yang sudah terdaftar'')\" class=\"btn btn-primary btn-sm btn-pilih\"><i class=\"flaticon-user\"></i> Pilih</a>') pilih",
                "kd",
                "nm",
                "to_char(tgl_lhr,'DD-MM-YYYY') tgl_lhr",
                "almt",);
            $this->db->select($data);
            $this->db->where("del","0");
            $this->db->where("( LOWER(nm) like '%" . strtolower($nm) . "%' )");
            
            $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($nm) . "' then 1
                                when LOWER(nm) like '" . strtolower($nm) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($nm) . "' then 3
                                else 4 end");
            $query = $this->db->get('rs.m_psn');
            if($query->num_rows() > 0){
                $res = $query->result_array();
                $this->load->library('table');
                $this->table->set_heading(array('Pilih', 'No. RM', 'Nama','Tanggal Lahir', 'Alamat'));
                $template = array(
                        'table_open'            => '<table class="table table-bordered table-condensed table-hover table-datapasien">',

                        'thead_open'            => '<thead>',
                        'thead_close'           => '</thead>',

                        'heading_row_start'     => '<tr>',
                        'heading_row_end'       => '</tr>',
                        'heading_cell_start'    => '<th>',
                        'heading_cell_end'      => '</th>',

                        'tbody_open'            => '<tbody>',
                        'tbody_close'           => '</tbody>',

                        'row_start'             => '<tr>',
                        'row_end'               => '</tr>',
                        'cell_start'            => '<td>',
                        'cell_end'              => '</td>',

                        'row_alt_start'         => '<tr>',
                        'row_alt_end'           => '</tr>',
                        'cell_alt_start'        => '<td>',
                        'cell_alt_end'          => '</td>',

                        'table_close'           => '</table>'
                );

                $this->table->set_template($template);
                return $this->table->generate($res);
            }else{
                return '-';
            }    
        }else{
            return '-';
        }
        
    }
    
    public function get_m_peg() {
        $q = $this->input->get('q');
        $peg_id = $this->input->get('peg_id');
        $poli_id = $this->input->get('poli_id');
        $kel_psn = $this->input->get('kel_psn');
        if(strpos($kel_psn, "BKGN") === false){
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

    public function submit_baru() {
        try {
            $reg_id = 0;
            $array = $this->input->post();
            $this->db->trans_begin();
            $array['tgl_lhr'] = $this->apps->dateMask($array['tgl_lhr']);
            $pasien = array(
                'kd' => $this->generate_code(),
                'nm' => strtoupper($array['nm']),
                'kel_psn_id' => $array['kel_psn_id'],
                'psn_gol_id' => $array['psn_gol_id'],
                'is_yayasan' => (isset($array['is_yayasan'])) ? $array['is_yayasan'] : false,
                'is_yayasan_kel' => (isset($array['is_yayasan_kel'])) ? $array['is_yayasan_kel'] : false,
                'jabatan' => (isset($array['jabatan'])) ? $array['jabatan'] : '',
                'jn_idn' => $array['jn_idn'],
                'no_idn' => $array['no_idn'],
                'klmn' => $array['klmn'],
                'tmp_lhr' => strtoupper($array['tmp_lhr']),
                'tgl_lhr' => $array['tgl_lhr'],
                'stat_nkh' => $array['stat_nkh'],
                'agama' => $array['agama'],
                'gol_drh' => $array['gol_drh'],
                'pend' => $array['pend'],
                'stat_wn' => $array['stat_wn'],
                'almt' => strtoupper($array['almt']),
                'id_prov' => @$array['id_prov'],
                'id_kab' => @$array['id_kab'],
                'id_kec' => @$array['id_kec'],
                'id_kel' => @$array['id_kel'],
                'ngr' => strtoupper($array['ngr']),
                'kdps' => $array['kdps'],
                'telp' => $array['telp'],
                'kerja' => $array['kerja'],
                'pj_stat' => $array['pj_stat'],
                'pj_lain' => strtoupper($array['pj_lain']),
                'pj_nm' => strtoupper($array['pj_nm']),
                'pj_almt' => strtoupper($array['pj_almt']),
                'pj_telp' => $array['pj_telp'],
                'pj_kerja' => $array['pj_kerja'],
                'tgl_daftar' => date('Y-m-d H:i:s'),
                'user_id' => $this->session->userdata('userid'),
            );
            $this->db->insert('rs.m_psn', $pasien);
            $stat_rsgm = $this->submit_baru_rsgm($pasien);
            $psn_id = $this->db->insert_id();
            if(!$stat_rsgm){
                $this->db->trans_rollback();
                $err = $this->db->error();
                $this->title = "Kesalahan";
                $this->msg = " Kesalahan : Tidak dapat menginput pasien pada sistem lama";
                $this->state = "0";
            }
//            echo $this->db->last_query();
            if($array['poli_id']==="1"){
                // Jika poli mahasiswa
                $reg_id = $this->submit_poli($array,$psn_id,"RBM");
            }elseif(in_array($array['poli_id'], array("3", "4"))){
                // Jika poli spesialis
                $reg_id = $this->submit_poli($array,$psn_id,"RBS");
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
                    'peg_id' => $array['peg_id'],
                    'psn_id' => $array['psn_id'],
                    'poli_id' => $array['poli_id'],
                    'poli_center_id' => (isset($array['poli_center_id'])) ? $array['poli_center_id'] : null,
                    'poli_dept_id' => (isset($array['poli_dept_id'])) ? $array['poli_dept_id'] : null,
                    'bng_id' => (isset($array['bng_id'])) ? $array['bng_id'] : null,
//                    'tgl_trn' => date('Y-m-d H:i:s'),
                    'askes_id' => $array['askes_id'],
                    'no_askes' => @$array['no_askes'],
                    'stat' => '1',
                    'tgl_edit' => date('Y-m-d H:i:s'),
                    'user_id' => $this->session->userdata('userid'),
                );
                $this->db->where('id', $array['id']);
                $this->db->update('rs.trn_daftar', $pasien);
                $dt_keu = $this->db->get_where("rs.trn_keu_hd", array("ref_kd" => $array['kd']))->row();
                if($dt_keu){
                    
                    $this->db->set("peg_id", $array['peg_id']);
                    $this->db->set("psn_id", $array['psn_id']);
                    $this->db->where("id", $dt_keu->id);
                    $this->db->update("rs.trn_keu_hd");
                    
                    $dt_reg = $this->db->get_where("rs.trn_daftar", array("id" => $array['id']))->row();
                    if($dt_reg->bl=="b"){
                        // Jika sebelumnya pasien baru
                        if($array['poli_id']==="1"){
                            // Jika poli mahasiswa
                            $stat_reg = "RBM";
                        }elseif(in_array($array['poli_id'], array("3", "4"))){
                            // Jika poli spesialis
                            $stat_reg = "RBS";
                        } 
                    }else{
                        // Jika sebelumnya pasien lama
                        if($array['poli_id']==="1"){
                            // Jika poli mahasiswa
                            $stat_reg = "RLM";
                        }elseif(in_array($array['poli_id'], array("3", "4"))){
                            // Jika poli spesialis
                            $stat_reg = "RLS";
                        } 
                    }
            
                    $this->db->where("trn_hd_id", $dt_keu->id);
                    $this->db->where_in("item_jns", array("RBM","RBS","RLM","RLS"));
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
                        "item_nm" => "Registrasi Pasien",//$res_reg->nm,
                        "qty" => "1",
                        "batch" => '',
                        "hrg_sat" => $res_reg->fix_cost,
                        "disc_ps" => '0',
                        "ppn" => '0',
                        "sub_ttl" => $res_reg->fix_cost,
                    );
                    $this->db->insert("rs.trn_keu_dt", $datadetail);
                }
                else{
                    throw new Exception ("Data di keuangan tidak ada!");
                }
            } else {
                if($array['poli_id']==="1"){
                    // Jika poli mahasiswa
                    $reg_id = $this->submit_poli($array,null,"RLM");
                }elseif(in_array($array['poli_id'], array("3", "4"))){
                    // Jika poli spesialis
                    $reg_id = $this->submit_poli($array,null,"RLS");
                }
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
                'tgl_edit' => date('Y-m-d H:i:s'),
                'user_id' => $this->session->userdata('userid'),
            );
            $this->db->where('id', $array['id']);
            $this->db->update('rs.trn_daftar', $pasien);
            
            $qry_reg = $this->db->get_where("rs.trn_daftar", array("id" => $array['id'], ));
            if($qry_reg->num_rows()>0){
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

    private function submit_trn_keu($ref_kd, $peg_id, $psn_id, $stat_reg) {
        $this->db->trans_begin();
        if(!$stat_reg){
            // Jika pendaftaran di edit nama dokter atau pasien maka hanya mengupdate header tagihan saja
            $this->db->set("peg_id", $peg_id);
            $this->db->set("psn_id", $psn_id);
            $this->db->where("ref_kd", $ref_kd);
            $this->db->update("rs.trn_keu_hd");
        }else{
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
            
            // Mencari id poli
            $reg = $this->db->get_where("rs.trn_daftar", array("kd" => $ref_kd))->row();

            // Mencari tarif dasar pendaftaran disini
            $qry_reg = $this->db->get_where("rs.m_tarif_dasar", array("kd" => $stat_reg));
            $res_reg = $qry_reg->row();
            if (!isset($res_reg)) {
                throw new Exception("Tarif dasar pasien tidak ditemukan!");
            }
            
            if (!($reg)) {
                throw new Exception("Data registrasi tidak ditemukan!");
            }
            
            $datadetail = array(
                "trn_hd_id" => $trn_hd_id,
                "item_id" => ($reg->poli_id=="2") ? 3 : $reg->poli_id, // Jika poli umum maka akan dimasukkan ke poli spesialis
                "item_jns" => $stat_reg,
                "item_nm" => "Registrasi Pasien",//$res_reg->nm,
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

    private function submit_poli($array, $psn_id = null, $stat_reg) {
        $his_psn = $this->db->get_where("rs.trn_keu_hd", array("psn_id" => (!empty($psn_id)) ? $psn_id : $array['psn_id'], "s_aktif" => "1"))->num_rows();
        if($his_psn=="0"){
            if($stat_reg=="RLM" || $stat_reg=="RLS" || $stat_reg=="RLL"){
                $his_psn = "1";
            }
        }
        $pasien = array(
            'kd' => $this->generate_code_reg(),
            'psn_id' => (!empty($psn_id)) ? $psn_id : $array['psn_id'],
            'poli_id' => $array['poli_id'],
            'poli_center_id' => (isset($array['poli_center_id'])) ? $array['poli_center_id'] : null,
            'poli_dept_id' => (isset($array['poli_dept_id'])) ? $array['poli_dept_id'] : null,
            'bng_id' => (isset($array['bng_id'])) ? $array['bng_id'] : null,
            'tgl_trn' => date('Y-m-d H:i:s'),
            'askes_id' => $array['askes_id'],
            'no_askes' => @$array['no_askes'],
            'peg_id' => @$array['peg_id'],
            'bl' => ($his_psn=="0") ? "b" : "l",
            'tgl_add' => date('Y-m-d H:i:s'),
            'stat_tracer' => (isset($array['stat_tracer'])) ? $array['stat_tracer'] : 'true',
            'user_id' => $this->session->userdata('userid'),
        );
        $this->db->insert('rs.trn_daftar', $pasien);
        $reg_id = $this->db->insert_id();
        $this->submit_trn_keu($pasien['kd'], $pasien['peg_id'], $pasien['psn_id'], $stat_reg);
        if ($this->db->trans_status() === FALSE) {
            $err = $this->db->error();
            throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
        } else {
            return $reg_id;
        }
    }

    private function generate_code() {
        // Generate kode pasien di sistem baru
        // Sementara diganti dengan generate pasien sistem lama
//        $str = "SELECT max(kd) AS urut
//                    FROM rs.m_psn
//                WHERE length(kd) = 12";
//
//        $query = $this->db->query($str);
//        if ($query->num_rows() <> 0) {
//            //jika kode ternyata sudah ada.      
//            $data = $query->row();
//            $kode = intval(substr($data->urut, 6, 10)) + 1;
//        } else {
//            //jika kode belum ada      
//            $kode = 1;
//        }
//        $res = date('y-m-') . str_pad($kode, 6, "0", STR_PAD_LEFT);
//        return $res;
        
        $dbrsgm = $this->load->database("rsgm", true);
        $str = "SELECT max(idpasien) AS urut
                    FROM default_pasien";

        $query = $dbrsgm->query($str);
        $this->load->database("rsgm", false);
        if ($query->num_rows() > 0) {
            //jika kode ternyata sudah ada.      
            $data = $query->row();
            $kode = intval($data->urut) + 1;
        } else {
            //jika kode belum ada      
            $kode = 1;
        }
        $res = date('y-m-') . str_pad($kode, 6, "0", STR_PAD_LEFT);
        return $res;
    }

    private function generate_code_reg() {
        $kodejenistran = "REG";        
        $str = "SELECT max(substring(kd,10,8)) AS urut
                    FROM rs.trn_daftar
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

    private function submit_baru_rsgm($array){
        // Menambah data pasien pada sistem lama
        $kota = $this->db->get_where("rs.ref_id_kab",array("id_kab" => $array['id_kab']))->row();
        $provinsi = $this->db->get_where("rs.ref_id_prov",array("id_prov" => $array['id_prov']))->row();
        
        $data = array(
            "tanggal_daftar"=> $array['tgl_daftar']
            , "no_pasien"=> $array['kd']
            , "gelar"=> ""
            , "nama"=> $array['nm']
            , "identitas"=> $array['jn_idn']
            , "identitas_nomor"=> $array['no_idn']
            , "idkelompok"=> $array['kel_psn_id']
            , "tempat_lahir"=> $array['tmp_lhr']
            , "tanggal_lahir"=> $array['tgl_lhr']
            , "jenis_kelamin"=> $array['klmn']
            , "pendidikan"=> $array['pend']
            , "pekerjaan"=> $array['kerja']
            , "agama"=> $array['agama']
            , "warganegara"=> $array['stat_wn']
            , "status_pernikahan"=> $array['stat_nkh']
            , "goldarah"=> $array['gol_drh']
            , "penanggungjawab_status"=> $array['pj_stat']
            , "penanggungjawab_nama"=> $array['pj_nm']
            , "penanggungjawab_alamat"=> $array['pj_almt']
            , "penanggungjawab_kerja"=> $array['pj_kerja']
            , "alamat"=> $array['almt']
            , "kota"=> @$kota->nama
            , "provinsi"=> @$provinsi->nama
            , "negara"=> $array['ngr']
            , "kodepos"=> $array['kdps']
            , "telp"=> $array['telp']
        );
        
        $dbrsgm = $this->load->database("rsgm", true);
        $query = $dbrsgm->insert("default_pasien", $data);
        $this->load->database("rsgm", false);
        if($query){
            return true;
        }else{
            return false;
        }
    }
}
