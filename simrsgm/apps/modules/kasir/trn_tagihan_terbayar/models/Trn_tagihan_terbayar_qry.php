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
 * Description of Trn_tagihan_terbayar_qry
 *
 * @author adi
 */
class Trn_tagihan_terbayar_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
    }

    public function select_data($id, $jns) {
        if ($jns === "200") {
            // Jika jenis transaksi dari Penjualan Farmasi
            $str = "SELECT trn_keu_hd.ref_kd as kd_tran
                    , trn_keu_hd.id
                    , m_psn.kd as kd_psn
                    , m_psn.nm as nm_psn
                    , m_lks.nm as nm_poli
                    , '' as nm_askes
                    , to_char(trn_keu_hd.tgl_trn, 'DD FMMon YYYY, HH:mm:ss') AS tgl_trn
                    , '' as nm_peg
                    , kasir.nm as nm_kasir
                    , CASE 
                        WHEN trn_keu_hd.s_aktif is null then 'Tertagih'
                        WHEN trn_keu_hd.s_aktif = '1' THEN 'Lunas'
                        WHEN trn_keu_hd.s_aktif = '-1' THEN 'Dihapus'
                    END AS ket_stat
                    , trn_keu_hd.s_aktif as stat
                    , trn_keu_hd.ket as ket_batal
                    , trn_keu_hd.jns
                    , CASE 
                        WHEN m_bank.nm IS NULL THEN 'Pembayaran Tunai' 
                        ELSE m_bank.nm
                      END AS nm_bank
                    FROM rs.trn_keu_hd
                    LEFT JOIN rs.m_bank ON m_bank.id = trn_keu_hd.bank_id
                    JOIN rs.m_psn on m_psn.id = trn_keu_hd.psn_id
                    join farma.m_lks on m_lks.id = trn_keu_hd.peg_id
                    join rs.m_peg as kasir on kasir.id = trn_keu_hd.user_id
                    where trn_keu_hd.jns = '200'
                    AND trn_keu_hd.id = '" . $id . "'";
        } 
        else if ($jns === "300") {
            // Jika jenis transaksi dari pendaftaran pasien 
            $str = "select 
                        trn_daftar.kd as kd_tran
                        , trn_keu_hd.id
                        , m_psn.kd as kd_psn
                        , m_psn.nm as nm_psn
                        , m_poli.nm as nm_poli
                        , ref_askes.nm as nm_askes
                        , to_char(trn_keu_hd.tgl_trn, 'DD FMMon YYYY, HH:mm:ss') AS tgl_trn
                        , m_peg.nm as nm_peg
                        , kasir.nm as nm_kasir
                        , CASE 
                            WHEN trn_daftar.stat = '1' THEN 'Menunggu'
                            WHEN trn_daftar.stat = '2' THEN 'Sedang Ditangani'
                            WHEN trn_daftar.stat = '3' THEN 'Selesai'
                            WHEN trn_daftar.stat = '99' THEN 'Dibatalkan'
                            END AS ket_stat
                        , trn_daftar.stat
                        , trn_daftar.ket_batal
                        , CASE 
                            WHEN m_bank.nm IS NULL THEN 'Pembayaran Tunai' 
                            ELSE m_bank.nm
                          END AS nm_bank
                    from rs.trn_daftar
                    join rs.m_poli on m_poli.id = trn_daftar.poli_id
                    join rs.m_psn on trn_daftar.psn_id = m_psn.id
                    join rs.ref_askes on trn_daftar.askes_id = ref_askes.id
                    join rs.m_peg on m_peg.id = trn_daftar.peg_id
                    join rs.trn_keu_hd ON trn_daftar.kd = trn_keu_hd.ref_kd
                    join rs.m_peg as kasir on kasir.id = trn_keu_hd.user_id
                    LEFT JOIN rs.m_bank ON m_bank.id = trn_keu_hd.bank_id
                    WHERE trn_daftar.stat = '3'
                    AND trn_keu_hd.id = '" . $id . "'";
        }

        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            $res = $query->row();
            return $res;
        } else {
            return $this->select_data_luar($id);
        }
    }

    public function detail_data($id, $jns) {
        $str = "select 
                        ROW_NUMBER () OVER (ORDER BY trn_keu_dt.id ASC) AS no
                        , trn_keu_hd.id
                        , trn_keu_dt.item_jns
                        , trn_keu_dt.item_nm
                        , trn_keu_dt.qty
                        , CASE WHEN m_sat.kd IS NULL THEN '' ELSE m_sat.kd END AS kd_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ' 
                            OR trn_keu_dt.item_jns = 'ASJ'  
                            OR trn_keu_dt.item_jns = 'DSP'  
                            THEN (-trn_keu_dt.sub_ttl / trn_keu_dt.qty)
                          ELSE (trn_keu_dt.sub_ttl / trn_keu_dt.qty) END AS hrg_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ'  
                            OR trn_keu_dt.item_jns = 'ASJ'  
                            OR trn_keu_dt.item_jns = 'DSP'  
                            THEN (-trn_keu_dt.sub_ttl)
                          ELSE (trn_keu_dt.sub_ttl) END AS sub_ttl
                    from rs.trn_daftar
                    JOIN rs.trn_keu_hd ON trn_daftar.kd = trn_keu_hd.ref_kd
                    JOIN rs.trn_keu_dt ON trn_keu_dt.trn_hd_id = trn_keu_hd.id
                    LEFT JOIN farma.m_brg ON 
                        CASE WHEN trn_keu_dt.item_jns = 'OBT' 
                            THEN trn_keu_dt.item_id 
                        ELSE 0 END = m_brg.id
                    LEFT JOIN farma.m_sat ON m_brg.sat_id = m_sat.id
                    WHERE trn_daftar.stat = '3'
                    AND trn_keu_hd.jns = '" . intval($jns) . "'
                    AND (trn_keu_hd.id = '" . intval($id) . "')
                    UNION ALL
                    select 
                        ROW_NUMBER () OVER (ORDER BY trn_keu_dt.id ASC) AS no
                        , trn_keu_hd.id
                        , trn_keu_dt.item_jns
                        , trn_keu_dt.item_nm
                        , trn_keu_dt.qty
                        , CASE WHEN m_sat.kd IS NULL THEN '' ELSE m_sat.kd END AS kd_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ'  
                            OR trn_keu_dt.item_jns = 'ASJ'  
                            OR trn_keu_dt.item_jns = 'DSP'  
                            THEN (-trn_keu_dt.sub_ttl / trn_keu_dt.qty)
                          ELSE (trn_keu_dt.sub_ttl / trn_keu_dt.qty) END AS hrg_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ'  
                            OR trn_keu_dt.item_jns = 'ASJ'  
                            OR trn_keu_dt.item_jns = 'DSP'  
                            THEN (-trn_keu_dt.sub_ttl)
                          ELSE (trn_keu_dt.sub_ttl) END AS sub_ttl
                    from rs.trn_keu_hd 
                    JOIN rs.trn_rujukan ON trn_keu_hd.ref_kd = trn_rujukan.kd
                    JOIN rs.trn_keu_dt ON trn_keu_dt.trn_hd_id = trn_keu_hd.id
                    LEFT JOIN farma.m_brg ON 
                        CASE WHEN trn_keu_dt.item_jns = 'OBT' 
                            THEN trn_keu_dt.item_id 
                        ELSE 0 END = m_brg.id
                    LEFT JOIN farma.m_sat ON m_brg.sat_id = m_sat.id
                    WHERE (trn_keu_hd.id = '" . intval($id) . "')
                    AND trn_keu_hd.jns = '" . intval($jns) . "'
                    AND trn_rujukan.stat = '2'
                    UNION ALL
                    select 
                        ROW_NUMBER () OVER (ORDER BY trn_keu_dt.id ASC) AS no
                        , trn_keu_hd.id
                        , trn_keu_dt.item_jns
                        , trn_keu_dt.item_nm
                        , trn_keu_dt.qty
                        , CASE WHEN m_sat.kd IS NULL THEN '' ELSE m_sat.kd END AS kd_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ'  
                            OR trn_keu_dt.item_jns = 'ASJ'  
                            OR trn_keu_dt.item_jns = 'DSP'  
                            THEN (-trn_keu_dt.sub_ttl / trn_keu_dt.qty)
                          ELSE (trn_keu_dt.sub_ttl / trn_keu_dt.qty) END AS hrg_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ'  
                            OR trn_keu_dt.item_jns = 'ASJ'  
                            OR trn_keu_dt.item_jns = 'DSP'  
                            THEN (-trn_keu_dt.sub_ttl)
                          ELSE (trn_keu_dt.sub_ttl) END AS sub_ttl
                    from rs.trn_keu_hd 
                    JOIN rs.trn_keu_dt ON trn_keu_dt.trn_hd_id = trn_keu_hd.id
                    LEFT JOIN farma.m_brg ON 
                        CASE WHEN trn_keu_dt.item_jns = 'OBT' 
                            THEN trn_keu_dt.item_id 
                        ELSE 0 END = m_brg.id
                    LEFT JOIN farma.m_sat ON m_brg.sat_id = m_sat.id
                    WHERE (trn_keu_hd.id = '" . intval($id) . "')
                    AND trn_keu_hd.jns = '200'";
//        echo $str;
        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            $res = $query->result_array();
            return $res;
        } else {
            return false;
        }
    }

    public function footer_data($id) {
        $str = "SELECT trn_hd_id, ttl_ktr, disc_rp, disc_ps, ppn_rp, ppn_ps, ttl, pmb, 
                        byr, kbl
                   FROM rs.trn_keu_ft
                WHERE trn_hd_id = '" . $id . "'";
        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            $res = $query->row();
            return $res;
        } else {
            return false;
        }
    }
    
    private function select_data_luar($id) {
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
                        , CASE 
                            WHEN m_bank.nm IS NULL THEN 'Pembayaran Tunai' 
                            ELSE m_bank.nm
                          END AS nm_bank
                    from rs.trn_rujukan
                    join rs.m_psn_luar on trn_rujukan.psn_luar_id = m_psn_luar.id
                    join rs.m_peg on m_peg.id = trn_rujukan.peg_id
                    join rs.trn_keu_hd ON trn_rujukan.kd = trn_keu_hd.ref_kd
                    LEFT JOIN rs.m_bank ON m_bank.id = trn_keu_hd.bank_id
                    WHERE trn_rujukan.stat = '2'
                    AND trn_keu_hd.id = '" . $id . "'";

        $query = $this->db->query($str);
        if ($query->num_rows() > 0) {
            $res = $query->row();
            return $res;
        } else {
            return false;
        }
    }

}
