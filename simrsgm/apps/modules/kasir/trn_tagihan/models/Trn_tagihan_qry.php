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
 * Description of Trn_tagihan_qry
 *
 * @author adi
 */
class Trn_tagihan_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
    }

    public function select_data($id, $jns, $kd) {
        if ($jns === "200") {
            // Jika jenis transaksi dari Penjualan Farmasi
            $str = "SELECT trn_keu_hd.ref_kd as kd_tran
                    , trn_keu_hd.id
                    , m_psn.kd as kd_psn
                    , m_psn.nm as nm_psn
                    , m_lks.nm as nm_poli
                    , '' as nm_askes
                    , trn_keu_hd.tgl_trn 
                    , '' as nm_peg
                    , CASE 
                        WHEN trn_keu_hd.s_aktif is null then 'Tertagih'
                        WHEN trn_keu_hd.s_aktif = '1' THEN 'Lunas'
                        WHEN trn_keu_hd.s_aktif = '-1' THEN 'Dihapus'
                    END AS ket_stat
                    , trn_keu_hd.s_aktif as stat
                    , trn_keu_hd.ket as ket_batal
                    , trn_keu_hd.jns
                    FROM rs.trn_keu_hd
                    JOIN rs.m_psn on m_psn.id = trn_keu_hd.psn_id
                    join farma.m_lks on m_lks.id = trn_keu_hd.peg_id
                    where trn_keu_hd.jns = '200'
                    AND trn_keu_hd.id = '" . $id . "'
                    AND trn_keu_hd.ref_kd = '" . $kd . "'";
        } else if ($jns === "300") {
            // Jika jenis transaksi dari pendaftaran pasien 
            $str = "select 
                        trn_daftar.kd as kd_tran
                        , trn_daftar.id
                        , m_psn.kd as kd_psn
                        , m_psn.nm as nm_psn
                        , m_poli.nm as nm_poli
                        , ref_askes.nm as nm_askes
                        , trn_daftar.tgl_trn as tgl_trn
                        , m_peg.nm as nm_peg
                        , CASE 
                            WHEN trn_daftar.stat = '1' THEN 'Menunggu'
                            WHEN trn_daftar.stat = '2' THEN 'Sedang Ditangani'
                            WHEN trn_daftar.stat = '3' THEN 'Selesai'
                            WHEN trn_daftar.stat = '99' THEN 'Dibatalkan'
                            END AS ket_stat
                        , trn_daftar.stat
                        , trn_daftar.ket_batal
                        , trn_keu_hd.jns
                    from rs.trn_daftar
                    join rs.m_poli on m_poli.id = trn_daftar.poli_id
                    join rs.m_psn on trn_daftar.psn_id = m_psn.id
                    join rs.ref_askes on trn_daftar.askes_id = ref_askes.id
                    join rs.m_peg on m_peg.id = trn_daftar.peg_id
                    join rs.trn_keu_hd ON trn_daftar.kd = trn_keu_hd.ref_kd
                    WHERE trn_daftar.stat = '3'
                    AND trn_daftar.id = '" . $id . "'
                    AND trn_keu_hd.ref_kd = '" . $kd . "'";
        }

        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            $res = $query->row();
            return $res;
        } else {
            return $this->select_data_luar($id, $kd);
        }
    }

    public function get_daftar_pasien_dgm() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(kd_psn)', strtolower($q));
            $this->db->or_like('LOWER(nm_psn)', strtolower($q));
            $this->db->or_like('LOWER(kd_peg)', strtolower($q));
            $this->db->or_like('LOWER(nm_peg)', strtolower($q));
        }
        $this->db->order_by("case
                                when LOWER(kd_psn) like '" . strtolower($q) . "' then 1
                                when LOWER(kd_psn) like '" . strtolower($q) . "%' then 2
                                when LOWER(kd_psn) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("case
                                when LOWER(nm_psn) like '" . strtolower($q) . "' then 1
                                when LOWER(nm_psn) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm_psn) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("case
                                when LOWER(nm_peg) like '" . strtolower($q) . "' then 1
                                when LOWER(nm_peg) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm_peg) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $query = $this->db->get("(SELECT trn_keu_hd.id, 
                                        trn_daftar.kd AS kd_reg, 
                                        trn_daftar.psn_id, 
                                        trn_daftar.poli_id,
                                        m_psn.kd AS kd_psn,
                                        m_psn.nm AS nm_psn,
                                        trn_daftar.bng_id, 
                                        trn_daftar.tgl_trn, 
                                        trn_daftar.askes_id, 
                                        trn_daftar.no_askes, 
                                        trn_daftar.stat,  
                                        trn_daftar.peg_id, 
                                        m_peg.kd AS kd_peg,
                                        m_peg.nm AS nm_peg,
                                        trn_daftar.bl,
                                        saldo_mhs.saldo
                                  FROM rs.trn_daftar
                                JOIN rs.trn_keu_hd ON trn_keu_hd.ref_kd = trn_daftar.kd
                                JOIN rs.m_psn ON m_psn.id = trn_daftar.psn_id
                                JOIN rs.m_peg ON m_peg.id = trn_daftar.peg_id
                                JOIN rs.m_poli ON m_poli.id = trn_daftar.poli_id
                                JOIN rs.m_bng ON m_bng.id = trn_daftar.bng_id
                                LEFT JOIN (SELECT trn_deposit_log.peg_id, trn_deposit_log.tgl_trn, trn_deposit_log.saldo
                                    FROM sia.trn_deposit_log
                                    JOIN (SELECT peg_id, MAX(tgl_trn) AS tgl_trn
						FROM sia.trn_deposit_log GROUP BY peg_id) tgl_max 
                                    ON to_char(tgl_max.tgl_trn,'YYYYMMDDHHMISS') = to_char(trn_deposit_log.tgl_trn,'YYYYMMDDHHMISS')
                                        AND tgl_max.peg_id = trn_deposit_log.peg_id
                                    WHERE s_aktif = '1' ) AS saldo_mhs ON saldo_mhs.peg_id = m_peg.id
                                WHERE trn_daftar.poli_id = '1'
                                AND stat = '1'
                                AND to_char(trn_daftar.tgl_trn,'YYYY-MM-DD') >= '2018-10-01'
                                ORDER BY trn_daftar.tgl_trn DESC) as reg_dgm");
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['kd_psn'],
                    'nm_psn' => $value['nm_psn'],
                    'kd_peg' => $value['kd_peg'],
                    'nm_peg' => $value['nm_peg'],
                    'kd_reg' => $value['kd_reg'],
                    'tgl_trn' => datetime_id($value['tgl_trn']),
                    'saldo' => $value['saldo'],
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
                'nm_psn' => '',
                'kd_peg' => '',
                'nm_peg' => '',
                'kd_reg' => '',
                'tgl_trn' => '',
                'saldo' => '0',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }

    public function get_item() {
        $q = $this->input->get('q');
        $id = $this->input->get('id');
        if ($id) {
            $this->db->where('id', $id);
        } else {
            $this->db->like('LOWER(kd)', strtolower($q));
            $this->db->or_like('LOWER(nm)', strtolower($q));
            $this->db->or_like('LOWER(item_jns_nm)', strtolower($q));
        }
        $this->db->order_by("item_jns", "DESC");
        $this->db->order_by("case
                                when LOWER(kd) like '" . strtolower($q) . "' then 1
                                when LOWER(kd) like '" . strtolower($q) . "%' then 2
                                when LOWER(kd) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("case
                                when LOWER(nm) like '" . strtolower($q) . "' then 1
                                when LOWER(nm) like '" . strtolower($q) . "%' then 2
                                when LOWER(nm) like '%" . strtolower($q) . "' then 3
                                else 4 end");
        $this->db->order_by("kd", "ASC");
        $query = $this->db->get("(
                                SELECT id, kd AS item_jns
                                    , nm AS item_jns_nm, kd
                                    , nm, fix_cost AS hrg_sat
                                FROM rs.m_tarif_dasar
                                WHERE kd IN ('RBM','RLM')
                                UNION ALL
                                SELECT 
                                        m_tarif_trp_gigi.id, 
                                        'TDP' AS item_jns,
                                        'Tindakan Medis' AS item_jns_nm,
                                        m_trp_gigi.kd, 
                                        m_trp_gigi.nm,
                                        m_tarif_trp_gigi.tarif_fix AS hrg_sat
                                    FROM rs.m_trp_gigi
                                        JOIN rs.m_tarif_trp_gigi 
                                            ON m_tarif_trp_gigi.trp_gigi_id = m_trp_gigi.id
                                    WHERE m_trp_gigi.s_aktif = '1'
                                    AND m_tarif_trp_gigi.poli_id = '1'
                                    UNION ALL
                                    SELECT m_tarif_radiografis.id,
                                            'TIR' AS item_jns,
                                            'Tarif Instalasi Radiologi' AS item_jns_nm,
                                            m_radiografis.kd, 
                                            'Rongten ' || m_radiografis.nm,
                                            m_tarif_radiografis.tarif_fix AS hrg_sat
                                    FROM rs.m_radiografis
                                    JOIN rs.m_tarif_radiografis ON m_radiografis.id = m_tarif_radiografis.radiografis_id
                                    WHERE m_radiografis.s_aktif = '1'
                                    AND m_tarif_radiografis.jenis_hrg_id = '4'
                                    UNION ALL
                                    SELECT m_tarif_lab_dental.id,
                                            'LDT' AS item_jns,
                                            'Tarif Lab Dental' AS item_jns_nm,
                                            m_lab_dental.kd, 
                                            m_lab_dental.nm,
                                            m_tarif_lab_dental.tarif_fix AS hrg_sat
                                    FROM rs.m_lab_dental
                                    JOIN rs.m_tarif_lab_dental ON m_lab_dental.id = m_tarif_lab_dental.lab_dental_id
                                    WHERE m_lab_dental.s_aktif = '1'
                                    AND m_tarif_lab_dental.jenis_hrg_id = '4'
                                    UNION ALL
                                    SELECT m_hrg.id,
                                        'OBT' AS item_jns,
                                        'Tarif Obat dan Bahan' AS item_jns_nm,
                                        m_brg.kd, 
                                        m_brg.nm,
                                        m_hrg.hrg_stp AS hrg_sat
                                      FROM farma.m_brg
                                    JOIN farma.m_hrg ON m_brg.id = m_hrg.brg_id
                                    WHERE m_hrg.jns = 'UM'
                                    AND is_act = '1'
                                ) as reg_dgm");
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            foreach ($res as $value) {
                $d_arr[] = array(
                    'id' => $value['id'],
                    'text' => $value['nm'],
                    'kd' => $value['kd'],
                    'hrg_sat' => $value['hrg_sat'],
                    'item_jns' => $value['item_jns'],
                    'item_jns_nm' => $value['item_jns_nm'],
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
                'hrg_sat' => '',
                'item_jns' => '',
                'item_jns_nm' => '',
            );

            $data = array(
                'total_count' => 0,
                'incomplete_results' => true,
                'items' => $d_arr
            );
            return json_encode($data);
        }
    }

    public function get_bank() {
        $query = $this->db->get('rs.m_bank');
        return $query->result_array();
    }

    public function generate_tagihan_kasir() {
        $this->db->where(" (to_char(tgl_trn, 'YYYY-MM-DD') >= '2018-10-01' AND poli_id = '1' AND stat = '3') ");
        $qry_daftar = $this->db->get("rs.trn_daftar");
        if ($qry_daftar->num_rows() > 0) {
            $array = $qry_daftar->result_array();
            foreach ($array as $value) {
                echo $value['id'];
                echo "<br>";
                print_r($this->generate_tagihan($value['id'], "300"));
                echo "<br>";

                $str = "INSERT INTO rs.trn_keu_ft(
                                    trn_hd_id, 
                                    ttl_ktr, 
                                    ttl, 
                                    pmb, 
                                    byr, 
                                    kbl)
                        SELECT trn_keu_dt.trn_hd_id, 
                                SUM(CASE 
                                  WHEN trn_keu_dt.item_jns = 'DSJ' 
                                        OR trn_keu_dt.item_jns = 'DSP'
                                        OR trn_keu_dt.item_jns = 'ASJ' 
                                   THEN -(trn_keu_dt.sub_ttl)
                                  ELSE trn_keu_dt.sub_ttl END) ttl_ktr, 
                                SUM(CASE 
                                  WHEN trn_keu_dt.item_jns = 'DSJ' 
                                        OR trn_keu_dt.item_jns = 'DSP'
                                        OR trn_keu_dt.item_jns = 'ASJ' 
                                   THEN -(trn_keu_dt.sub_ttl)
                                  ELSE trn_keu_dt.sub_ttl END) ttl, 
                                SUM(CASE 
                                  WHEN trn_keu_dt.item_jns = 'DSJ' 
                                        OR trn_keu_dt.item_jns = 'DSP'
                                        OR trn_keu_dt.item_jns = 'ASJ' 
                                   THEN -(trn_keu_dt.sub_ttl)
                                  ELSE trn_keu_dt.sub_ttl END) pmb, 
                                SUM(CASE 
                                  WHEN trn_keu_dt.item_jns = 'DSJ' 
                                        OR trn_keu_dt.item_jns = 'DSP'
                                        OR trn_keu_dt.item_jns = 'ASJ' 
                                   THEN -(trn_keu_dt.sub_ttl)
                                  ELSE trn_keu_dt.sub_ttl END) byr,
                                  0 AS kbl
                          FROM rs.trn_keu_dt
                        JOIN rs.trn_keu_hd ON trn_keu_hd.id = trn_keu_dt.trn_hd_id
                        LEFT JOIN rs.trn_keu_ft ON trn_keu_ft.trn_hd_id = trn_keu_hd.id
                        WHERE trn_keu_hd.ref_kd = '" . $value['kd'] . "'
                        GROUP BY trn_keu_dt.trn_hd_id";
                $this->db->query($str);
                echo "Update tabel trn_keu_ft berhasil";
                echo "<br>";
                $str_upd = "UPDATE rs.trn_keu_hd SET s_aktif = '1' WHERE trn_keu_hd.ref_kd = '" . $value['kd'] . "'";
                echo "Update tabel trn_keu_hd s_aktif = 1 berhasil";
                echo "<br>";
                $this->db->query($str_upd);
            }
        }
    }

    public function generate_tagihan($id, $jns, $kd) {
        try {
            $trn_keu_hd_id = "";
            if ($jns === "200") {
                // Jika jenis transaksi adalah 200 (Penjualan obat maka 
                // langsung dikembalikan ID transaksi Keuangannya)
                $trn_keu_hd_id = $id;
                $this->msg = "Data tagihan berhasil di proses!";
                $this->state = "0";
            } else if ($jns === "300") {
                // Generate tagihan dari sim baru
                // Jika jenis transaksi dari pendaftaran pasien 
                // Maka harus dibuatkan tagihan terlebih dahulu
                $qry_daftar = $this->db->get_where("rs.trn_daftar", array("id" => intval($id), "kd" => $kd,));
                if ($qry_daftar->num_rows() === 0) {
                    //Jika tidak ada cek pada tabel rujukan pasien luar:
                    $row_rujukan = $this->db->get_where("rs.trn_rujukan", array("id" => intval($id), "kd" => $kd))->row();
                    if ($row_rujukan) {
                        $rujukan_kd = $row_rujukan->kd;
                        $rujukan_id = $row_rujukan->id;
                        $jenis_hrg_id = $row_rujukan->jenis_hrg_id;

                        $this->db->where("ref_kd", $rujukan_kd);
                        $qry_keuangan = $this->db->get("rs.trn_keu_hd");
                        $row_keuangan = $qry_keuangan->row();

                        $trn_keu_hd_id = $row_keuangan->id;
                        // Begin Cek data tagihan tindakan Kode (TDP) :
                        $this->db->where("trn_hd_id", $trn_keu_hd_id);
                        $this->db->where(" (item_jns <> 'RLL' AND item_jns <> 'RBL') ");
                        $this->db->delete("rs.trn_keu_dt");

                        // Begin Cek data tagihan rongten Kode (TIR) :
                        $this->db->where("trn_hd_id", $trn_keu_hd_id);
                        $this->db->where("item_jns", "TIR");
                        $this->db->delete("rs.trn_keu_dt");

                        $this->db->select("m_tarif_radiografis.id"
                                . ", m_radiografis.nm"
                                . ", ( CASE "
                                . " WHEN m_tarif_radiografis.tarif_fix IS NULL "
                                . " THEN 0 "
                                . " ELSE m_tarif_radiografis.tarif_fix END"
                                . " ) AS tarif_fix"
                                . ", ( CASE "
                                . " WHEN m_tarif_radiografis.hrg_jual IS NULL "
                                . " THEN 0 "
                                . " ELSE m_tarif_radiografis.hrg_jual END"
                                . " ) AS hrg_jual"
                                . ", ( CASE "
                                . " WHEN m_tarif_radiografis.jasmed IS NULL "
                                . " THEN 0 "
                                . " ELSE m_tarif_radiografis.jasmed END"
                                . " ) AS jasmed"
                        );
                        $this->db->join("rs.trn_rujukan_radiologi", "trn_rujukan_radiologi.rujukan_id = trn_rujukan.id");
                        $this->db->join("rs.m_radiografis", "trn_rujukan_radiologi.radiografis_id = m_radiografis.id");
                        $this->db->join(" ( SELECT * FROM rs.m_tarif_radiografis WHERE jenis_hrg_id = '{$jenis_hrg_id}' ) AS m_tarif_radiografis", "m_tarif_radiografis.radiografis_id = m_radiografis.id", "LEFT");
                        $this->db->where("trn_rujukan.id", intval($rujukan_id));
                        $this->db->where("trn_rujukan.stat <>", "-1");
                        $qry_rongten = $this->db->get("rs.trn_rujukan");
//                            echo $this->db->last_query();
                        if ($qry_rongten->num_rows() > 0) {
                            $arr_rongten = $qry_rongten->result();
                            foreach ($arr_rongten as $value) {
                                $datadetail = array(
                                    "trn_hd_id" => $trn_keu_hd_id,
                                    "item_id" => $value->id,
                                    "item_jns" => "TIR",
                                    "item_nm" => "Rongten - " . $value->nm,
                                    "qty" => "1",
                                    "batch" => '',
                                    "hrg_sat" => (float) $value->tarif_fix,
                                    "disc_ps" => '0',
                                    "ppn" => '0',
                                    "sub_ttl" => (float) $value->tarif_fix,
                                    "hrg_jual" => (float) $value->hrg_jual, //((float) $value->tarif_fix - (float) $value->jasmed)
                                    "jasmed" => (float) $value->jasmed,
                                );
                                $this->db->insert("rs.trn_keu_dt", $datadetail);
                            }
                        }
                        // End Cek data tagihan rongten Kode (TIR) :
                        $this->msg = "Data tagihan berhasil di proses!";
                        $this->state = "1";
                    } else {
                        throw new Exception("ID pendaftaran tidak ditemukan!");
                    }
                } else {
                    $row_daftar = $qry_daftar->row();

                    $poli_id = $row_daftar->poli_id;
                    $daftar_kd = $row_daftar->kd;
                    $daftar_id = $row_daftar->id;
                    $daftar_psn_id = $row_daftar->psn_id;

                    $this->db->where("ref_kd", $daftar_kd);
                    $qry_keuangan = $this->db->get("rs.trn_keu_hd");
                    if ($qry_keuangan->num_rows() === 0) {
                        throw new Exception("Kode referensi pendaftaran di transaksi keuangan tidak ditemukan!");
                    } else {
                        $this->db->trans_begin();
                        $row_keuangan = $qry_keuangan->row();

                        $trn_keu_hd_id = $row_keuangan->id;
                        $poli_arr = array('2', '3');
                        if (in_array($poli_id, $poli_arr)) {
                            // Jika poli nya umum atau poli spesialis
                            // Belum termasuk perhitungan untuk poli mahasiswa
                            // Begin Mengecek apakah dokter spesialis atau umum
                            $cek_poli_id = $this->cek_stat_spesialis($id, $daftar_psn_id);
                            if ($cek_poli_id) {
                                // Jika ada result maka poli akan di ganti dari cek_stat_spesialis
                                $poli_id = $cek_poli_id;
                            }
                            // End Mengecek apakah dokter spesialis atau umum
                            // Begin Cek data tagihan tindakan Kode (TDP) :
                            //if($trn_keu_hd_id!==4848){
                            $this->db->where("trn_hd_id", $trn_keu_hd_id);
                            $this->db->where("item_jns", "TDP");
                            $this->db->delete("rs.trn_keu_dt");
                            //}

                            $this->db->select("m_tarif_trp_gigi.id, m_trp_gigi.nm"
                                    . ", ( CASE "
                                    . " WHEN m_tarif_trp_gigi.tarif_fix IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_trp_gigi.tarif_fix END"
                                    . " ) AS tarif_fix"
                                    . ", ( CASE "
                                    . " WHEN m_tarif_trp_gigi.hrg_jual IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_trp_gigi.hrg_jual END"
                                    . " ) AS hrg_jual"
                                    . ", ( CASE "
                                    . " WHEN m_tarif_trp_gigi.jasmed IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_trp_gigi.jasmed END"
                                    . " ) AS jasmed"
                                    . ", trn_odon_tindak.trp_gigi_id"
                                    . ", m_tarif_trp_gigi.poli_id"
                            );
                            $this->db->join("rs.trn_odon_tindak", "trn_odon_tindak.rm_psn_id = trn_rm_psn.id");
                            $this->db->join("rs.m_trp_gigi", "m_trp_gigi.id = trn_odon_tindak.trp_gigi_id");
                            $this->db->join("rs.m_tarif_trp_gigi", "m_tarif_trp_gigi.trp_gigi_id = m_trp_gigi.id", "LEFT");
                            $this->db->where("trn_rm_psn.daftar_id", intval($id));
                            $this->db->where("trn_rm_psn.psn_id", intval($daftar_psn_id));
//                            $this->db->where("m_tarif_trp_gigi.poli_id", intval($poli_id));
                            $qry_tindakan = $this->db->get("rs.trn_rm_psn");
                            if ($qry_tindakan->num_rows() > 0) {
                                $arr_tindakan = $qry_tindakan->result();
                                foreach ($arr_tindakan as $value) {
                                    $cek_poli_id = $this->cek_stat_spesialis($id, $daftar_psn_id, $value->trp_gigi_id);
                                    if ($cek_poli_id == $value->poli_id) {
                                        $datadetail = array(
                                            "trn_hd_id" => $trn_keu_hd_id,
                                            "item_id" => $value->id,
                                            "item_jns" => "TDP",
                                            "item_nm" => $value->nm,
                                            "qty" => "1",
                                            "batch" => '',
                                            "hrg_sat" => (float) $value->tarif_fix,
                                            "disc_ps" => '0',
                                            "ppn" => '0',
                                            "sub_ttl" => (float) $value->tarif_fix,
                                            "hrg_jual" => (float) $value->hrg_jual, //((float) $value->tarif_fix - (float) $value->jasmed)
                                            "jasmed" => (float) $value->jasmed,
                                        );
                                        $this->db->insert("rs.trn_keu_dt", $datadetail);
                                    }
                                }
                            }
                            // End Cek data tagihan tindakan Kode (TDP) :
                            // Begin Cek data tagihan rongten Kode (TIR) :
                            $this->db->where("trn_hd_id", $trn_keu_hd_id);
                            $this->db->where("item_jns", "TIR");
                            $this->db->delete("rs.trn_keu_dt");

                            $this->db->select("m_tarif_radiografis.id"
                                    . ", m_radiografis.nm"
                                    . ", ( CASE "
                                    . " WHEN m_tarif_radiografis.tarif_fix IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_radiografis.tarif_fix END"
                                    . " ) AS tarif_fix"
                                    . ", ( CASE "
                                    . " WHEN m_tarif_radiografis.hrg_jual IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_radiografis.hrg_jual END"
                                    . " ) AS hrg_jual"
                                    . ", ( CASE "
                                    . " WHEN m_tarif_radiografis.jasmed IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_radiografis.jasmed END"
                                    . " ) AS jasmed"
                            );
                            $this->db->join("rs.trn_rujukan", "trn_rujukan.rm_psn_id = trn_rm_psn.id");
                            $this->db->join("rs.trn_rujukan_radiologi", "trn_rujukan_radiologi.rujukan_id = trn_rujukan.id");
                            $this->db->join("rs.m_radiografis", "trn_rujukan_radiologi.radiografis_id = m_radiografis.id");
                            $this->db->join(" ( SELECT * FROM rs.m_tarif_radiografis WHERE jenis_hrg_id = 3 ) AS m_tarif_radiografis", "m_tarif_radiografis.radiografis_id = m_radiografis.id", "LEFT");
                            $this->db->where("trn_rm_psn.daftar_id", intval($id));
                            $this->db->where("trn_rm_psn.psn_id", intval($daftar_psn_id));
                            $this->db->where(" ( trn_rujukan.stat = '1' OR trn_rujukan.stat = '2' ) ");
                            $qry_rongten = $this->db->get("rs.trn_rm_psn");
//                            echo $this->db->last_query();
                            if ($qry_rongten->num_rows() > 0) {
                                $arr_rongten = $qry_rongten->result();
                                foreach ($arr_rongten as $value) {
                                    $datadetail = array(
                                        "trn_hd_id" => $trn_keu_hd_id,
                                        "item_id" => $value->id,
                                        "item_jns" => "TIR",
                                        "item_nm" => "Rongten - " . $value->nm,
                                        "qty" => "1",
                                        "batch" => '',
                                        "hrg_sat" => (float) $value->tarif_fix,
                                        "disc_ps" => '0',
                                        "ppn" => '0',
                                        "sub_ttl" => (float) $value->tarif_fix,
                                        "hrg_jual" => (float) $value->hrg_jual, //((float) $value->tarif_fix - (float) $value->jasmed)
                                        "jasmed" => (float) $value->jasmed,
                                    );
                                    $this->db->insert("rs.trn_keu_dt", $datadetail);
                                }
                            }
                            // End Cek data tagihan rongten Kode (TIR) :
                            // Begin Cek data tagihan obat Kode (OBT) :
                            $this->db->where("trn_hd_id", $trn_keu_hd_id);
                            $this->db->where("item_jns", "OBT");
                            $this->db->delete("rs.trn_keu_dt");

                            $this->db->select("m_brg.id, m_brg.nm,trn_rsp_dt.qty, m_hrg.hrg_stp");

                            $this->db->join("rs.trn_rm_psn", "trn_rm_psn.id = trn_rsp_hd.ref_id");
                            $this->db->join("farma.trn_rsp_dt", "trn_rsp_dt.trn_rsp_hd_id = trn_rsp_hd.id");
                            $this->db->join("farma.m_brg", "m_brg.id = trn_rsp_dt.brg_id");
                            $this->db->join("farma.m_hrg", "m_hrg.brg_id = m_brg.id", "LEFT");

                            $this->db->where("m_hrg.jns", "UM");
                            $this->db->where("m_hrg.lks_id", "1");
                            $this->db->where("trn_rsp_hd.psn_id", intval($daftar_psn_id));
                            $this->db->where("trn_rm_psn.daftar_id", $daftar_id);

                            $qry_resep = $this->db->get("farma.trn_rsp_hd");
                            if ($qry_resep->num_rows() > 0) {
                                $arr_tindakan = $qry_resep->result();
                                foreach ($arr_tindakan as $value) {
                                    $datadetail = array(
                                        "trn_hd_id" => $trn_keu_hd_id,
                                        "item_id" => $value->id,
                                        "item_jns" => "OBT",
                                        "item_nm" => $value->nm,
                                        "qty" => (float) $value->qty,
                                        "batch" => '',
                                        "hrg_sat" => (float) $value->hrg_stp,
                                        "disc_ps" => '0',
                                        "ppn" => '0',
                                        "sub_ttl" => (float) $value->qty * (float) $value->hrg_stp,
                                    );
                                    $this->db->insert("rs.trn_keu_dt", $datadetail);
                                }
                            }
                            // End Cek data tagihan obat Kode (OBT) :
                            // Begin Cek data diskon jasa medis Kode (DSJ) :
                            $this->db->where("trn_hd_id", $trn_keu_hd_id);
                            $this->db->where("item_jns", "DSJ");
                            $this->db->delete("rs.trn_keu_dt");

                            $this->db->where("trn_hd_id", $trn_keu_hd_id);
                            $this->db->where("item_jns", "DSP");
                            $this->db->delete("rs.trn_keu_dt");

                            $this->db->select("m_tarif_trp_gigi.id, m_trp_gigi.nm"
                                    . ", trn_odon_tindak.trp_gigi_id, m_tarif_trp_gigi.poli_id"
                                    . ", ( CASE "
                                    . " WHEN m_tarif_trp_gigi.jasmed IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_trp_gigi.jasmed END"
                                    . " ) AS jasmed"
                                    . ", ( CASE "
                                    . " WHEN m_psn_gol.jasmed_disc_ps IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_psn_gol.jasmed_disc_ps END"
                                    . " ) AS jasmed_disc_ps "
                                    . ", ( CASE "
                                    . " WHEN m_tarif_trp_gigi.laba IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_trp_gigi.laba END"
                                    . " ) AS laba"
                                    . ", ( CASE "
                                    . " WHEN m_psn_gol.profit_rs_ps IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_psn_gol.profit_rs_ps END"
                                    . " ) AS profit_rs_ps ");
                            $this->db->join("rs.trn_odon_tindak", "trn_odon_tindak.rm_psn_id = trn_rm_psn.id");
                            $this->db->join("rs.m_trp_gigi", "m_trp_gigi.id = trn_odon_tindak.trp_gigi_id");
                            $this->db->join("rs.m_tarif_trp_gigi", "m_tarif_trp_gigi.trp_gigi_id = m_trp_gigi.id", "LEFT");
                            $this->db->join("rs.m_psn", "m_psn.id = trn_rm_psn.psn_id");
                            $this->db->join("rs.m_psn_gol", "m_psn_gol.id = m_psn.psn_gol_id", "LEFT");
                            $this->db->where("trn_rm_psn.daftar_id", intval($id));
                            $this->db->where("trn_rm_psn.psn_id", intval($daftar_psn_id));
                            $this->db->where("m_tarif_trp_gigi.poli_id", intval($poli_id));
                            $qry_disc_tindakan = $this->db->get("rs.trn_rm_psn");
//                        echo $this->db->last_query();
                            if ($qry_disc_tindakan->num_rows() > 0) {
                                $arr_disc_tindakan = $qry_disc_tindakan->result();
//                                var_dump($arr_disc_tindakan);
                                foreach ($arr_disc_tindakan as $value) {

                                    $cek_poli_id = $this->cek_stat_spesialis($id, $daftar_psn_id, $value->trp_gigi_id);
//                                    var_dump($cek_poli_id);
                                    if ($cek_poli_id == $value->poli_id) {
                                        if ($value->jasmed_disc_ps > 0) {
                                            // Jika ada diskon untuk jasa medis
                                            $datadetail = array(
                                                "trn_hd_id" => $trn_keu_hd_id,
                                                "item_id" => $value->id,
                                                "item_jns" => "DSJ",
                                                "item_nm" => "Diskon Jasa Medis Tindakan : " . $value->nm,
                                                "qty" => "1",
                                                "batch" => '',
                                                "hrg_sat" => (
                                                round(((float) $value->jasmed_disc_ps / 100) * $value->jasmed)
                                                ),
                                                "disc_ps" => '0',
                                                "ppn" => '0',
                                                "sub_ttl" => (
                                                round(((float) $value->jasmed_disc_ps / 100) * $value->jasmed)
                                                ),
                                            );
                                            $this->db->insert("rs.trn_keu_dt", $datadetail);
                                        }

                                        if ($value->profit_rs_ps > 0) {
                                            // Jika ada diskon untuk profit rs
                                            $datadetail = array(
                                                "trn_hd_id" => $trn_keu_hd_id,
                                                "item_id" => $value->id,
                                                "item_jns" => "DSP",
                                                "item_nm" => "Diskon RS Tindakan : " . $value->nm,
                                                "qty" => "1",
                                                "batch" => '',
                                                "hrg_sat" => (
                                                round(((float) $value->profit_rs_ps / 100) * $value->laba)
                                                ),
                                                "disc_ps" => '0',
                                                "ppn" => '0',
                                                "sub_ttl" => (
                                                round(((float) $value->profit_rs_ps / 100) * $value->laba)
                                                ),
                                            );
                                            $this->db->insert("rs.trn_keu_dt", $datadetail);
                                        }
                                    }
                                }
                            }
                            // End Cek data diskon jasa medis Kode (DSJ) :
                            // Begin Cek data Asuransi Mahasiswa Kode (ASJ) :
                            $this->db->where("trn_hd_id", $trn_keu_hd_id);
                            $this->db->where("item_jns", "ASJ");
                            $this->db->delete("rs.trn_keu_dt");
//
//                            $this->db->select("m_psn.kel_psn_id ");
//                            $this->db->join("rs.trn_odon_tindak", "trn_odon_tindak.rm_psn_id = trn_rm_psn.id");
//                            $this->db->join("rs.m_trp_gigi", "m_trp_gigi.id = trn_odon_tindak.trp_gigi_id");
//                            $this->db->join("rs.m_tarif_trp_gigi", "m_tarif_trp_gigi.trp_gigi_id = m_trp_gigi.id", "LEFT");
//                            $this->db->join("rs.m_psn", "m_psn.id = trn_rm_psn.psn_id");
//                            $this->db->where("m_psn.kel_psn_id", "11");
//                            $this->db->where("trn_rm_psn.daftar_id", intval($id));
//                            $this->db->where("trn_rm_psn.psn_id", intval($daftar_psn_id));
//                            $this->db->where("m_tarif_trp_gigi.poli_id", intval($poli_id));
//                            $qry_asuransi_tindakan = $this->db->get("rs.trn_rm_psn");
//                            if ($qry_asuransi_tindakan->num_rows() > 0) {
//                                $this->db->select("SUM(sub_ttl) AS sub_ttl");
//                                $this->db->where("item_jns <>", "DSJ");
//                                $this->db->where("item_jns <>", "DSP");
//                                $this->db->where("item_jns <>", "ASJ");
//                                $this->db->where("trn_hd_id", $trn_keu_hd_id);
//                                $qry_sub_ttl = $this->db->get("rs.trn_keu_dt");
//                                if ($qry_sub_ttl) {
//                                    // Jika subtotal tidakan ada :
//                                    $row_sub_ttl = $qry_sub_ttl->row();
//                                    if (intval($row_sub_ttl->sub_ttl) > 500000) {
//                                        $plafon = 500000;
//                                    } else {
//                                        $plafon = intval($row_sub_ttl->sub_ttl);
//                                    }
//                                    $arr_disc_tindakan = $qry_asuransi_tindakan->row();
//                                    $datadetail = array(
//                                        "trn_hd_id" => $trn_keu_hd_id,
//                                        "item_id" => '1',
//                                        "item_jns" => "ASJ",
//                                        "item_nm" => "Asuransi Mahasiswa",
//                                        "qty" => "1",
//                                        "batch" => '',
//                                        "hrg_sat" => ((float) $plafon),
//                                        "disc_ps" => '0',
//                                        "ppn" => '0',
//                                        "sub_ttl" => ((float) $plafon),
//                                    );
//                                    $this->db->insert("rs.trn_keu_dt", $datadetail);
//                                }
//                            }
                            // End Cek data diskon Asuransi Mahasiswa Kode (ASJ) :    

                            $this->msg = "Data tagihan berhasil di proses!";
                            $this->state = "1";
                        } else {
                            // Begin Cek data tagihan tindakan Kode (TDP) :
                            $this->db->where("trn_hd_id", $trn_keu_hd_id);
                            $this->db->where("item_jns", "TDP");
                            $this->db->delete("rs.trn_keu_dt");

                            $this->db->select("m_tarif_trp_gigi.id, m_trp_gigi.nm"
                                    . ", ( CASE "
                                    . " WHEN m_tarif_trp_gigi.tarif_fix IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_trp_gigi.tarif_fix END"
                                    . " ) AS tarif_fix"
                                    . ", ( CASE "
                                    . " WHEN m_tarif_trp_gigi.hrg_jual IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_trp_gigi.hrg_jual END"
                                    . " ) AS hrg_jual"
                                    . ", ( CASE "
                                    . " WHEN m_tarif_trp_gigi.jasmed IS NULL "
                                    . " THEN 0 "
                                    . " ELSE m_tarif_trp_gigi.jasmed END"
                                    . " ) AS jasmed"
                            );
                            $this->db->join("rs.trn_odon_tindak", "trn_odon_tindak.rm_psn_id = trn_rm_psn.id");
                            $this->db->join("rs.m_trp_gigi", "m_trp_gigi.id = trn_odon_tindak.trp_gigi_id");
                            $this->db->join(" ( SELECT * FROM rs.m_tarif_trp_gigi WHERE poli_id = " . intval($poli_id) . " ) AS m_tarif_trp_gigi", "m_tarif_trp_gigi.trp_gigi_id = m_trp_gigi.id", "LEFT");
                            $this->db->where("trn_rm_psn.daftar_id", intval($id));
                            $this->db->where("trn_rm_psn.psn_id", intval($daftar_psn_id));
//                            $this->db->where("m_tarif_trp_gigi.poli_id", intval($poli_id));
                            $qry_tindakan = $this->db->get("rs.trn_rm_psn");
                            if ($qry_tindakan->num_rows() > 0) {
                                $arr_tindakan = $qry_tindakan->result();
                                foreach ($arr_tindakan as $value) {
                                    $datadetail = array(
                                        "trn_hd_id" => $trn_keu_hd_id,
                                        "item_id" => $value->id,
                                        "item_jns" => "TDP",
                                        "item_nm" => $value->nm,
                                        "qty" => "1",
                                        "batch" => '',
                                        "hrg_sat" => (float) $value->tarif_fix,
                                        "disc_ps" => '0',
                                        "ppn" => '0',
                                        "sub_ttl" => (float) $value->tarif_fix,
                                        "hrg_jual" => (float) $value->hrg_jual, //((float) $value->tarif_fix - (float) $value->jasmed)
                                        "jasmed" => (float) $value->jasmed,
                                    );
                                    $this->db->insert("rs.trn_keu_dt", $datadetail);
                                }
                            }
                            // End Cek data tagihan tindakan Kode (TDP) :
                            // Begin Cek data tagihan obat Kode (OBT) :
                            $this->db->where("trn_hd_id", $trn_keu_hd_id);
                            $this->db->where("item_jns", "OBT");
                            $this->db->delete("rs.trn_keu_dt");

                            $this->db->select("m_brg.id, m_brg.nm,trn_rsp_dt.qty, m_hrg.hrg_stp");

                            $this->db->join("rs.trn_rm_psn", "trn_rm_psn.id = trn_rsp_hd.ref_id");
                            $this->db->join("farma.trn_rsp_dt", "trn_rsp_dt.trn_rsp_hd_id = trn_rsp_hd.id");
                            $this->db->join("farma.m_brg", "m_brg.id = trn_rsp_dt.brg_id");
                            $this->db->join("farma.m_hrg", "m_hrg.brg_id = m_brg.id", "LEFT");

                            $this->db->where("m_hrg.jns", "UM");
                            $this->db->where("m_hrg.lks_id", "1");
                            $this->db->where("trn_rsp_hd.psn_id", intval($daftar_psn_id));
                            $this->db->where("trn_rm_psn.daftar_id", $daftar_id);

                            $qry_resep = $this->db->get("farma.trn_rsp_hd");
                            if ($qry_resep->num_rows() > 0) {
                                $arr_tindakan = $qry_resep->result();
                                foreach ($arr_tindakan as $value) {
                                    $datadetail = array(
                                        "trn_hd_id" => $trn_keu_hd_id,
                                        "item_id" => $value->id,
                                        "item_jns" => "OBT",
                                        "item_nm" => $value->nm,
                                        "qty" => (float) $value->qty,
                                        "batch" => '',
                                        "hrg_sat" => (float) $value->hrg_stp,
                                        "disc_ps" => '0',
                                        "ppn" => '0',
                                        "sub_ttl" => (float) $value->qty * (float) $value->hrg_stp,
                                    );
                                    $this->db->insert("rs.trn_keu_dt", $datadetail);
                                }
                            }
                            // End Cek data tagihan obat Kode (OBT) : 
                            $this->msg = "Data tagihan berhasil di proses!";
                            $this->state = "1";
                        }

                        $this->db->trans_commit();
                    }
                }
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => "Informasi",
            'msg' => $this->msg,
            'state' => $this->state,
            'trn_keu_hd_id' => $trn_keu_hd_id,
        );
        return $arr;
    }

    public function get_total_diskon_rp() {
        $id = $this->input->post('id');

        $this->db->select("SUM(sub_ttl) AS total");
        $this->db->where("trn_hd_id", $id);
        $this->db->where_not_in("item_jns", array('DSJ', 'DSP', 'ASJ'));
        $res_total = $this->db->get("rs.trn_keu_dt")->row();
        if ($res_total) {
            $total = $res_total->total;
        } else {
            $total = 0;
        }

        $this->db->select("SUM(sub_ttl) AS diskon");
        $this->db->where("trn_hd_id", $id);
        $this->db->where_in("item_jns", array('DSJ', 'DSP', 'ASJ'));
        $res = $this->db->get("rs.trn_keu_dt")->row();
        if ($res) {
            $diskon = $res->diskon;
        } else {
            $diskon = 0;
        }
        $arr = array(
            'state' => "1",
            'total' => round($total),
            'diskon' => round($diskon),
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }

    public function hapus_list() {
        try {
            $array = $this->input->post();
            if (!empty($array['trn_dt_id'])) {
                $this->db->trans_begin();

                $this->db->where("id", $array['trn_dt_id']);
                $this->db->delete("rs.trn_keu_dt");

                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    throw new Exception(" Error : " . $this->apps->err_code($err['message']));
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                }
            } else {
                throw new Exception("Variable yang dikirim tidak sesuai dengan ketentuan");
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

    public function update_list() {
        try {
            $array = $this->input->post();
            if (!empty($array['id'])) {
                $this->db->trans_begin();

                // Update header transaction start
                if ($array['item_id'] === "1") {

                    // Jika jenis transaksi dari pendaftaran pasien 
                    // Maka harus dibuatkan tagihan terlebih dahulu
                    $str_daftar = "SELECT trn_daftar.poli_id, trn_daftar.psn_id, trn_daftar.id
                                FROM rs.trn_keu_hd
                              JOIN rs.trn_daftar ON trn_daftar.kd = trn_keu_hd.ref_kd
                              WHERE trn_keu_hd.id = '" . intval($array['id']) . "'";
                    $qry_daftar = $this->db->query($str_daftar);
                    if ($qry_daftar->num_rows() === 0) {
                        throw new Exception("ID pendaftaran tidak ditemukan!");
                    } else {
                        $row_daftar = $qry_daftar->row();
                        $psn_id = $row_daftar->psn_id;
                        $id = $row_daftar->id;
                        $poli_id = $row_daftar->poli_id;

                        // Begin Mengecek apakah dokter spesialis atau umum
                        $cek_poli_id = $this->cek_stat_spesialis($id, $psn_id);
                        if ($cek_poli_id) {
                            $poli_id = $cek_poli_id;
                        }
                        // End Mengecek apakah dokter spesialis atau umum

                        $str_jasmed = "SELECT SUM(jasmed * qty) AS total_jasmed
                                        FROM rs.trn_keu_dt
                                      WHERE trn_keu_dt.trn_hd_id = '" . intval($array['id']) . "'";
                        $qry_jasmed = $this->db->query($str_jasmed);
                        if ($qry_jasmed->num_rows() > 0) {
                            $res_jasmed = $qry_jasmed->row();

                            $datadetail = array(
                                "trn_hd_id" => $array['id'],
                                "item_id" => $array['item_id'],
                                "item_jns" => "DSJ",
                                "item_nm" => $array['ket_item'],
                                "qty" => "1",
                                "batch" => '',
                                "hrg_sat" => ((int) $array['hrg_sat'] / 100 * (int) $res_jasmed->total_jasmed),
                                "disc_ps" => '0',
                                "ppn" => '0',
                                "sub_ttl" => ((int) $array['hrg_sat'] / 100 * (int) $res_jasmed->total_jasmed),
                            );
                            $this->db->insert("rs.trn_keu_dt", $datadetail);
                        } else {
                            throw new Exception("Tarif tidak ditemukan");
                        }
                    }
                } else {
                    throw new Exception("Variable yang dikirim tidak sesuai dengan ketentuan");
                }

                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    throw new Exception(" Error : " . $this->apps->err_code($err['message']));
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                }
            } else {
                throw new Exception("Variable yang dikirim tidak sesuai dengan ketentuan");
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

    public function update_subtotal() {
        try {
            $array = $this->input->post();
            if (!empty($array['id'])) {
                $this->db->trans_begin();

                // Update header transaction start
                if ($array['id']) {
                    $hrg_sat = $this->db->get_where("rs.trn_keu_dt", array("id" => $array['id']))->row();
                    $this->db->set("qty", (float) $array['qty']);
                    $this->db->set("sub_ttl", (float) $array['qty'] * (float) $hrg_sat->hrg_sat);
                    $this->db->where("id", $array['id']);
                    $this->db->update("rs.trn_keu_dt");
                } else {
                    throw new Exception("Variable yang dikirim tidak sesuai dengan ketentuan");
                }

                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    throw new Exception(" Error : " . $this->apps->err_code($err['message']));
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                }
            } else {
                throw new Exception("Variable yang dikirim tidak sesuai dengan ketentuan");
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

    public function update_list_manual() {
        try {
            $array = $this->input->post();
            if (!empty($array['trn_hd_id'])) {
                $this->db->trans_begin();

                // Update header transaction start
                if ($array['item_id'] && $array['hrg_sat']) {
                    $datadetail = array(
                        "trn_hd_id" => $array['trn_hd_id'],
                        "item_id" => $array['item_id'],
                        "item_jns" => $array['item_jns'],
                        "item_nm" => $array['item_nm'],
                        "qty" => $array['qty'],
                        "batch" => '',
                        "hrg_sat" => ((int) $array['hrg_sat']),
                        "disc_ps" => '0',
                        "ppn" => '0',
                        "sub_ttl" => ((int) $array['hrg_sat']),
                    );
                    $this->db->insert("rs.trn_keu_dt", $datadetail);
                } else {
                    throw new Exception("Variable yang dikirim tidak sesuai dengan ketentuan");
                }

                if ($this->db->trans_status() === FALSE) {
                    $err = $this->db->error();
                    throw new Exception(" Error : " . $this->apps->err_code($err['message']));
                } else {
                    $this->db->trans_commit();
                    $this->msg = "Data berhasil di simpan";
                    $this->state = "1";
                }
            } else {
                throw new Exception("Variable yang dikirim tidak sesuai dengan ketentuan");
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

    public function simpan_transaksi_manual() {
        try {
            $array = $this->input->post();
            if (!empty($array['trn_hd_id'])) {
                $this->db->trans_begin();

                // Update transaksi pendaftaran mahasiswa begin
                $dt_keu = $this->db->get_where("rs.trn_keu_hd", array('id' => $array['trn_hd_id']))->row();
                if ($dt_keu) {
                    $dataheader = array(
                        "tgl_edit" => date("Y-m-d H:i:s"),
                        "stat" => '3',
                    );
                    $this->db->where('kd', $dt_keu->ref_kd);
                    $this->db->update("rs.trn_daftar", $dataheader);
                }
                // Update transaksi pendaftaran mahasiswa end
                // Update header transaction start
                if ($array['bank_id'] == "") {
                    $jns_byr = "TUN";
                } else if (intval($array['bank_id']) > 0) {
                    $jns_byr = "BNK";
                } else if (intval($array['bank_id']) == "DPS") {
                    $jns_byr = "DPS";
                }
                $dataheader = array(
                    "bank_id" => ($array['bank_id'] !== "" && intval($array['bank_id']) > 0) ? $array['bank_id'] : null,
                    "jns_byr" => $jns_byr,
                    "tgl_add" => date("Y-m-d H:i:s"),
                    "s_aktif" => '1',
                    "user_id" => $this->session->userdata('userid'),
                );
                $this->db->where('id', $array['trn_hd_id']);
                $this->db->update("rs.trn_keu_hd", $dataheader);
                // Update header transaction end
                // Update footer transaction start
                $this->db->where('trn_hd_id', $array['trn_hd_id']);
                $this->db->delete("rs.trn_keu_ft");

                $datafooter = array(
                    "trn_hd_id" => $array['trn_hd_id'],
                    "ttl_ktr" => $array['ttl_ktr'],
                    "disc_rp" => $array['t_disc_rp'],
                    "disc_ps" => $array['t_disc_ps'],
                    "ppn_ps" => $array['ppn_ps'],
                    "ttl" => $array['ttl'],
                    "pmb" => $array['pmb'],
                    "byr" => $array['byr'],
                    "kbl" => $array['kbl'],
                );
                $this->db->insert("rs.trn_keu_ft", $datafooter);
                // Update footer transaction end
                // Update pembayaran via deposit start
                if ($jns_byr == "DPS") {
                    $ket_tindakan = $this->db->query("SELECT 
                                                    array_to_string(array_agg(item_nm::text), ', '::text) AS ket
                                               FROM rs.trn_keu_dt
                                             WHERE trn_hd_id = {$dt_keu->id}")->row();
                    $datadeposit = array(
                        'peg_id' => $dt_keu->peg_id,
                        'tgl_trn' => $dt_keu->tgl_trn,
                        'ket' => $ket_tindakan->ket,
                        'sub_ttl' => $array['pmb'],
                        'kd' => $dt_keu->kd,
                    );
                    $this->submit_deposit_log($datadeposit);
                }
                // Update pembayaran via deposit end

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
                $this->db->trans_rollback();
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

    public function simpan_transaksi() {
        try {
            $array = $this->input->post();
//            $lks_id = '1';//$this->session->userdata('lks_id');
            if (!empty($array['id'])) {
                $this->db->trans_begin();

                // Update header transaction start
                if ($array['bank_id'] == "") {
                    $jns_byr = "TUN";
                } else if (intval($array['bank_id']) > 0) {
                    $jns_byr = "BNK";
                } else if (intval($array['bank_id']) == "DPS") {
                    $jns_byr = "DPS";
                }
                $dataheader = array(
                    "bank_id" => ($array['bank_id'] !== "" && intval($array['bank_id']) > 0) ? $array['bank_id'] : null,
                    "jns_byr" => $jns_byr,
                    "tgl_add" => date("Y-m-d H:i:s"),
                    "s_aktif" => '1',
                    "user_id" => $this->session->userdata('userid'),
                );
                $this->db->where('id', $array['id']);
                $this->db->update("rs.trn_keu_hd", $dataheader);
                // Update header transaction end
                // Update footer transaction start
                $this->db->where('trn_hd_id', $array['id']);
                $this->db->delete("rs.trn_keu_ft");

                $datafooter = array(
                    "trn_hd_id" => $array['id'],
                    "ttl_ktr" => $array['ttl_ktr'],
                    "disc_rp" => $array['t_disc_rp'],
                    "disc_ps" => $array['t_disc_ps'],
                    "ppn_ps" => $array['ppn_ps'],
                    "ttl" => $array['ttl'],
                    "pmb" => $array['pmb'],
                    "byr" => $array['byr'],
                    "kbl" => $array['kbl'],
                );
                $this->db->insert("rs.trn_keu_ft", $datafooter);
                // Update footer transaction end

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
                $this->db->trans_rollback();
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

    private function submit_deposit_log($array, $stat = null) {
        try {
            if ($stat === "delete") {
                $this->db->set("s_aktif", '-1');
                $this->db->where("ref_kd", $array['kd']);
                $resl = $this->db->update("sia.trn_deposit_log");
            } else {
                $this->db->order_by("tgl_trn", "desc");
                $this->db->limit(1);
                $last_saldo = $this->db->get_where("sia.trn_deposit_log"
                                , array(
                            "peg_id" => $array['peg_id'],
                            "s_aktif" => "1",
                                )
                        )->row();
                if ($last_saldo) {
                    // Jika saldo mahasiswa ini sudah ada maka tinggal ditambahkan dengansaldo terakhir
                    $log = $this->db->get_where("sia.trn_deposit_log"
                                    , array(
                                "ref_kd" => $array['kd'],
                                "s_aktif" => "1",)
                            )->row();
                    if ($log) {
                        $saldo_akhir = ((float) $log->saldo + (float) $log->debet);
                        $dt = array(
                            "peg_id" => $array['peg_id'],
                            "tgl_trn" => date('Y-m-d H:i:s'),
                            "tgl_ref" => $array['tgl_trn'],
                            "ket" => $array['ket'],
                            "debet" => 0,
                            "kredit" => $array['sub_ttl'],
                            "saldo" => ((float) $saldo_akhir - (float) $array['sub_ttl']),
                            "s_aktif" => '1',
                        );
                        $this->db->where("ref_kd", $array['kd']);
                        $resl = $this->db->update("sia.trn_deposit_log", $dt);
                    } else {
                        $dt = array(
                            "peg_id" => $array['peg_id'],
                            "tgl_trn" => date('Y-m-d H:i:s'),
                            "tgl_ref" => $array['tgl_trn'],
                            "ket" => $array['ket'],
                            "debet" => 0,
                            "kredit" => $array['sub_ttl'],
                            "saldo" => ((float) $last_saldo->saldo - (float) $array['sub_ttl']),
                            "ref_kd" => $array['kd'],
                            "s_aktif" => '1',
                        );
                        $resl = $this->db->insert("sia.trn_deposit_log", $dt);
                    }
                } else {
                    $is_saldo = $this->db->get_where("sia.trn_deposit", array("peg_id" => $array['peg_id']))->row();
                    if ($is_saldo) {
                        // Jika saldo mahasiswa ini belum ada maka tinggal tambah saldo baru
                        $dt = array(
                            "peg_id" => $array['peg_id'],
                            "tgl_trn" => date('Y-m-d H:i:s'),
                            "tgl_ref" => $array['tgl_trn'],
                            "ket" => $array['ket'],
                            "debet" => 0,
                            "kredit" => $array['sub_ttl'],
                            "saldo" => (-(float) $array['sub_ttl']),
                            "ref_kd" => $array['kd'],
                            "s_aktif" => '1',
                        );
                        $resl = $this->db->insert("sia.trn_deposit_log", $dt);
                    }
                }
            }
            if (!$resl) {
                $err = $this->db->error();
                throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
            }
        } catch (Exception $e) {
            $this->title = "Kesalahan";
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        return true;
    }

    private function select_data_luar($id, $kd) {
        $str = "select 
                        trn_rujukan.kd as kd_tran
                        , trn_rujukan.id
                        , m_psn_luar.kd as kd_psn
                        , m_psn_luar.nm as nm_psn
                        , 'Pasien Luar' as nm_poli
                        , '-' as nm_askes
                        , trn_rujukan.tgl_add as tgl_trn
                        , m_peg.nm as nm_peg
                        , CASE 
                            WHEN trn_rujukan.stat = '1' THEN 'Menunggu'
                            WHEN trn_rujukan.stat = '2' THEN 'Selesai'
                            ELSE 'Tidak Diketahui'
                            END AS ket_stat
                        , trn_rujukan.stat
                        , trn_rujukan.ket_batal
                        , trn_keu_hd.jns
                    from rs.trn_rujukan
                    join rs.m_psn_luar on trn_rujukan.psn_luar_id = m_psn_luar.id
                    join rs.m_peg on m_peg.id = trn_rujukan.peg_id
                    join rs.trn_keu_hd ON trn_rujukan.kd = trn_keu_hd.ref_kd
                    WHERE trn_rujukan.stat = '2'
                    AND trn_rujukan.id = '" . $id . "'
                    AND trn_rujukan.kd = '" . $kd . "'";

        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            $res = $query->row();
            return $res;
        } else {
            return false;
        }
    }

    private function cek_stat_spesialis($daftar_id, $psn_id, $trp_gigi_id = null) {
        // Begin Mengecek apakah dokter spesialis atau umum
        $poli_id = "";
        $this->db->select(" CASE WHEN lower(m_peg.nm) like '%sp.%' "
                . " THEN 'sp' "
                . " ELSE 'um' "
                . " END AS stat_m_peg"
                . " , m_peg.id AS peg_id"
                . " , m_trp_gigi.id AS trp_gigi_id");
        $this->db->join("rs.m_peg", "m_peg.id = trn_rm_psn.id_dpjp");
        $this->db->join("rs.trn_odon_tindak", "trn_odon_tindak.rm_psn_id = trn_rm_psn.id");
        $this->db->join("rs.m_trp_gigi", "m_trp_gigi.id = trn_odon_tindak.trp_gigi_id");
        $this->db->where("trn_rm_psn.daftar_id", intval($daftar_id));
        $this->db->where("trn_rm_psn.psn_id", intval($psn_id));
        if ($trp_gigi_id) {
            $this->db->where("trn_odon_tindak.trp_gigi_id", intval($trp_gigi_id));
        }
        $qry_peg = $this->db->get("rs.trn_rm_psn");
        $res_peg = $qry_peg->row();
        if ($res_peg) {
            if ($res_peg->stat_m_peg === "um") {
                // Jika yang menangani dokter umum
                $poli_id = 2;
            } elseif ($res_peg->stat_m_peg === "sp") {
                // Jika yang menangani dokter spesialis
                $qry_cek_trp = $this->db->get_where("rs.m_trp_gigi"
                        , array("id" => $res_peg->trp_gigi_id
                ));
                $row = $qry_cek_trp->row();
                if ($row->is_general == "f") {
                    $qry_dokter_trp = $this->db->get_where("rs.trn_peg_trp"
                            , array(
                        "peg_id" => $res_peg->peg_id
                        , "trp_gigi_id" => $res_peg->trp_gigi_id
                    ));
                    if ($qry_dokter_trp->num_rows() > 0) {
                        $poli_id = 3;
                    } else {
                        $poli_id = 2; //Scaling 2 Rahang
                    }
                }else{
                    $poli_id = 3;
                }
            }
            return $poli_id;
        } else {
            return false;
        }
        // End Mengecek apakah dokter spesialis atau umum
    }

}
