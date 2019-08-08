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
 * Description of Trn_trm_resep_qry
 *
 * @author adi
 */
class Trn_trm_resep_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";
    protected $jns = "200";
    protected $krm_id = "1";

    public function __construct() {
        parent::__construct();
    }

    public function select_data($id) {
        $str = "SELECT trn_rsp_hd.id
                            , trn_rsp_hd.kd 
                            , trn_rsp_hd.ref_kd 
                            , to_char(trn_rsp_hd.tgl_trn, 'DD FMMon YYYY HH:mm:ss') AS tgl_trn
                            , m_psn.nm AS nm_psn
                            , m_psn.kd AS no_rm
                            , m_psn.tgl_lhr
                            , m_peg.nm AS nm_dokter
                            , trn_rsp_hd.ket
                            , m_psn.id AS trm_id
                            , CASE 
                                WHEN trn_rsp_hd.s_aktif = '1' THEN 'Belum Terima Bukti'
                                WHEN trn_rsp_hd.s_aktif = '2' THEN 'Resep Sedang Diracik'
                                WHEN trn_rsp_hd.s_aktif = '3' THEN 'Obat Sudah Diambil'
                                ELSE 'Tidak Diketahui'
                              END AS ket_aktif
                            , trn_rsp_hd.s_aktif
                      FROM farma.trn_rsp_hd
                    JOIN rs.m_peg ON m_peg.id = trn_rsp_hd.peg_id
                    JOIN rs.m_psn ON m_psn.id = trn_rsp_hd.psn_id
                    WHERE trn_rsp_hd.id = '{$id}'";
        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }

    public function select_detail($id) {
        $str = "SELECT m_brg.nm AS nm_brg
                        , trn_rsp_dt.qty
                        , m_sat.kd AS sat_kd
                        , trn_rsp_dt.aturan
                        , trn_rsp_dt.dosis
                        , trn_rsp_hd.id
                        , trn_stok_opn.tgl_exp
                    FROM farma.trn_rsp_dt 
                    JOIN farma.trn_rsp_hd ON trn_rsp_hd.id = trn_rsp_dt.trn_rsp_hd_id 
                    JOIN farma.m_brg ON m_brg.id = trn_rsp_dt.brg_id 
                    JOIN farma.m_sat ON m_sat.id = trn_rsp_dt.sat_id 
                    LEFT JOIN farma.trn_hd ON trn_rsp_hd.kd = trn_hd.ref_kd
                    LEFT JOIN farma.trn_stok_opn ON trn_stok_opn.ref_kd = trn_hd.kd 
                WHERE trn_rsp_dt.trn_rsp_hd_id = '{$id}'";

        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            return $query->result_array();
        } else {
            return false;
        }
    }

    public function get_detail_resep($id) {
        try {
            $this->db->trans_begin();
            $this->db->set("s_aktif", "2");
            $this->db->set("tgl_serah", date("Y-m-d H:i:s"));
            $this->db->where("id", $id);
            $this->db->update("farma.trn_rsp_hd");
            $header = $this->select_data($id);
            $cek_header = $this->db->get_where("farma.trn_hd", array("ref_kd" => $header->kd));
            if ($cek_header->num_rows() === 0) {
                $dataheader = array(
                    "kd" => $this->generate_kode_tran($this->jns),
                    "ref_kd" => $header->kd,
                    "krm_id" => $this->krm_id,
                    "trm_id" => $header->trm_id,
                    "ket" => "Penjualan obat melalui resep : " . $header->kd,
                    "tgl_trn" => date("Y-m-d H:i:s"),
                    "jns" => $this->jns,
                    "user_id" => $this->session->userdata('userid'),
                );

                $this->db->insert("farma.trn_hd", $dataheader);
                $row_header = $this->db->get_where("farma.trn_hd", array("kd" => $dataheader["kd"]))->row();
                $trn_hd_id = $row_header->id;
                $str_rsp_dt = "SELECT m_brg.nm AS nm_brg
                                    , trn_rsp_dt.qty
                                    , trn_rsp_dt.brg_id
                                    , m_sat.kd AS sat_kd
                                    , trn_rsp_dt.aturan
                                    , trn_rsp_dt.dosis
                                    , trn_rsp_hd.id
                              FROM farma.trn_rsp_dt
                            JOIN farma.trn_rsp_hd ON trn_rsp_hd.id = trn_rsp_dt.trn_rsp_hd_id
                            JOIN farma.m_brg ON m_brg.id = trn_rsp_dt.brg_id
                            JOIN farma.m_sat ON m_sat.id = trn_rsp_dt.sat_id
                            WHERE trn_rsp_hd.id = '{$id}'";
                $qry_rsp_dt = $this->db->query($str_rsp_dt);
                if ($qry_rsp_dt->num_rows() > 0) {
                    $res = $qry_rsp_dt->result_array();
                    foreach ($res as $value) {
                        $this->get_rekomendasi_obat($trn_hd_id, $value['brg_id'], $value['qty']);
                    }
                }

                // Update footer transaction start
                $this->db->where('trn_hd_id', $trn_hd_id);
                $this->db->delete("farma.trn_ft");
//                
                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di tambahkan";
                    $this->state = "1";
                    $this->trn_hd_id = $trn_hd_id;
                }
            } else {
                $row = $cek_header->row();
                $this->msg = "Data resep sudah ada";
                $this->state = "1";
                $this->trn_hd_id = $row->id;
            }
        } catch (Exception $e) {
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => "Informasi",
            'msg' => $this->msg,
            'state' => $this->state,
            'csrf_return' => $this->security->get_csrf_hash(),
            'header' => $header,
            'trn_hd_id' => $this->trn_hd_id,
        );
        return json_encode($arr);
    }

    public function batal_resep() {
        $id = $this->input->post('id');
        $this->db->where("id", $id);
        $this->db->set("s_aktif", null);
        $this->db->update("farma.trn_rsp_hd");
        if ($this->db->trans_status() === FALSE) {

            $err = $this->db->error();
            $this->title = "Kesalahan";
            $this->msg = " Kesalahan : " . $this->apps->err_code($err['message']);
            $this->state = "0";
        } else {
            $this->title = "Berhasil";
            $this->msg = "Data berhasil di batalkan";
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

    public function update_list() {
        try {
            $array = $this->input->post();
            if (empty($array['trn_dt_id'])) {
                $this->db->trans_begin();
                $qry_cek = $this->db->get_where("farma.trn_dt", array("trn_hd_id" => $array['trn_hd_id'], "uq_kd" => $array['uq_kd'],));
                $datadetail = array(
                    "trn_hd_id" => $array['trn_hd_id'],
                    "brg_id" => $array['brg_id'],
                    "qty" => $array['qty'],
                    "sat_id" => $array['sat_id'],
                    "batch" => $array['batch'],
                    "tgl_exp" => $array['tgl_exp'],
                    "hrg_sat" => $array['hrg_sat'],
                    "disc_ps" => 0,
                    "disc_ps" => 0,
                    "ppn" => 0,
                    "sub_ttl" => ($array['hrg_sat'] * $array['qty']),
                    "uq_kd" => $array['uq_kd'],
                    "rak_id" => $array['rak_id'],
                );
                if ($qry_cek->num_rows() > 0) {
                    $row = $qry_cek->row();
                    $this->db->where("id", $row->id);
                    $this->db->update("farma.trn_dt", $datadetail);
                } else {
                    $this->db->insert("farma.trn_dt", $datadetail);
                }

                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di tambahkan";
                    $this->state = "1";
                }
            } elseif (!empty($array['trn_dt_id']) && empty($array['stat'])) {
                $this->db->trans_begin();

                $datadetail = array(
                    "trn_hd_id" => $array['trn_hd_id'],
                    "brg_id" => $array['brg_id'],
                    "qty" => $array['qty'],
                    "sat_id" => $array['sat_id'],
                    "batch" => $array['batch'],
                    "tgl_exp" => $array['tgl_exp'],
                    "hrg_sat" => $array['hrg_sat'],
                    "disc_ps" => 0,
                    "disc_ps" => 0,
                    "ppn" => 0,
                    "sub_ttl" => ($array['hrg_sat'] * $array['qty']),
                    "uq_kd" => $array['uq_kd'],
                    "rak_id" => $array['rak_id'],
                );

                $this->db->update("farma.trn_dt", $datadetail);

                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di ubah";
                    $this->state = "1";
                }
            } elseif (!empty($array['trn_dt_id']) && !empty($array['stat'])) {
                $this->db->where('id', $array['trn_dt_id']);
                $resl = $this->db->delete("farma.trn_dt");
                if (!$resl) {
                    $err = $this->db->error();
                    $this->msg = " Error : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->msg = "Data berhasil di hapus";
                    $this->state = "1";
                }
            } else {
                $this->msg = "Variable yang dikirim tidak sesuai dengan ketentuan";
                $this->state = "0";
            }
        } catch (Exception $e) {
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

    public function simpan_transaksi() {
        try {
            $array = $this->input->post();
//            $lks_id = '1';//$this->session->userdata('lks_id');
            if (!empty($array['id']) && !empty($array['resep_id'])) {
                $this->db->trans_begin();

                // Update tabel resep header start
                $this->db->set("s_aktif", "3");
                $this->db->set("tgl_terima", date("Y-m-d H:i:s"));
                $this->db->where("id", $array['resep_id']);
                $this->db->update("farma.trn_rsp_hd");
                // Update tabel resep header end
                // Update header transaction start
                $dataheader = array(
                    "tgl_add" => date("Y-m-d H:i:s"),
                    "s_aktif" => '1',
                    "user_id" => $this->session->userdata('userid'),
                );
                $this->db->where('id', $array['id']);
                $this->db->update("farma.trn_hd", $dataheader);
                // Update header transaction end
                // Update footer transaction start
                $this->db->where('trn_hd_id', $array['id']);
                $this->db->delete("farma.trn_ft");

                $this->db->where("trn_hd_id", $array["id"]);
                $this->db->select(" (SUM(sub_ttl)) AS sub_ttl ");
                $qry_dt = $this->db->get("farma.trn_dt");
                $res = $qry_dt->row();
                $datafooter = array(
                    "trn_hd_id" => $array['id'],
                    "ttl_ktr" => $res->sub_ttl,
                    "disc_ps" => 0,
                    "disc_rp" => 0,
                    "ppn_ps" => 0,
                    "ttl" => $res->sub_ttl,
                );
                $this->db->insert("farma.trn_ft", $datafooter);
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
                                                        WHERE trn_dt.trn_hd_id = '" . $array['id'] . "'");
                foreach ($query_detail->result_array() as $v_detail) {
                    // Update stok barang start
                    $barang = $this->db->get_where("farma.trn_stok", array('brg_id' => $v_detail['brg_id']
                        , 'rak_id' => $v_detail['rak_id']
                        , 'tgl_exp' => $v_detail['tgl_exp']
                        , 'batch' => $v_detail['batch']
                        , 'lks_id' => $this->krm_id));
                    if ($barang->num_rows() > 0) {
                        $dt = $barang->row();
                        if ($dt->qty < (int) ($v_detail['qty'])) {
                            // Jika stok lebih kecil maka transaksi dibatalkan
                            throw new Exception("Stok lebih kecil " . $dt->qty . " " . $v_detail['qty'] . " dari permintaan, transaksi dibatalkan");
                        }
                        // Jika dalam tabel stok barang udah ada maka tinggal mengupdate stok lama
                        $this->db->set('qty', "qty-" . (int) ($v_detail['qty']), FALSE);
                        $this->db->set('tgl_upd', 'now()', FALSE);
                        $this->db->set('sat_id', $v_detail['sat_id']);
                        $this->db->where('brg_id', $v_detail['brg_id']);
                        $this->db->where('rak_id', $v_detail['rak_id']);
                        $this->db->where('batch', $v_detail['batch']);
                        $this->db->where('tgl_exp', $v_detail['tgl_exp']);
                        $this->db->where('lks_id', $this->krm_id);
                        $this->db->update('farma.trn_stok');
                    } else {
                        // Jika tidak maka transaksi dibatalkan karena stok tidak ada
                        throw new Exception("Data barang tidak ditemukan dari stok!");
                    }
                    // Update stok barang end
                    // Update stok opname start
                    $this->db->where('brg_id', $v_detail['brg_id']);
                    $this->db->where('lks_id', $this->krm_id);
                    $this->db->where('rak_id', $v_detail['rak_id']);
                    $this->db->where('tgl_exp', $v_detail['tgl_exp']);
                    $this->db->where('batch', $v_detail['batch']);
                    $this->db->order_by('tgl_add', 'DESC');
                    $this->db->limit(1);
                    $stok_opname = $this->db->get('farma.trn_stok_opn');
                    if ($stok_opname->num_rows() > 0) {
                        $dt = $stok_opname->row();
                        if ($dt->sisa < (int) ($v_detail['qty'])) {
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
                        $this->db->set('lks_id', $this->krm_id);
                        $this->db->set('ket', date('d-m-Y H:i:s') . ' :: Simpan transaksi pembelian');
                        $this->db->insert('farma.trn_stok_opn');
                    } else {
                        // Jika tidak maka transaksi dibatalkan karena stok tidak ada
                        throw new Exception("Data barang tidak ditemukan dari stok!");
                    }
                    // Update stok opname end
                }

                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    $this->db->trans_rollback();
                    $this->msg = " Error : " . $this->apps->err_code($err['message']);
                    $this->state = "0";
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                }
            } else {
                $this->msg = "Variable yang dikirim tidak sesuai dengan ketentuan";
                $this->state = "0";
            }
        } catch (Exception $e) {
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

    private function submit_keuangan($trn_hd_id) {

        if (!empty($trn_hd_id)) {
            // Begin Insert ke transaksi keuangan
            $qry_trn_hd = $this->db->get_where("farma.trn_hd", array("id" => $trn_hd_id,))->row();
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
                                WHERE trn_hd_id = '" . $array['id'] . "'";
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
            $this->db->insert("rs.trn_keu_ft", $datafooter_keu);
            // End Insert ke transaksi keuangan

            if ($this->db->trans_status() === FALSE) {
                $err = $this->db->error();
                throw new Exception(" Error : " . $this->apps->err_code($err['message']));
            } else {
                return true;
            }
        } else {
            throw new Exception("Variable yang dikirim tidak sesuai dengan ketentuan");
        }
    }

    private function get_rekomendasi_obat($trn_hd_id, $id_brg, $qty) {
        while ($qty >= 0) {
            $strstok = "SELECT trn_stok.brg_id
                            , trn_stok.qty
                            , trn_stok.sat_id
                            , trn_stok.batch
                            , trn_stok.tgl_exp
                            , m_hrg.hrg_stp AS hrg_sat
                            , trn_stok.uq_kd
                            , trn_stok.rak_id 
                            FROM farma.trn_stok
                            LEFT JOIN (
                                    SELECT trn_dt.brg_id
                                       , trn_dt.tgl_exp
                                       , trn_dt.sat_id
                                       , trn_dt.qty 
                                    FROM farma.trn_dt
                                    JOIN farma.trn_hd ON trn_hd.id = trn_dt.trn_hd_id
                                    WHERE trn_hd.s_aktif IS NULL
                                        AND trn_hd.jns = '" . $this->jns . "'
                            ) AS jml_minta 
                             ON jml_minta.brg_id = trn_stok.brg_id
                               AND jml_minta.tgl_exp = trn_stok.tgl_exp
                            LEFT JOIN (SELECT * FROM farma.m_hrg WHERE m_hrg.jns = 'UM' AND m_hrg.is_act = '1') AS m_hrg
                             ON m_hrg.brg_id = trn_stok.brg_id
                             AND m_hrg.lks_id = trn_stok.lks_id
                            WHERE trn_stok.brg_id = '{$id_brg}'
                            AND trn_stok.lks_id = '{$this->krm_id}'
                            AND trn_stok.qty - CASE WHEN jml_minta.qty IS NULL 
                                    THEN 0 ELSE jml_minta.qty END > 0
                           ORDER BY trn_stok.tgl_exp ,trn_stok.qty DESC
                            LIMIT 1";
            $querystok = $this->db->query($strstok);
            $resstok = $querystok->result_array();
            foreach ($resstok as $value) {
                if ($qty >= $value['qty']) {
                    $jml = $value['qty'];
                } else {
                    $jml = $qty;
                }

                $datadetail = array(
                    "trn_hd_id" => $trn_hd_id,
                    "brg_id" => $value['brg_id'],
                    "qty" => $jml,
                    "sat_id" => $value['sat_id'],
                    "batch" => $value['batch'],
                    "tgl_exp" => $value['tgl_exp'],
                    "hrg_sat" => $value['hrg_sat'],
                    "sub_ttl" => ($value['hrg_sat'] * $jml),
                    "uq_kd" => $value['uq_kd'],
                    "rak_id" => $value['rak_id'],
                );

                $this->db->insert("farma.trn_dt", $datadetail);
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception("Insert data ke detail transaksi gagal!");
                }
                $qty = $qty - $jml;
            }
            if ($qty == 0) {
                break;
            }
        }
    }

    private function generate_kode_tran($kodejenistran) {
        $str = "SELECT max(substring(kd,10,8)) AS urut
                    FROM farma.trn_hd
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

}
