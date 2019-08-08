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
 * Description of Trn_beli_qry
 *
 * @author adi
 */
class Trn_beli_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";
    protected $jns = "100";


    public function __construct() {
        parent::__construct();
    }

    public function edit_data() {
        $id = $this->input->post('id');
        $this->db->where('id', $id);
        $this->db->set('s_aktif','2');
        $stat = $this->db->update("farma.trn_hd");
        if ($stat) {
            $res = array(
                'data' => "1",
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        } else {
            $res = array(
                'data' => "0",
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        }
        return json_encode($res);
    }

    public function get_mstbarang() {
        $q = $this->input->post('q');
        $limit = $this->input->post('limit');
        $page = $this->input->post('page');
        $brg_id = $this->input->get('brg_id');
        $offset = ($page - 1) * $limit;
        
        if($brg_id){
            $this->db->where('brg_id',$brg_id);
        }else{
            $this->db->where(" ( LOWER(namabarang) like '%".strtolower($q)."%' "
                    . "OR LOWER(kodebarang) like '%".strtolower($q)."%' "
                    . "OR LOWER(kodebarcode) like '%".strtolower($q)."%') ");
        }
        $this->db->where('statusbarang', '1');
        $this->db->from("farma.m_brg");
        $ttl_count = $this->db->count_all_results();
        $this->db->limit($limit, $offset);

        if($brg_id){
            $this->db->where('brg_id',$brg_id);
        }else{
            $this->db->where(" ( LOWER(namabarang) like '%".strtolower($q)."%' "
                    . "OR LOWER(kodebarang) like '%".strtolower($q)."%' "
                    . "OR LOWER(kodebarcode) like '%".strtolower($q)."%') ");
        }
        
        $this->db->where('statusbarang', '1');
        $this->db->order_by('namabarang', 'ASC');
        $this->db->from("farma.m_brg");
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['brg_id'],
                    'text' => $value['namabarang'],
                    'kodebarang' => $value['kodebarang'],
                    'deskripsi' => $value['deskripsi'],
                    'berat' => $value['berat'],
                    'kodebarcode' => $value['kodebarcode'],
                    'namabarang' => $value['namabarang'],
                );
            }
            $data = array(
                'ttl_count' => $ttl_count,
                'incomplete_results' => true,
                'items' => $d_arr
            );
        } else {
            $d_arr[] = array(
                'id' => '',
                'text' => '',
                'kodebarang' => '',
                'kodebarcode' => '',
                'namabarang' => '',
            );

            $data = array(
                'ttl_count' => 0,
                'incomplete_results' => false,
                'items' => $d_arr
            );
        }
        $csrf_hash = $this->security->get_csrf_hash();
        $data['csrf_return'] = $csrf_hash;
        return json_encode($data);
    }

    public function get_suplier() {
        $q = $this->input->post('q');
        $krm_id = $this->input->post('krm_id');
        if($krm_id){
            $this->db->where('idsuplier', $krm_id);
        }else{
            $this->db->like('LOWER(namasuplier)', strtolower($q));
        }
        $this->db->where('statsuplier', '1');
        $query = $this->db->get('mstsuplier');
        //echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['idsuplier'],
                    'text' => $value['namasuplier'],
                    'namasuplier' => $value['namasuplier'],
                    'notelp' => $value['notelp'],
                    'pemilik' => $value['pemilik'],
                );
            }
            $data = array(
                'ttl_count' => $query->num_rows(),
                'incomplete_results' => true,
                'items' => $d_arr
            );
        } else {
            $d_arr[] = array(
                'id' => '',
                'text' => '',
                'namasuplier' => '',
                'notelp' => '',
                'pemilik' => '',
            );

            $data = array(
                'ttl_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
        }

        $csrf_hash = $this->security->get_csrf_hash();
        $data['csrf_return'] = $csrf_hash;
        return json_encode($data);
    }

    public function cek_transaksi() {
        $user_id = $this->session->userdata('userid');
        $this->db->select("trn_hd.id
                            , trn_hd.kd
                            , trn_hd.ref_kd
                            , trn_hd.krm_id
                            , trn_hd.trm_id
                            , trn_hd.ket
                            , to_char(trn_hd.tgl_trn,'dd-mm-yyyy') AS tgl_trn
                            , trn_hd.tgl_add
                            , trn_hd.jns
                            , trn_hd.s_aktif
                            , trn_hd.user_id
                            , trn_hd.is_krdt
                            , to_char(trn_hd.tgl_exp,'dd-mm-yyyy') AS tgl_exp
                            , m_sup.nm AS nm_sup");
        $this->db->where('trn_hd.user_id',$user_id);
        $this->db->where('trn_hd.jns',$this->jns);
        $this->db->where("( s_aktif IS NULL OR s_aktif = '2' )");
        $this->db->join('farma.m_sup', 'm_sup.id = trn_hd.krm_id');
        $query = $this->db->get('farma.trn_hd');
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

    public function edit_list() {
        $trn_dt_id = $this->input->post('trn_dt_id');
        $this->db->select("trn_dt.id
                            , trn_dt.rak_id
                            , trn_dt.brg_id
                            , trn_dt.batch
                            , to_char(trn_dt.tgl_exp,'dd-mm-yyyy') tgl_exp
                            , trn_dt.sat_id
                            , trn_dt.qty
                            , trn_dt.hrg_sat
                            , trn_dt.sub_ttl
                            , trn_dt.disc_rp
                            , trn_dt.disc_ps
                            , trn_dt.ppn
                            , trn_dt.sub_ttl
                            , m_brg.kd
                            , m_brg.nm
                            ");
        $this->db->where('trn_dt.id',$trn_dt_id);
        $this->db->join("farma.m_brg", 'm_brg.id = trn_dt.brg_id');
        $this->db->join("farma.m_rak", 'm_rak.id = trn_dt.rak_id');
        $query = $this->db->get("farma.trn_dt");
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

    public function hapus_list() {
        $trn_dt_id = $this->input->post('trn_dt_id');
        $this->db->delete("farma.trn_dt", array('id' => $trn_dt_id));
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

    public function cek_list() {
        $id = $this->input->post('id');
        $this->db->select("trn_dt.id AS trn_dt_id
                            , m_brg.kd
                            , m_brg.nm
                            , trn_dt.batch
                            , to_char(trn_dt.tgl_exp,'dd-mm-yyyy') tgl_exp
                            , trn_dt.qty
                            , trn_dt.hrg_sat
                            , trn_dt.disc_rp
                            , trn_dt.disc_ps
                            , trn_dt.ppn
                            , trn_dt.sub_ttl
                            , m_sat.kd AS kd_sat
                            ");
        $this->db->where('trn_dt.trn_hd_id',$id);
        $this->db->join("farma.m_brg", 'm_brg.id = trn_dt.brg_id');
        $this->db->join("farma.m_rak", 'm_rak.id = trn_dt.rak_id');
        $this->db->join("farma.m_sat", 'm_sat.id = trn_dt.sat_id');
        $this->db->order_by("trn_dt.id","asc");
        $query = $this->db->get("farma.trn_dt");
        $footer = $this->cek_footer($id);
        if ($query->num_rows() > 0) {
            $data = $query->result_array();
            $res = array(
                'data' => $data,
                'footer' => $footer,
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        } else {
            $res = array(
                'data' => "",
                'footer' => $footer,
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        }
        return json_encode($res);
    }

    public function update_list() {
        try {
            $array = $this->input->post();
            $array['jns'] = $this->jns;
//            $array['trm_id'] = '1';//$this->session->userdata('lks_id');
            if(empty($array['id'])){
                $this->db->trans_begin();
                
                $dataheader=array(
                    "kd" => $this->generate_kode_tran($array['jns']),
                    "ref_kd" => $array['ref_kd'],
                    "krm_id" => $array['krm_id'],
                    "trm_id" => $array['trm_id'],
                    "ket" => $array['ket'],
                    "tgl_trn" => $this->apps->dateConvert($array['tgl_trn']),
                    "tgl_add" => date("Y-m-d H:i:s"),
                    "jns" => $array['jns'],
                    "user_id" => $this->session->userdata('userid'),
                );
                
                $this->db->insert("farma.trn_hd",$dataheader);
                $trn_hd_id = $this->db->insert_id();
                $datadetail = array(
                    "trn_hd_id" => $trn_hd_id,
                    "brg_id" => $array['brg_id'],
                    "qty" => $array['qty'],
                    "sat_id" => $array['sat_id'],
                    "batch" => $array['batch'],
                    "hrg_sat" => $array['hrg_sat'],
                    "disc_ps" => $array['disc_ps'],
                    "ppn" => $array['ppn'],
                    "sub_ttl" => $array['sub_ttl'],
                    "rak_id" => $array['rak_id'],
                );
                
                $tgl_exp = $this->apps->dateConvert($array['tgl_exp']);
                if($tgl_exp && $array['tgl_exp']!==""){
                    $datadetail['tgl_exp'] = $tgl_exp;
                }
                $datadetail['uq_kd'] = $this->generate_kode_barcode($array['brg_id'], $tgl_exp);
                $this->db->insert("farma.trn_dt",$datadetail);
                
                // Update footer transaction start
                $this->db->where('trn_hd_id', $trn_hd_id);
                $this->db->delete("farma.trn_ft");
                
//                $datafooter = array(
//                    "trn_hd_id" => $array['id'],
//                    "ttl_ktr" => $array['ttl_ktr'],
//                    "disc_ps" => $array['t_disc_ps'],
//                    "disc_rp" => $array['t_disc_rp'],
//                    "ppn_ps" => $array['t_ppn_ps'],
//                    "ttl" => $array['ttl'],
//                );
//                $this->db->insert("farma.trn_ft",$datafooter);
                // Update footer transaction end
                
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
                    "ref_kd" => $array['ref_kd'],
                    "krm_id" => $array['krm_id'],
                    "trm_id" => $array['trm_id'],
                    "ket" => $array['ket'],
                    "tgl_trn" => $this->apps->dateConvert($array['tgl_trn']),
                    "jns" => $array['jns'],
                    "user_id" => $this->session->userdata('userid'),
                );
                
                $this->db->where('id', $array['id']);
                $this->db->update("farma.trn_hd",$dataheader);
                
                $datadetail = array(
                    "trn_hd_id" => $array['id'],
                    "brg_id" => $array['brg_id'],
                    "qty" => $array['qty'],
                    "sat_id" => $array['sat_id'],
                    "batch" => $array['batch'],
                    "hrg_sat" => $array['hrg_sat'],
                    "disc_ps" => $array['disc_ps'],
                    "ppn" => $array['ppn'],
                    "sub_ttl" => $array['sub_ttl'],
                    "rak_id" => $array['rak_id'],
                );

                $tgl_exp = $this->apps->dateConvert($array['tgl_exp']);
                if($tgl_exp && $array['tgl_exp']!==""){
                    $datadetail['tgl_exp'] = $tgl_exp;
                }
                
                if(!empty($array['trn_dt_id'])){
                    // Jika ada id trans detail maka akan mengupdate barang
                    $this->db->where('id', $array['trn_dt_id']);
                    $this->db->update("farma.trn_dt",$datadetail);
                }else{
                    // Jika tidak akan menambah barang barang
                    $this->db->set("uq_kd", $this->generate_kode_barcode($array['brg_id'], $tgl_exp));
                    $this->db->insert("farma.trn_dt",$datadetail);
                }

                // Update footer transaction start
                $this->db->where('trn_hd_id', $array['id']);
                $this->db->delete("farma.trn_ft");
//                
//                $datafooter = array(
//                    "trn_hd_id" => $array['id'],
//                    "ttl_ktr" => $array['ttl_ktr'],
//                    "disc_ps" => $array['t_disc_ps'],
//                    "disc_rp" => $array['t_disc_rp'],
//                    "ppn_ps" => $array['t_ppn_ps'],
//                    "ttl" => $array['ttl'],
//                );
//                $this->db->insert("farma.trn_ft",$datafooter);
                // Update footer transaction end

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
                $resl = $this->db->update("farma.trn_hd");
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

    public function simpan_transaksi() {
        try {
            $array = $this->input->post();
//            $lks_id = '1';//$this->session->userdata('lks_id');
            if(!empty($array['id'])){
                $this->db->trans_begin();
                
                // Update header transaction start
                $dataheader=array(
                    "ref_kd" => $array['ref_kd'],
                    "krm_id" => $array['krm_id'],
                    "trm_id" => $array['trm_id'],
                    "ket" => $array['ket'],
                    "tgl_trn" => $this->apps->dateConvert($array['tgl_trn']),
                    "jns" => $this->jns,
                    "s_aktif" => '1',
                    "user_id" => $this->session->userdata('userid'),
                );
                $this->db->where('id', $array['id']);
                $this->db->update("farma.trn_hd",$dataheader);
                // Update header transaction end

                // Update footer transaction start
                $this->db->where('trn_hd_id', $array['id']);
                $this->db->delete("farma.trn_ft");

                $datafooter = array(
                    "trn_hd_id" => $array['id'],
                    "ttl_ktr" => $array['ttl_ktr'],
                    "disc_ps" => $array['t_disc_ps'],
                    "disc_rp" => $array['t_disc_rp'],
                    "ppn_ps" => $array['t_ppn_ps'],
                    "ttl" => $array['ttl'],
                );
                $this->db->insert("farma.trn_ft",$datafooter);
                // Update footer transaction end
                
                
                $query_detail = $this->db->query(" SELECT trn_dt.id
                                                        , trn_dt.trn_hd_id
                                                        , trn_dt.brg_id
                                                        , (trn_dt.qty * CASE WHEN trn_sat_brg.jml IS NULL THEN 1 ELSE trn_sat_brg.jml END) AS qty
                                                        , CASE WHEN trn_sat_brg.sat_asl IS NULL THEN trn_dt.sat_id ELSE trn_sat_brg.sat_asl END AS sat_id
                                                        , trn_dt.batch
                                                        , trn_dt.tgl_exp
                                                        , trn_dt.hrg_sat
                                                        , trn_dt.disc_rp
                                                        , trn_dt.disc_ps
                                                        , trn_dt.ppn
                                                        , trn_dt.sub_ttl
                                                        , trn_dt.uq_kd
                                                        , trn_dt.rak_id
                                                        , trn_hd.kd 
                                                          FROM farma.trn_dt
                                                        JOIN farma.trn_hd 
                                                            ON trn_hd.id = trn_dt.trn_hd_id
                                                        LEFT JOIN farma.trn_sat_brg 
                                                                ON trn_sat_brg.sat_id = trn_dt.sat_id 
                                                                AND trn_dt.brg_id = trn_sat_brg.brg_id
                                                        WHERE trn_dt.trn_hd_id = '".$array['id']."'");
                foreach ($query_detail->result_array() as $v_detail) {
                    // Update stok barang start
                    $barang = $this->db->get_where("farma.trn_stok", 
                            array('brg_id' => $v_detail['brg_id']
                            , 'lks_id' => $array['trm_id']
                            , 'rak_id' => $v_detail['rak_id']
                            , 'tgl_exp' => $v_detail['tgl_exp']
                            , 'batch' => $v_detail['batch']));
                    if($barang->num_rows() > 0){
                        // Jika dalam tabel stok barang udah ada maka tinggal mengupdate stok lama
                        $this->db->set('qty', "qty+". (int) ($v_detail['qty']), FALSE);
                        $this->db->set('tgl_upd', 'now()', FALSE);
                        $this->db->set('sat_id', $v_detail['sat_id']);
                        $this->db->where('brg_id', $v_detail['brg_id']);
                        $this->db->where('rak_id', $v_detail['rak_id']);
                        $this->db->where('batch', $v_detail['batch']);
                        $this->db->where('tgl_exp', $v_detail['tgl_exp']);
                        $this->db->where('lks_id', $array['trm_id']);
                        $this->db->update('farma.trn_stok');
                    }else{
                        // Jika tidak maka tinggal menambah stok baru
                        $this->db->set('qty', (int) ($v_detail['qty']));
                        $this->db->set('tgl_upd', 'now()', FALSE);
                        $this->db->set('sat_id', $v_detail['sat_id']);
                        $this->db->set('brg_id', $v_detail['brg_id']);
                        $this->db->set('uq_kd', $v_detail['uq_kd']);
                        $this->db->set('rak_id', $v_detail['rak_id']);
                        $this->db->set('batch', $v_detail['batch']);
                        $this->db->set('tgl_exp', $v_detail['tgl_exp']);
                        $this->db->set('lks_id', $array['trm_id']);
                        $this->db->insert('farma.trn_stok');
                    }
                    // Update stok barang end

                    // Update stok opname start
                    $this->db->where('brg_id',$v_detail['brg_id']);
                    $this->db->where('lks_id', $array['trm_id']);
                    $this->db->where('rak_id', $v_detail['rak_id']);
                    $this->db->where('tgl_exp', $v_detail['tgl_exp']);
                    $this->db->where('batch', $v_detail['batch']);
                    $this->db->order_by('tgl_add','DESC');
                    $this->db->limit(1);
                    $stok_opname = $this->db->get('farma.trn_stok_opn');
                    if($stok_opname->num_rows() > 0){
                        // Jika dalam tabel stok barang udah ada maka tinggal mengupdate stok lama
                        $dt = $stok_opname->row();
                        $this->db->set('sisa', intval($dt->sisa) + (int) ($v_detail['qty']));
                        $this->db->set('tgl_add', 'now()', FALSE);
                        $this->db->set('msk', (int) ($v_detail['qty']));
                        $this->db->set('brg_id', $v_detail['brg_id']);
                        $this->db->set('sat_id', $v_detail['sat_id']);
                        $this->db->set('ket',date('d-m-Y H:i:s').' :: Simpan transaksi pembelian');
                        $this->db->set('rak_id', $v_detail['rak_id']);
                        $this->db->set('lks_id', $array['trm_id']);
                        $this->db->set('batch', $v_detail['batch']);
                        $this->db->set('tgl_exp', $v_detail['tgl_exp']);
                        $this->db->set('uq_kd', $v_detail['uq_kd']);
                        $this->db->set('ref_kd', $v_detail['kd']);
                        $this->db->set('tgl_tran', $this->apps->dateConvert($array['tgl_trn']));
                        $this->db->insert('farma.trn_stok_opn');
                    }else{
                        // Jika tidak maka tinggal menambah stok baru
                        $this->db->set('sisa', (int) ($v_detail['qty']));
                        $this->db->set('tgl_add', 'now()', FALSE);
                        $this->db->set('msk', (int) ($v_detail['qty']));
                        $this->db->set('brg_id', $v_detail['brg_id']);
                        $this->db->set('sat_id', $v_detail['sat_id']);
                        $this->db->set('ket',date('d-m-Y H:i:s').' :: Simpan transaksi pembelian');
                        $this->db->set('rak_id', $v_detail['rak_id']);
                        $this->db->set('lks_id', $array['trm_id']);
                        $this->db->set('batch', $v_detail['batch']);
                        $this->db->set('tgl_exp', $v_detail['tgl_exp']);
                        $this->db->set('uq_kd', $v_detail['uq_kd']);
                        $this->db->set('ref_kd', $v_detail['kd']);
                        $this->db->set('tgl_tran', $this->apps->dateConvert($array['tgl_trn']));
                        $this->db->insert('farma.trn_stok_opn');
                    }
                    // Update stok opname end
                }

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

    public function hapus_transaksi() {
        try {
            $array = $this->input->post();
            if(!empty($array['id'])){
                $query = $this->db->get_where("farma.trn_hd", " ( id = '".$array['id']."' AND s_aktif = '2') ");
                if($query->num_rows() > 0){
                    throw new Exception("Transaksi tidak bisa dibatalkan, karena sebelumnya sudah tersimpan");
                }
                $this->db->trans_begin();
                // Update footer transaction start
                $this->db->where('trn_hd_id', $array['id']);
                $this->db->delete("farma.trn_ft");
                // Update footer transaction end

                // Update footer transaction start
                $this->db->where('trn_hd_id', $array['id']);
                $this->db->delete("farma.trn_dt");
                // Update footer transaction end

                // Update header transaction start
                $this->db->where('id', $array['id']);
                $this->db->delete("farma.trn_hd");
                // Update header transaction end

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
                $this->msg = "Variable yang dikirim tidak sesuai dengan ketentuan";
                $this->state = "0";
            }

        }
        catch (Exception $e) {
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

    public function hapus() {
        // Menghapus transaksi yang sudah tersimpan di database (flagging)
        try {
            $array = $this->input->post();
//            $lks_id = '1'; // $this->session->userdata('lks_id');
            if(!empty($array['id'])){
                $this->db->trans_begin();
                // Update header transaction start
                $this->db->set('user_id',$this->session->userdata('userid'));
                $this->db->set('s_aktif',"0");
                $this->db->where('id', $array['id']);
                $this->db->update("farma.trn_hd");
                // Update header transaction end

//                $query_detail = $this->db->get_where("farma.trn_dt", array('id' => $array['id']));
                
                
                $query_detail = $this->db->query(" SELECT trn_dt.id
                                                        , trn_dt.trn_hd_id
                                                        , trn_dt.brg_id
                                                        , (trn_dt.qty * CASE WHEN trn_sat_brg.jml IS NULL THEN 1 ELSE trn_sat_brg.jml END) AS qty
                                                        , CASE WHEN trn_sat_brg.sat_asl IS NULL THEN trn_dt.sat_id ELSE trn_sat_brg.sat_asl END AS sat_id
                                                        , trn_dt.batch
                                                        , trn_dt.tgl_exp
                                                        , trn_dt.hrg_sat
                                                        , trn_dt.disc_rp
                                                        , trn_dt.disc_ps
                                                        , trn_dt.ppn
                                                        , trn_dt.sub_ttl
                                                        , trn_dt.uq_kd
                                                        , trn_dt.rak_id
                                                        , trn_hd.kd 
                                                        , trn_hd.tgl_trn
                                                        , trn_hd.trm_id 
                                                          FROM farma.trn_dt
                                                        JOIN farma.trn_hd 
                                                            ON trn_hd.id = trn_dt.trn_hd_id
                                                        LEFT JOIN farma.trn_sat_brg 
                                                                ON trn_sat_brg.sat_id = trn_dt.sat_id 
                                                                AND trn_dt.brg_id = trn_sat_brg.brg_id
                                                        WHERE trn_dt.trn_hd_id = '".$array['id']."'");
                foreach ($query_detail->result_array() as $v_detail) {
                    // Update stok barang start
                    $barang = $this->db->get_where("farma.trn_stok", 
                            array('brg_id' => $v_detail['brg_id']
                            , 'lks_id' => $v_detail['trm_id']
                            , 'rak_id' => $v_detail['rak_id']
                            , 'tgl_exp' => $v_detail['tgl_exp']
                            , 'batch' => $v_detail['batch']));
                    if($barang->num_rows() > 0){
                        $arr = $barang->result_array();
                        if($arr[0]['qty'] >= $v_detail['qty']){
                            // Jika stok lebih besar dari qty transaksi maka update stok mengurangi barang
                            $this->db->set('qty', "qty-". (int) ($v_detail['qty']), FALSE);
                            $this->db->set('tgl_upd', 'now()', FALSE);
                            $this->db->set('sat_id', $v_detail['sat_id']);
                            $this->db->where('brg_id', $v_detail['brg_id']);
                            $this->db->where('rak_id', $v_detail['rak_id']);
                            $this->db->where('batch', $v_detail['batch']);
                            $this->db->where('tgl_exp', $v_detail['tgl_exp']);
                            $this->db->where('lks_id', $v_detail['trm_id']);
                            $this->db->update('farma.trn_stok');
                        }else{
                            $err = $this->db->error();
                            $this->db->trans_rollback();
                            throw new Exception ("Stok lebih kecil dari qty transaksi!");
                        }
                    }else{
                        $err = $this->db->error();
                        $this->db->trans_rollback();
                        throw new Exception ("Data barang tidak ada!");
                    }
                    // Update stok barang end

                    // Update stok opname start
                    $this->db->where('brg_id',$v_detail['brg_id']);
                    $this->db->where('lks_id', $v_detail['trm_id']);
                    $this->db->where('rak_id', $v_detail['rak_id']);
                    $this->db->where('tgl_exp', $v_detail['tgl_exp']);
                    $this->db->where('batch', $v_detail['batch']);
                    $this->db->order_by('tgl_add','DESC');
                    $this->db->limit(1);
                    $stok_opname = $this->db->get('farma.trn_stok_opn');
                    if($stok_opname->num_rows() > 0){
                        // Jika dalam tabel stok barang udah ada maka tinggal mengupdate stok lama
                        $stk_op = $stok_opname->result_array();
                        $this->db->set('sisa', number_format($stk_op[0]['sisa']) - (int) ($v_detail['qty']));
                        $this->db->set('tgl_add', 'now()', FALSE);
                        $this->db->set('klr', (int) ($v_detail['qty']));
                        $this->db->set('brg_id', $v_detail['brg_id']);
                        $this->db->set('sat_id', $v_detail['sat_id']);
                        $this->db->set('ket',date('d-m-Y H:i:s').' :: Hapus transaksi pembelian');
                        $this->db->set('rak_id', $v_detail['rak_id']);
                        $this->db->set('lks_id', $v_detail['trm_id']);
                        $this->db->set('batch', $v_detail['batch']);
                        $this->db->set('tgl_exp', $v_detail['tgl_exp']);
                        $this->db->set('uq_kd', $v_detail['uq_kd']);
                        $this->db->set('ref_kd', $v_detail['kd']);
                        $this->db->set('tgl_tran', $v_detail['tgl_trn']);
                        $this->db->insert('farma.trn_stok_opn');
                    }else{
                        $err = $this->db->error();
                        $this->db->trans_rollback();
                        $this->msg = "Data barang tidak ada!";
                        $this->state = "0";
                    }
                    // Update stok opname end
                }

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
                $this->msg = "Variable yang dikirim tidak sesuai dengan ketentuan";
                $this->state = "0";
            }

        }
        catch (Exception $e) {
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

    private function cek_footer($id) {
        $this->db->where('trn_hd_id',$id);
        $query = $this->db->get('farma.trn_ft');
        if ($query->num_rows() > 0) {
            $data = $query->result_array();
            return $data;
        } else {
            return "";
        }
    }
    
    private function get_rak_lokasi($lks_id){
        $this->db->where("lks_id", $lks_id);
        $this->db->order_by("id", "ASC");
        $this->db->limit("1");
        $query = $this->db->get("farma.m_rak");
        if($query->num_rows()>0){
            $row = $query->row();
            return $row->id;
        }else{
            throw new Exception("Data rak masih kosong");
        }
    }
    
    private function generate_kode_tran($kodejenistran) {
        $str = "SELECT max(substring(kd,10,8)) AS urut
                    FROM farma.trn_hd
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

    private function generate_kode_barcode($brg_id, $tgl_exp) {
        if($tgl_exp){
            $this->db->where("tgl_exp", $tgl_exp);
        }
        $this->db->where("brg_id", $brg_id);
        $qry_cek = $this->db->get("farma.trn_dt");
        if($qry_cek->num_rows()>0){
            $res = $qry_cek->result_array();
            return $res[0]['uq_kd'];
        }else{
            $str = "SELECT max(substring(uq_kd,7,4)) AS urut
                        FROM farma.trn_dt
                    WHERE substring(uq_kd,1,6) = '" . date('ymd') . "'";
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
    }

}
