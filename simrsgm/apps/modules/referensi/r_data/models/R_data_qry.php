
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
 * Description of R_data_qry
 *
 * @author adi
 */
class R_data_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function get_prov() {
        $q = $this->input->get('q');
        $id_prov = $this->input->get('id_prov');
        if ($id_prov) {
            $this->db->where('id_prov', $id_prov);
        } else {
            $this->db->like('LOWER(nama)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nama) like '" . strtolower($q) . "' then 1
                                when LOWER(nama) like '" . strtolower($q) . "%' then 2
                                when LOWER(nama) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nama");
        $query = $this->db->get('rs.ref_id_prov');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id_prov'],
                    'text' => $value['nama'],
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

    public function get_kab() {
        $q = $this->input->get('q');
        $id_prov = $this->input->get('id_prov');
        $id_kab = $this->input->get('id_kab');
        if ($id_kab) {
            $this->db->where('id_prov', $id_prov);
            $this->db->where('id_kab', $id_kab);
        } else {
            $this->db->where('id_prov', $id_prov);
            $this->db->like('LOWER(nama)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nama) like '" . strtolower($q) . "' then 1
                                when LOWER(nama) like '" . strtolower($q) . "%' then 2
                                when LOWER(nama) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nama");
        $query = $this->db->get('rs.ref_id_kab');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id_kab'],
                    'text' => $value['nama'],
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

    public function get_kec() {
        $q = $this->input->get('q');
        $id_kab = $this->input->get('id_kab');
        $id_kec = $this->input->get('id_kec');
        if ($id_kec) {
            $this->db->where('id_kab', $id_kab);
            $this->db->where('id_kec', $id_kec);
        } else {
            $this->db->where('id_kab', $id_kab);
            $this->db->like('LOWER(nama)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nama) like '" . strtolower($q) . "' then 1
                                when LOWER(nama) like '" . strtolower($q) . "%' then 2
                                when LOWER(nama) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nama");
        $query = $this->db->get('rs.ref_id_kec');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id_kec'],
                    'text' => $value['nama'],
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

    public function get_kel() {
        $q = $this->input->get('q');
        $id_kec = $this->input->get('id_kec');
        $id_kel = $this->input->get('id_kel');
        if ($id_kel) {
            $this->db->where('id_kec', $id_kec);
            $this->db->where('id_kel', $id_kel);
        } else {
            $this->db->where('id_kec', $id_kec);
            $this->db->like('LOWER(nama)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nama) like '" . strtolower($q) . "' then 1
                                when LOWER(nama) like '" . strtolower($q) . "%' then 2
                                when LOWER(nama) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nama");
        $query = $this->db->get('rs.ref_id_kel');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id_kel'],
                    'text' => $value['nama'],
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

    public function get_m_poli() {
        $q = $this->input->get('q');
        $poli_id = $this->input->get('poli_id');
        $not_in = $this->input->get('not_in');
        $tipe = $this->input->get('tipe');
        if ($poli_id) {
            $this->db->where('id', (int) $poli_id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        if($not_in){
            $not_where = explode(",", $not_in);
            foreach ($not_where as $value) {
                $this->db->where("id <>", $value);
            }
        }
        if(!$tipe){
            $this->db->where('jns', 'POLI');
        }
        $this->db->where('s_aktif', "1");
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("urut");
        $query = $this->db->get('rs.m_poli');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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

    public function get_m_poli_center() {
        $q = $this->input->get('q');
        $poli_id = $this->input->get('poli_id');
        $poli_center_id = $this->input->get('poli_center_id');
        if ($poli_center_id) {
            $this->db->where('id',(int)  $poli_center_id);
            $this->db->where('poli_id',(int)  $poli_id);
        } else {
            $this->db->where('poli_id',(int) $poli_id);
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->where('stat', '1');
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("kd");
        $query = $this->db->get('rs.m_poli_center');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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

    public function get_m_poli_dept() {
        $q = $this->input->get('q');
        $poli_center_id = $this->input->get('poli_center_id');
        $poli_dept_id = $this->input->get('poli_dept_id');
        if ($poli_dept_id) {
            $this->db->where('id', (int) $poli_dept_id);
            $this->db->where('poli_center_id', (int) $poli_center_id);
        } else {
            $this->db->where('poli_center_id',(int)  $poli_center_id);
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->where('stat', '1');
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("kd");
        $query = $this->db->get('rs.m_poli_dept');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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

    public function get_m_bng() {
        $q = $this->input->get('q');
        $bng_id = $this->input->get('bng_id');
        $poli_id = $this->input->get('poli_id');
        if ($bng_id) {
            $this->db->where('id', (int) $bng_id);
            $this->db->where('poli_id', (int) $poli_id);
        } else {
            $this->db->where('poli_id', (int) $poli_id);
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("kd");
        $query = $this->db->get('rs.m_bng');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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
    
    public function get_m_sisi_gigi() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', (int) $id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("urut");
        $query = $this->db->get('rs.m_sisi_gigi');
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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
    
    public function get_m_diag() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', (int) $id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nm");
        $query = $this->db->get('rs.m_diag');
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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
    
    public function get_m_trp_gigi() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        $id_dpjp = ""; //$this->input->get('id_dpjp');
        $poli_id = $this->input->get('poli_id');
        if ($id) {
            $this->db->where('m_trp_gigi.id', (int) $id);
        } else {
            $this->db->like('LOWER(m_trp_gigi.nm)', strtolower($q));
        }
        if($poli_id){
            if(strpos($poli_id, ",")>0){
                $poli = explode(",", $poli_id);
                $this->db->where_in("m_tarif_trp_gigi.poli_id", $poli);
                $this->db->join("rs.m_tarif_trp_gigi", "m_tarif_trp_gigi.trp_gigi_id = m_trp_gigi.id");
            }else{
                $this->db->where("m_tarif_trp_gigi.poli_id", $poli_id);
                $this->db->join("rs.m_tarif_trp_gigi", "m_tarif_trp_gigi.trp_gigi_id = m_trp_gigi.id");
            }
        }
//        if($id_dpjp){
//            $this->db->join(" (SELECT * FROM rs.trn_peg_trp WHERE peg_id = {$id_dpjp}) AS trn_peg_trp "
//                    , " trn_peg_trp.trp_gigi_id = m_trp_gigi.id","LEFT");
//        }
        $this->db->order_by("case
                                when LOWER(m_trp_gigi.nm) like '" . strtolower($q) . "' then 1
                                when LOWER(m_trp_gigi.nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(m_trp_gigi.nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("m_trp_gigi.nm");
        $this->db->select("m_trp_gigi.id, m_trp_gigi.nm");
        //, m_trp_gigi.is_general, trn_peg_trp.trp_gigi_id
        $this->db->group_by("m_trp_gigi.id, m_trp_gigi.nm, 
                            case
                                when LOWER(m_trp_gigi.nm) like '" . strtolower($q) . "' then 1
                                when LOWER(m_trp_gigi.nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(m_trp_gigi.nm) like '%" . strtolower($q) . "' then 3
                            else 4 end");
        //, m_trp_gigi.is_general, trn_peg_trp.trp_gigi_id
        $query = $this->db->get('rs.m_trp_gigi');
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            $d_arr = array();
            foreach ($res as $value) {
//                if($id_dpjp){
//                    if($value['is_general']=="t"){
//                        $d_arr[] = array(
//                            'id' => $value['id'],
//                            'text' => $value['nm'],
//                        ); 
//                    }elseif($value['trp_gigi_id']!==null){
//                        $d_arr[] = array(
//                            'id' => $value['id'],
//                            'text' => $value['nm'],
//                        );
//                    }
//                }else{
//                    $d_arr[] = array(
//                        'id' => $value['id'],
//                        'text' => $value['nm'],
//                    );
//                }
                
                    $d_arr[] = array(
                        'id' => $value['id'],
                        'text' => $value['nm'],
                    );
            }
            $data = array(
                'total_count' => count($d_arr),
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

    public function get_ref_perawat() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('m_peg.id', (int) $id);
        } else {
            $this->db->where("LOWER(m_peg.nm) like '%" . strtolower($q) . "%'");
        }
        
        $this->db->order_by("case
                                when LOWER(m_peg.nm) like '" . strtolower($q) . "' then 1
                                when LOWER(m_peg.nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(m_peg.nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->select("m_peg.id, m_peg.nm");
        $this->db->join("rbac.users", "users.id = m_peg.ref_id");
        $this->db->join("rbac.users_groups", "users_groups.user_id = users.id");
        $this->db->join("rbac.groups", "users_groups.group_id = groups.id");
        
        $this->db->where("users_groups.group_id <>", "1");
        $this->db->where("users_groups.group_id <>", "2");
        $this->db->where("m_peg.del", "false");
        $this->db->where("users.username !~ '[0-9]'");
        $this->db->order_by("m_peg.nm","asc");
        $query = $this->db->get("rs.m_peg");
        
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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

    public function get_ref_dokter() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('m_peg.id', (int) $id);
        } else {
            $this->db->where("LOWER(m_peg.nm) like '%" . strtolower($q) . "%'");
        }
        
        $this->db->order_by("case
                                when LOWER(m_peg.nm) like '" . strtolower($q) . "' then 1
                                when LOWER(m_peg.nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(m_peg.nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->select("m_peg.id, m_peg.nm");
        $this->db->join("rbac.users", "users.id = m_peg.ref_id");
        $this->db->join("rbac.users_groups", "users_groups.user_id = users.id");
        $this->db->join("rbac.groups", "users_groups.group_id = groups.id");
        
        $this->db->where_in("users_groups.group_id", array("1","2"));
        $this->db->where("m_peg.id <>", "1");
        $this->db->where("m_peg.del", "false");
        $this->db->order_by("m_peg.nm","asc");
        $query = $this->db->get("rs.m_peg");
        
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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
    
    public function get_m_psn_gol() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
            $this->db->or_like('LOWER(ket)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nm");
        $query = $this->db->get('rs.m_psn_gol');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
                    'jns_kartu' => $value['jns_kartu'],
                    'ket' => $value['ket'],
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
                'jns_kartu' => '',
                'ket' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_m_ktg() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
            $this->db->or_like('LOWER(ket)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nm");
        $query = $this->db->get('farma.m_ktg');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
                    'ket' => $value['ket'],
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
                'ket' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_m_jns() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        $ktg_id = $this->input->get('ktg_id');
        if ($id) {
            $this->db->where('m_jns.id', $id);
        } else {
            $this->db->like('LOWER(m_jns.nm)', strtolower($q));
        }
        $this->db->where('m_jns.ktg_id', $ktg_id);
        $this->db->order_by("case
                                when LOWER(m_jns.nm) like '" . strtolower($q) . "' then 1
                                when LOWER(m_jns.nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(m_jns.nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("m_jns.nm");
        $this->db->select("m_jns.id, m_jns.nm, m_ktg.nm as nm_ktg");
        $this->db->join("farma.m_ktg","m_ktg.id = m_jns.ktg_id");
        $query = $this->db->get('farma.m_jns');
//        echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
                    'nm_ktg' => $value['nm_ktg'],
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
                'nm_ktg' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_m_sat() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(kd)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(kd) like '" . strtolower($q) . "' then 1
                                when LOWER(kd) like '" . strtolower($q) . "%' then 2
                                when LOWER(kd) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("kd");
        $query = $this->db->get('farma.m_sat');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['kd'],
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
    
    public function get_m_sat_trn() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        $brg_id = $this->input->get('brg_id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(kd)', strtolower($q));
        }
        
        $this->db->order_by("case
                                when LOWER(kd) like '" . strtolower($q) . "' then 1
                                when LOWER(kd) like '" . strtolower($q) . "%' then 2
                                when LOWER(kd) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("kd");
        $query = $this->db->get(" (SELECT 
                                        m_sat.id,
                                        m_sat.kd,
                                        '1' AS jml
                                        FROM farma.m_brg
                                      JOIN farma.m_sat 
                                              ON m_sat.id = m_brg.sat_id
                                      WHERE m_brg.id = '". intval($brg_id) ."'
                                      UNION ALL
                                      SELECT m_sat.id,
                                        m_sat.kd,
                                        trn_sat_brg.jml
                                      FROM farma.trn_sat_brg
                                      JOIN farma.m_sat 
                                              ON m_sat.id = trn_sat_brg.sat_id
                                      WHERE trn_sat_brg.brg_id = '". intval($brg_id) ."') m_sat");
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['kd'],
                    'jml' => $value['jml'],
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
                'jml' => '0',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_m_lks() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("kd");
        $query = $this->db->get('farma.m_lks');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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
    
    public function get_m_sup() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nm");
        $query = $this->db->get('farma.m_sup');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
                    'almt' => $value['almt'],
                    'telp' => $value['telp'],
                    'hp' => $value['hp'],
                    'pml' => $value['pml'],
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
                'almt' => '',
                'telp' => '',
                'hp' => '',
                'pml' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_m_psn() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        $kd = $this->input->get('kd');
        if ($kd) {
            $this->db->where('kd', $kd);
        } else if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nm");
        $query = $this->db->get('rs.m_psn');
//        echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
                    'almt' => $value['almt'],
                    'telp' => $value['telp'],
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
                'almt' => '',
                'telp' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_m_brg() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('m_brg.id', $id);
        } else {
            $this->db->like('LOWER(m_brg.nm)', strtolower($q));
        }
        $this->db->where("m_brg.s_aktif","1");
        $this->db->order_by("case
                                when LOWER(m_brg.nm) like '" . strtolower($q) . "' then 1
                                when LOWER(m_brg.nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(m_brg.nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("m_brg.nm");
        $this->db->select("m_brg.id, "
                . " m_brg.kd, "
                . " m_brg.nm, "
                . " CASE WHEN m_ktg.nm IS NULL THEN '-' ELSE m_ktg.nm END AS nm_ktg, "
                . " CASE WHEN m_jns.nm IS NULL THEN '-' ELSE m_jns.nm END AS nm_jns");
        $this->db->join("farma.m_ktg", "m_ktg.id = m_brg.ktg_id", "left");
        $this->db->join("farma.m_jns", "m_jns.id = m_brg.jns_id", "left");
        $query = $this->db->get('farma.m_brg');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
                    'kd' => $value['kd'],
                    'nm_ktg' => $value['nm_ktg'],
                    'nm_jns' => $value['nm_jns'],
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
                'nm_ktg' => '',
                'nm_jns' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_m_brg_stok() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('m_brg.id', $id);
        } else {
            $this->db->like('LOWER(m_brg.nm)', strtolower($q));
        }
        $this->db->where("m_brg.s_aktif","1");
        $this->db->order_by("case
                                when LOWER(m_brg.nm) like '" . strtolower($q) . "' then 1
                                when LOWER(m_brg.nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(m_brg.nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("m_brg.nm");
        $this->db->select("m_brg.id, "
                . " m_brg.kd, "
                . " m_brg.nm, "
                . " (CASE WHEN m_ktg.nm IS NULL THEN '-' ELSE m_ktg.nm END) AS nm_ktg, "
                . " (CASE WHEN m_jns.nm IS NULL THEN '-' ELSE m_jns.nm END) AS nm_jns, "
                . " (SUM(CASE WHEN trn_stok.qty IS NULL THEN 0 ELSE trn_stok.qty END) "
                . " - CASE WHEN resep.qty IS NULL THEN 0 ELSE resep.qty END"
                . " - CASE WHEN brg_keluar.qty IS NULL THEN 0 ELSE brg_keluar.qty END) AS qty, "
                . " (CASE WHEN sat_stok.kd IS NULL THEN m_sat.kd ELSE sat_stok.kd END) AS sat_kd, "
                . " (CASE WHEN sat_stok.id IS NULL THEN m_sat.id ELSE sat_stok.id END) AS sat_id");
        $this->db->join("farma.m_ktg", "m_ktg.id = m_brg.ktg_id", "left");
        $this->db->join("farma.m_jns", "m_jns.id = m_brg.jns_id", "left");
        $this->db->join("farma.m_sat", "m_sat.id = m_brg.sat_id", "left");
        $this->db->join("(SELECT * FROM farma.trn_stok WHERE lks_id='1' ) AS trn_stok", "trn_stok.brg_id = m_brg.id", "left");
        $this->db->join("farma.m_sat AS sat_stok", "sat_stok.id = trn_stok.sat_id", "left");
        // Mengurangi stok dari transaksi resep yang statusnya masih null
        $this->db->join("( SELECT trn_rsp_dt.brg_id, SUM(trn_rsp_dt.qty) AS qty
                            FROM farma.trn_rsp_hd
                          JOIN farma.trn_rsp_dt ON trn_rsp_dt.trn_rsp_hd_id = trn_rsp_hd.id
                          WHERE (trn_rsp_hd.s_aktif IS NULL OR trn_rsp_hd.s_aktif = '1')
                          AND trn_rsp_dt.is_racikan = 'FALSE'
                          GROUP BY trn_rsp_dt.brg_id ) AS resep", "resep.brg_id = m_brg.id", "left");
        // Mengurangi stok dari transaksi pengeluaran (penjualan, mutasi, retur beli) yang statusnya masih null
        $this->db->join("( SELECT trn_dt.brg_id, SUM( trn_dt.qty * CASE WHEN trn_sat_brg.jml IS NULL THEN 1 ELSE trn_sat_brg.jml END) AS qty
                            FROM farma.trn_hd
                          JOIN farma.trn_dt ON trn_dt.trn_hd_id = trn_hd.id
                          LEFT JOIN farma.trn_sat_brg 
                            ON trn_sat_brg.brg_id = trn_dt.brg_id
                            AND trn_sat_brg.sat_id = trn_dt.sat_id
                          WHERE trn_hd.s_aktif IS NULL OR trn_hd.s_aktif = '1'
                          AND trn_hd.jns like '2%'
                          GROUP BY trn_dt.brg_id ) AS brg_keluar", "brg_keluar.brg_id = m_brg.id", "left");
        $this->db->group_by("m_brg.nm, m_brg.id, m_brg.kd, m_brg.nm, m_ktg.nm"
                            . " , m_jns.nm, sat_stok.kd, m_sat.kd, sat_stok.id"
                            . " , m_sat.id, resep.qty, brg_keluar.qty");
        $query = $this->db->get('farma.m_brg');
//        echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
                    'kd' => $value['kd'],
                    'nm_ktg' => $value['nm_ktg'],
                    'nm_jns' => $value['nm_jns'],
                    'qty' => $value['qty'],
                    'sat_kd' => $value['sat_kd'],
                    'sat_id' => $value['sat_id'],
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
                'nm_ktg' => '',
                'nm_jns' => '',
                'qty' => '',
                'sat_kd' => '',
                'sat_id' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_m_brg_stok_tgl() {
        $q = $this->input->get('q');
        $brg_id = $this->input->get('brg_id');
        $tgl_exp = $this->input->get('tgl_exp');
        if ($brg_id && $tgl_exp) {
            $this->db->where("m_brg.id", $brg_id);
            $this->db->where("to_char(trn_stok.tgl_exp,'DD-MM-YYYY')", $tgl_exp);
        } else {
            $this->db->like('LOWER(m_brg.nm)', strtolower($q));
        }
        $this->db->where("m_brg.s_aktif","1");
        $this->db->where("trn_stok.lks_id", '1');
        $this->db->where(" trn_stok.qty - (CASE WHEN jml_minta.qty IS NULL 
                                    THEN 0 ELSE jml_minta.qty END) > ", "0");
        $this->db->order_by("case
                                when LOWER(m_brg.nm) like '" . strtolower($q) . "' then 1
                                when LOWER(m_brg.nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(m_brg.nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("m_brg.nm");
        $this->db->select("m_brg.id, "
                . " m_brg.kd, "
                . " m_brg.nm, "
                . " (CASE WHEN m_ktg.nm IS NULL THEN '-' ELSE m_ktg.nm END) AS nm_ktg, "
                . " (CASE WHEN m_jns.nm IS NULL THEN '-' ELSE m_jns.nm END) AS nm_jns, "
                . " (CASE WHEN trn_stok.qty IS NULL THEN 0 ELSE trn_stok.qty END
                     - CASE WHEN jml_minta.qty IS NULL THEN 0 ELSE jml_minta.qty END) AS qty, "
                . " (CASE WHEN sat_stok.kd IS NULL THEN m_sat.kd ELSE sat_stok.kd END) AS sat_kd, "
                . " (CASE WHEN sat_stok.id IS NULL THEN m_sat.id ELSE sat_stok.id END) AS sat_id,"
                . " trn_stok.tgl_exp,"
                . " trn_stok.batch,"
                . " trn_stok.uq_kd,"
                . " trn_stok.rak_id, "
                . " m_hrg.hrg_stp AS hrg_sat");
        $this->db->join("farma.m_ktg", "m_ktg.id = m_brg.ktg_id", "left");
        $this->db->join("farma.m_jns", "m_jns.id = m_brg.jns_id", "left");
        $this->db->join("farma.m_sat", "m_sat.id = m_brg.sat_id", "left");
        $this->db->join("(SELECT * FROM farma.trn_stok WHERE lks_id='1' ) AS trn_stok", "trn_stok.brg_id = m_brg.id", "left");
        $this->db->join("farma.m_sat AS sat_stok", "sat_stok.id = trn_stok.sat_id", "left");
        $this->db->join("(
                            SELECT trn_dt.brg_id
                               , trn_dt.tgl_exp
                               , trn_dt.sat_id
                               , trn_dt.qty 
                            FROM farma.trn_dt
                            JOIN farma.trn_hd ON trn_hd.id = trn_dt.trn_hd_id
                            WHERE trn_hd.s_aktif IS NULL
                                AND trn_hd.jns = '200'
                            ) AS jml_minta", "jml_minta.brg_id = trn_stok.brg_id
                               AND jml_minta.tgl_exp = trn_stok.tgl_exp", "left");
        $this->db->join("(
                            SELECT * 
                            FROM farma.m_hrg 
                            WHERE m_hrg.jns = 'UM' AND m_hrg.is_act = '1'
                         ) AS m_hrg", "m_hrg.brg_id = trn_stok.brg_id
                             AND m_hrg.lks_id = trn_stok.lks_id", "left");
        $query = $this->db->get('farma.m_brg');
//        echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
                    'kd' => $value['kd'],
                    'nm_ktg' => $value['nm_ktg'],
                    'nm_jns' => $value['nm_jns'],
                    'qty' => $value['qty'],
                    'sat_kd' => $value['sat_kd'],
                    'sat_id' => $value['sat_id'],
                    'tgl_exp' => $value['tgl_exp'],
                    'batch' => $value['batch'],
                    'uq_kd' => $value['uq_kd'],
                    'rak_id' => $value['rak_id'],
                    'hrg_sat' => $value['hrg_sat'],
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
                'nm_ktg' => '',
                'nm_jns' => '',
                'qty' => '',
                'sat_kd' => '',
                'sat_id' => '',
                'tgl_exp' => '',
                'batch' => '',
                'uq_kd' => '',
                'rak_id' => '',
                'hrg_sat' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_ref_jenis_hrg() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nm");
        $query = $this->db->get('rs.ref_jenis_hrg');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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
    
    public function get_m_radiografis() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nm");
        $query = $this->db->get('rs.m_radiografis');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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
    
    public function get_m_radiografis_poli() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        $jenis_hrg_id = $this->input->get('jenis_hrg_id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(nm)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("nm");
        $query = $this->db->get(" (SELECT m_radiografis.id
                                    , m_radiografis.kd, m_radiografis.nm
                                      FROM rs.m_radiografis
                                    JOIN rs.m_tarif_radiografis
                                      ON m_radiografis.id = radiografis_id
                                    WHERE m_radiografis.s_aktif = 'T'
                                    AND m_tarif_radiografis.jenis_hrg_id = '". intval($jenis_hrg_id)."')
                                  AS radiografis");
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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
    
    public function get_code_icd() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('ref_icd.code_icd', $id);
        } else {
            $this->db->where(" (LOWER(ref_icd.code_icd) like '%".strtolower($q)."%' "
                    . " OR LOWER(ref_icd.title_icd) like '%".strtolower($q)."%' "
                    . " OR LOWER(ref_icd.title_id) like '%".strtolower($q)."%') ");
        }
        
        $this->db->order_by("case
                                when LOWER(ref_icd.code_icd) like '" . strtolower($q) . "' then 1
                                when LOWER(ref_icd.code_icd) like '" . strtolower($q) . "%' then 2
                                when LOWER(ref_icd.code_icd) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("case
                                when LOWER(ref_icd.title_id) like '" . strtolower($q) . "' then 1
                                when LOWER(ref_icd.title_id) like '" . strtolower($q) . "%' then 2
                                when LOWER(ref_icd.title_id) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("case
                                when LOWER(ref_icd.title_icd) like '" . strtolower($q) . "' then 1
                                when LOWER(ref_icd.title_icd) like '" . strtolower($q) . "%' then 2
                                when LOWER(ref_icd.title_icd) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->select("ref_icd.code_icd, ref_icd.title_icd, ref_icd.title_id");
        $query = $this->db->get('rs.ref_icd');
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            $d_arr = array();
            foreach ($res as $value) {                
                    $d_arr[] = array(
                        'id' => $value['code_icd'],
                        'text' => $value['code_icd'],
                        'desc' => (!$value['title_id']) ? $value['title_icd'] : $value['title_id'],
                    );
            }
            $data = array(
                'total_count' => count($d_arr),
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        } else {
            $d_arr[] = array(
                'id' => '',
                'text' => '',
                'desc' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }
    
    public function get_m_rak_trn() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        $brg_id = $this->input->get('brg_id');
        if ($id) {
            $this->db->where('m_rak.id', $id);
        } else {
            $this->db->like('LOWER(m_rak.nm)', strtolower($q));
        }
        
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("m_rak.nm");
        $query = $this->db->get(" (
                                    SELECT 
                                        m_rak.id,
                                        m_rak.nm
                                        FROM farma.m_brg
                                      JOIN farma.m_rak 
                                              ON m_rak.id = m_brg.rak_id
                                      WHERE m_brg.id = '". intval($brg_id) ."'
                                      ) m_rak");
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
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
}
