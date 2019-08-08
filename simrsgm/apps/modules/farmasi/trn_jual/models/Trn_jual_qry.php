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
 * Description of Trn_jual_qry
 *
 * @author adi
 */
class Trn_jual_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";
    protected $jns = "200";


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

    public function cek_exp_date() {
        $brg_id = $this->input->post("brg_id");
        $this->db->select("id, brg_id, to_char(tgl_exp,'DD-MM-YYYY') AS tgl_exp, uq_kd, qty, batch, sat_id, tgl_upd, lks_id, rak_id");
        $this->db->where("brg_id", $brg_id);
        $this->db->where("qty >", "0");
        $this->db->where("lks_id", "1");
        $this->db->order_by("tgl_exp","asc");
        $this->db->limit('1');
        $qry = $this->db->get("farma.trn_stok");
        if ($qry->num_rows() > 0) {
            $res = array(
                'data' => (array) $qry->row(),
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
                            , m_psn.nm AS nm_psn");
        $this->db->where('trn_hd.user_id',$user_id);
        $this->db->where('trn_hd.jns',$this->jns);
        $this->db->where("( s_aktif IS NULL OR s_aktif = '2' )");
        $this->db->join('rs.m_psn', 'm_psn.id = trn_hd.trm_id');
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
                
                $tgl_exp = $this->apps->dateConvert($array['tgl_exp']);
                $detail_brg = $this->get_detail_brg($array['brg_id'], $array['qty'], $array['sat_id'], $tgl_exp);
                if(!$trn_hd_id){
                    throw new Exception("Insert Transaksi Header Gagal");
                }
                $datadetail = array(
                    "trn_hd_id" => $trn_hd_id,
                    "brg_id" => $array['brg_id'],
                    "qty" => $array['qty'],
                    "sat_id" => $array['sat_id'],
                    "batch" => $array['batch'],
                    "tgl_exp" => $tgl_exp,
                    "uq_kd" => $detail_brg['uq_kd'],
                    "hrg_sat" => $detail_brg['hrg_sat'],
                    "disc_ps" => 0,
                    "ppn" => 0,
                    "sub_ttl" => ($detail_brg['hrg_sat']*$array['qty']),
                    "rak_id" => $this->get_rak_lokasi($array['krm_id']),
                );
//                var_dump($datadetail);
                $this->db->insert("farma.trn_dt",$datadetail);
                
                // Update footer transaction start
                $this->db->where('trn_hd_id', $trn_hd_id);
                $this->db->delete("farma.trn_ft");
                
                // Update footer transaction end
                
                $dataheader["tgl_trn"] = $this->apps->dateConvert($dataheader['tgl_trn']);
                $this->header = $dataheader;
                $this->detail = $datadetail;
                if($this->db->trans_status() === FALSE){
                    $err = $this->db->error();
                    $this->msg = " Error : ". $this->apps->err_code($err['message']);
                    $this->state = "0";
                }else{
                    $this->msg = "Data berhasil di tambahkan";
                    $this->state = "1";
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
                $dataheader['id'] = $array['id'];
                
                $tgl_exp = $this->apps->dateConvert($array['tgl_exp']);
                $detail_brg = $this->get_detail_brg($array['brg_id'], $array['qty'], $array['sat_id'], $tgl_exp);
                
                // Mengecek apakah barang udah terisi apa belum
                $cek_terisi = $this->db->get_where("farma.trn_dt"
                        , array("brg_id" => $array['brg_id']
                                ,"sat_id" => $array['sat_id']
                                ,"uq_kd" => $detail_brg['uq_kd']
                                ,"trn_hd_id" => $array['id']
                            )
                        )->row();
                if(isset($cek_terisi)){
                    $array['trn_dt_id'] = $cek_terisi->id;
                    $array['qty'] = $array['qty'] + $cek_terisi->qty;
                }
                
                $datadetail = array(
                    "trn_hd_id" => $array['id'],
                    "brg_id" => $array['brg_id'],
                    "qty" => $array['qty'],
                    "sat_id" => $array['sat_id'],
                    "batch" => $array['batch'],
                    "tgl_exp" => $tgl_exp,
                    "uq_kd" => $detail_brg['uq_kd'],
                    "hrg_sat" => $detail_brg['hrg_sat'],
                    "disc_ps" => 0,
                    "ppn" => 0,
                    "sub_ttl" => ($detail_brg['hrg_sat'] * $array['qty']),
                    "rak_id" => $detail_brg['rak_id'],
                );
                
                if(!empty($array['trn_dt_id'])){
                    // Jika ada id trans detail maka akan mengupdate barang
                    $this->db->where('id', $array['trn_dt_id']);
                    $this->db->update("farma.trn_dt",$datadetail);
                }else{
                    // Jika tidak akan menambah barang barang
                    $this->db->insert("farma.trn_dt",$datadetail);
                }

                // Update footer transaction start
                $this->db->where('trn_hd_id', $array['id']);
                $this->db->delete("farma.trn_ft");
                
                // Update footer transaction end
                
                $dataheader["tgl_trn"] = $this->apps->dateConvert($dataheader['tgl_trn']);
                $this->header = $dataheader;
                $this->detail = $datadetail;
                if($this->db->trans_status() === FALSE){
                    $err = $this->db->error();
                    $this->msg = " Error : ". $this->apps->err_code($err['message']);
                    $this->state = "0";
                }else{
                    $this->msg = "Data berhasil di ubah";
                    $this->state = "1";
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
            $this->db->trans_rollback();
            $this->msg = $e->getMessage();
            $this->state = "0";
            $dataheader["tgl_trn"] = $this->apps->dateConvert($dataheader['tgl_trn']);
            $this->header = $dataheader;
            $this->detail = null;
        }
        
        $this->db->trans_commit();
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
                    // Melakukan select pada tabel detail untuk menjumlahkan total harga jual
                    $this->db->select("SUM(sub_ttl) AS sub_ttl");
                    $this->db->where("trn_hd_id", $array['id']);
                    $qry_subtotal = $this->db->get("farma.trn_dt");
                    $res_subtotal = $qry_subtotal->row();
                $datafooter = array(
                    "trn_hd_id" => $array['id'],
                    "ttl_ktr" => $res_subtotal->sub_ttl,
                    "disc_ps" => 0,
                    "disc_rp" => 0,
                    "ppn_ps" => 0,
                    "ttl" => $res_subtotal->sub_ttl,    
                );
                $this->db->insert("farma.trn_ft",$datafooter);               
                // Update footer transaction end
                
                // Begin Insert ke transaksi keuangan
                $qry_trn_hd = $this->db->get_where("farma.trn_hd",array("id" => $array['id'], ))->row();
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
                $trn_keu_hd_id = $this->db->insert_id(); 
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
                            , 'lks_id' => $array['krm_id']
                            , 'rak_id' => $v_detail['rak_id']
                            , 'tgl_exp' => $v_detail['tgl_exp']
                            , 'batch' => $v_detail['batch']));
                    if($barang->num_rows() > 0){
                        $dt = $barang->row();
                        if($dt->qty < (int) ($v_detail['qty'])){
                            // Jika stok lebih kecil maka transaksi dibatalkan
                            throw new Exception("Stok lebih kecil ".$dt->qty." ".$v_detail['qty']." dari permintaan, transaksi dibatalkan");
                        }
                        // Jika dalam tabel stok barang udah ada maka tinggal mengupdate stok lama
                        $this->db->set('qty', "qty-". (int) ($v_detail['qty']), FALSE);
                        $this->db->set('tgl_upd', 'now()', FALSE);
                        $this->db->set('sat_id', $v_detail['sat_id']);
                        $this->db->where('brg_id', $v_detail['brg_id']);
                        $this->db->where('rak_id', $v_detail['rak_id']);
                        $this->db->where('batch', $v_detail['batch']);
                        $this->db->where('tgl_exp', $v_detail['tgl_exp']);
                        $this->db->where('lks_id', $array['krm_id']);
                        $this->db->update('farma.trn_stok');
                    }else{
                        // Jika tidak maka transaksi dibatalkan karena stok tidak ada
                        throw new Exception("Data barang tidak ditemukan dari stok!");
                    }
                    // Update stok barang end

                    // Update stok opname start
                    $this->db->where('brg_id',$v_detail['brg_id']);
                    $this->db->where('lks_id', $array['krm_id']);
                    $this->db->where('rak_id', $v_detail['rak_id']);
                    $this->db->where('tgl_exp', $v_detail['tgl_exp']);
                    $this->db->where('batch', $v_detail['batch']);
                    $this->db->order_by('tgl_add','DESC');
                    $this->db->limit(1);
                    $stok_opname = $this->db->get('farma.trn_stok_opn');
                    if($stok_opname->num_rows() > 0){
                        $dt = $stok_opname->row();
                        if($dt->sisa < (int) ($v_detail['qty'])){
                            // Jika stok lebih kecil maka transaksi dibatalkan
                            throw new Exception("Stok lebih kecil dari permintaan, transaksi dibatalkan");
                        }
                        // Jika dalam tabel stok barang udah ada maka tinggal mengupdate stok lama
                        $this->db->set('sisa', intval($dt->sisa) - (int) ($v_detail['qty']));
                        $this->db->set('tgl_add', 'now()', FALSE);
                        $this->db->set('klr', (int) ($v_detail['qty']));
                        $this->db->set('brg_id', $v_detail['brg_id']);
                        $this->db->set('sat_id', $v_detail['sat_id']);
                        $this->db->set('rak_id', $v_detail['rak_id']);
                        $this->db->set('batch', $v_detail['batch']);
                        $this->db->set('tgl_exp', $v_detail['tgl_exp']);
                        $this->db->set('uq_kd', $v_detail['uq_kd']);
                        $this->db->set('ref_kd', $v_detail['kd']);
                        $this->db->set('tgl_tran', date("Y-m-d H:i:s"));
                        $this->db->set('lks_id', $array['krm_id']);
                        $this->db->set('ket',date('d-m-Y H:i:s').' :: Simpan transaksi Penjualan');
                        $this->db->insert('farma.trn_stok_opn');
                    }else{
                        // Jika tidak maka transaksi dibatalkan karena stok tidak ada
                        throw new Exception("Data barang tidak ditemukan dari stok opname!");
                    }
                    // Update stok opname end
                }
                
                // Begin Insert data ke tagihan (kasir)
                
                // End Insert data ke tagihan (kasir)
                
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
                        $this->db->set('ket',date('d-m-Y H:i:s').' :: Hapus transaksi penjualan');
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

    private function get_detail_brg($brg_id, $qty, $sat_id, $tgl_exp){
        // Mencari detail barang sekaligus melakukan penghitungan stok obat
        if($tgl_exp === null){
            $tgl_exp = '';
        }
        
        $this->db->where("m_brg.id", $brg_id);
        $this->db->select("m_brg.id, "
                . " m_brg.kd, "
                . " m_brg.nm, "
                . " trn_stok.tgl_exp, "
                . " trn_stok.uq_kd, "
                . " trn_stok.rak_id, "
                . " m_hrg.hrg_stp, "
                . " (CASE WHEN m_ktg.nm IS NULL THEN '-' ELSE m_ktg.nm END) AS nm_ktg, "
                . " (CASE WHEN m_jns.nm IS NULL THEN '-' ELSE m_jns.nm END) AS nm_jns, "
                . " (SUM(CASE WHEN trn_stok.qty IS NULL THEN 0 ELSE trn_stok.qty END) "
//                . " - CASE WHEN resep.qty IS NULL THEN 0 ELSE resep.qty END"
                . " - CASE WHEN brg_keluar.qty IS NULL THEN 0 ELSE brg_keluar.qty END) AS qty, "
                . " (CASE WHEN sat_stok.kd IS NULL THEN m_sat.kd ELSE sat_stok.kd END) AS sat_kd, "
                . " (CASE WHEN sat_stok.id IS NULL THEN m_sat.id ELSE sat_stok.id END) AS sat_id");
        $this->db->join("farma.m_ktg", "m_ktg.id = m_brg.ktg_id", "left");
        $this->db->join("farma.m_jns", "m_jns.id = m_brg.jns_id", "left");
        $this->db->join("farma.m_sat", "m_sat.id = m_brg.sat_id", "left");
        $this->db->join("( SELECT * FROM farma.m_hrg
                            WHERE jns = 'UM'
                            AND lks_id = '1'
                        ) AS m_hrg", "m_hrg.brg_id = m_brg.id", "left");
        // Masalah ada di rak ID karena mengacu ke rak id obat = 7
        $this->db->join("(SELECT * FROM farma.trn_stok
                            WHERE lks_id='1' -- AND rak_id='1'
                            AND brg_id = '{$brg_id}'
                            AND to_char(tgl_exp,'YYYY-MM-DD') = '{$tgl_exp}'
                          ) AS trn_stok", "trn_stok.brg_id = m_brg.id");
        $this->db->join("farma.m_sat AS sat_stok", "sat_stok.id = trn_stok.sat_id", "left");
        // Mengurangi stok dari transaksi resep yang statusnya masih null
//        $this->db->join("( SELECT trn_rsp_dt.brg_id, SUM(trn_rsp_dt.qty) AS qty
//                            FROM farma.trn_rsp_hd
//                          JOIN farma.trn_rsp_dt ON trn_rsp_dt.trn_rsp_hd_id = trn_rsp_hd.id
//                          WHERE trn_rsp_hd.s_aktif IS NULL AND trn_rsp_dt.brg_id = '{$brg_id}'
//                          GROUP BY trn_rsp_dt.brg_id ) AS resep", "resep.brg_id = m_brg.id", "left");
        // Mengurangi stok dari transaksi pengeluaran (penjualan, mutasi, retur beli) yang statusnya masih null
        $this->db->join("( SELECT trn_dt.brg_id
                            , SUM( trn_dt.qty * CASE 
                                    WHEN trn_sat_brg.jml IS NULL 
                                        THEN 1 
                                    ELSE trn_sat_brg.jml 
                                    END
                                ) AS qty
                            FROM farma.trn_hd
                          JOIN farma.trn_dt ON trn_dt.trn_hd_id = trn_hd.id
                          LEFT JOIN farma.trn_sat_brg 
                            ON trn_sat_brg.brg_id = trn_dt.brg_id
                            AND trn_sat_brg.sat_id = trn_dt.sat_id
                          WHERE trn_hd.s_aktif IS NULL 
                            AND trn_dt.brg_id = '{$brg_id}'
                            AND to_char(trn_dt.tgl_exp,'YYYY-MM-DD')  = '{$tgl_exp}'
                          AND trn_hd.jns like '2%'
                          GROUP BY trn_dt.brg_id ) AS brg_keluar", "brg_keluar.brg_id = m_brg.id", "left");
        $this->db->group_by("m_brg.nm, m_brg.id, m_brg.kd, m_brg.nm, m_ktg.nm"
                            . " , m_jns.nm, sat_stok.kd, m_sat.kd, sat_stok.id"
                            . " , m_sat.id, brg_keluar.qty, trn_stok.tgl_exp "
                            . " , trn_stok.uq_kd, m_hrg.hrg_stp, trn_stok.rak_id");
//        resep.qty, 
        $query_stok = $this->db->get('farma.m_brg');
//        echo $this->db->last_query();
        if($query_stok->num_rows()===0){
            // Jika barang tidak ditemukan maka error transaksi tidak dapat dilanjut
            throw new Exception("Maaf, Barang yang anda maksud tidak kami temukan!");
        }else{
            $res_stok = $query_stok->row();
            $qty_stok = $res_stok->qty;
            $this->db->select("(".intval($qty)." * jml) as qty_konversi");
            $this->db->where("brg_id", $brg_id);
            $this->db->where("sat_id", $sat_id);
            $query_satuan = $this->db->get("farma.trn_sat_brg");
            if($query_satuan->num_rows()===0){
                // Jika satuan tidak ditemukan maka jumlahnya sama dengan permintaan (dikali 1)
                $qty_satuan = intval($qty);
            }else{
                // Jika satuan tidak ditemukan maka jumlah permintaan dikali dengan jumlah konversi
                $res_satuan = $query_satuan->row();
                $qty_satuan = $res_satuan->qty_konversi;
            }
            if($qty_stok>=$qty_satuan){
                $res = array(
                    "hrg_sat" => $res_stok->hrg_stp,
                    "uq_kd" => $res_stok->uq_kd,
                    "rak_id" => $res_stok->rak_id,
                );
                // Jika stok lebih banyak dari permintaan maka akan dilanjutkan
                return $res;
            }else{
                // Jika stok lebih sedikit dari permintaan maka akan ditolak!
                throw new Exception("Kesalahan! <br>".$res_stok->nm
                        . " <br>Exp Date: ".$this->apps->dateConvert($res_stok->tgl_exp)
                        . " <br>Stok tidak cukup! "
                        . " <br>Sisa stok ".$qty_stok 
                        . " ".$res_stok->sat_kd);
            }
        }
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

}
