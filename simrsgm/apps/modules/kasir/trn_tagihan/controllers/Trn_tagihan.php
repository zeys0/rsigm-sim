<?php

defined('BASEPATH') OR exit('No direct script access allowed');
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
 * Description of Trn_tagihan
 *
 * @author adi
 */
class Trn_tagihan extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';
    
    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('trn_tagihan/submit'),
            'add' => site_url('trn_tagihan/add'),
            'add_manual' => site_url('trn_tagihan/add_manual'),
            'edit' => site_url('trn_tagihan/edit'),
            'reload' => site_url('trn_tagihan'),
        );
        $this->load->model('trn_tagihan_qry');
        
        $bank_id = $this->trn_tagihan_qry->get_bank();
        $this->data['bank_id'][""] = "Pembayaran Tunai";
        foreach ($bank_id as $value) {
            $this->data['bank_id'][$value['id']] = $value['nm'] . (($value['norek']!==null && $value['norek']!=="") ? (" - " . $value['norek']) : '');
        }
        $this->data['bank_id']["DPS"] = "Mengurangi Deposit (Khusus DGM)";
    }

    public function index() {
        $this->data['form'] = array(
            'tgl_trn_awal' => array(
                'placeholder' => 'Tanggal Pendaftaran Awal',
                'id' => 'tgl_trn_awal',
                'name' => 'tgl_trn_awal',
                'value' => date('01-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'autocomplete' => 'off',
            ),
            'tgl_trn_akhir' => array(
                'placeholder' => 'Tanggal Pendaftaran Akhir',
                'id' => 'tgl_trn_akhir',
                'name' => 'tgl_trn_akhir',
                'value' => date('d-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'autocomplete' => 'off',
            ),
        );
        $this->load->view('index', $this->data, false);
    }

    public function add() {
        $id = $this->input->get('id');
        $jns = $this->input->get('jns');
        $kd = $this->input->get('kd');
        $this->_init_add($id, $jns, $kd);
        $this->data['kasir'] = $this->trn_tagihan_qry->select_data($id, $jns, $kd);
        $this->load->view('form', $this->data, false);
    }
    
    public function add_manual() {
        $this->_init_add_manual();
        $this->load->view('form_manual', $this->data, false);
    }
    
    public function get_daftar_pasien_dgm() {
        $res = $this->trn_tagihan_qry->get_daftar_pasien_dgm();
        echo $res;
    }
    
    public function get_item() {
        $res = $this->trn_tagihan_qry->get_item();
        echo $res;
    }
    
    public function get_total_diskon_rp() {
        $res = $this->trn_tagihan_qry->get_total_diskon_rp();
        echo $res;
    }
    
    public function generate_tagihan_kasir() {
        // Hati hati dalam penggunaan fungsi ini
        // Karena dapat menghapus detail transaksi keuangan
        // dan menghapus diskon yang sudah di input secara manual
        // script sementara akan di disable
        
//        $this->trn_tagihan_qry->generate_tagihan_kasir();
    }
    
    public function json_dgview() {
        $tgl_trn_awal = $this->input->post('tgl_trn_awal');
        $tgl_trn_akhir = $this->input->post('tgl_trn_akhir');
        if(!$tgl_trn_awal && !$tgl_trn_akhir){
            $tgl_trn_awal = date('Y-m-d');
            $tgl_trn_akhir = date('Y-m-d');
        }
        
        $detail_daftar = " AND (to_char(trn_daftar.tgl_trn,'YYYY-MM-DD') BETWEEN '" 
                    . $this->apps->dateconvert($tgl_trn_awal) 
                    . "' AND '" 
                    . $this->apps->dateconvert($tgl_trn_akhir) 
                    . "') ";
        
        $detail_rujukan = " AND (to_char(trn_rujukan.tgl_add,'YYYY-MM-DD') BETWEEN '" 
                    . $this->apps->dateconvert($tgl_trn_awal) 
                    . "' AND '" 
                    . $this->apps->dateconvert($tgl_trn_akhir) 
                    . "') ";
        
        $detail_tagihan = " AND (to_char(trn_keu_hd.tgl_trn,'YYYY-MM-DD') BETWEEN '" 
                    . $this->apps->dateconvert($tgl_trn_awal) 
                    . "' AND '" 
                    . $this->apps->dateconvert($tgl_trn_akhir) 
                    . "') ";
        
        $columns = array('id', 'kd_tran', 'kd_psn', 'nm_psn', 'tgl_trn', 'nm_poli', 'nm_peg', 'ket_stat','ket_batal','stat','jns');
        $table = "(select 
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
                    left join rs.trn_keu_hd on trn_keu_hd.ref_kd = trn_daftar.kd
                    WHERE trn_daftar.stat = '3'
                    AND trn_keu_hd.s_aktif IS NULL
                    {$detail_daftar}
                    UNION ALL
                    select 
                        trn_rujukan.kd as kd_tran
                        , trn_rujukan.id
                        , m_psn_luar.kd as kd_psn
                        , m_psn_luar.nm as nm_psn
                        , 'Rujukan Luar' as nm_poli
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
                    left join rs.trn_keu_hd on trn_keu_hd.ref_kd = trn_rujukan.kd
                    WHERE trn_rujukan.stat = '2'
                    AND trn_keu_hd.s_aktif IS NULL
                    {$detail_rujukan}
                    UNION ALL
                    SELECT trn_keu_hd.ref_kd as kd_tran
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
                    where jns = '200'
                    and trn_keu_hd.s_aktif IS NULL
                    {$detail_tagihan}
                    UNION ALL
                    SELECT trn_keu_hd.ref_kd as kd_tran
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
                    where jns = '200'
                    and trn_keu_hd.s_aktif IS NULL
                    {$detail_tagihan}
                    ) AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function json_dgview_tagihan_manual() {
        $id = $this->input->post('id');
        
        $columns = array('no', 'item_jns', 'item_nm', 'qty', 'kd_sat','hrg_sat' , 'sub_ttl', 'id', 'trn_dt_id');
        $table = "(select 
                        ROW_NUMBER () OVER (ORDER BY trn_keu_dt.id ASC) AS no
                        , trn_keu_hd.id
                        , trn_keu_dt.id AS trn_dt_id
                        , trn_keu_dt.item_jns
                        , trn_keu_dt.item_nm
                        , trn_keu_dt.qty
                        , CASE WHEN m_sat.kd IS NULL THEN '' ELSE m_sat.kd END AS kd_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ' OR trn_keu_dt.item_jns = 'ASJ' 
                            OR trn_keu_dt.item_jns = 'DSP'  
                            THEN (-trn_keu_dt.sub_ttl / trn_keu_dt.qty)
                          ELSE (trn_keu_dt.sub_ttl / trn_keu_dt.qty) END AS hrg_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ' OR trn_keu_dt.item_jns = 'ASJ'  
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
                    WHERE trn_daftar.stat = '1'
                    AND trn_keu_hd.jns = '".$this->jns."'
                    AND (trn_keu_hd.id = '". intval($id)."')
                    ) AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function json_dgview_tagihan() {
        $id = $this->input->post('id');
        
        $columns = array('no', 'item_jns', 'item_nm', 'qty', 'kd_sat','hrg_sat' , 'sub_ttl', 'id', 'trn_dt_id');
        $table = "(select 
                        ROW_NUMBER () OVER (ORDER BY trn_keu_dt.id ASC) AS no
                        , trn_keu_hd.id
                        , trn_keu_dt.id AS trn_dt_id
                        , trn_keu_dt.item_jns
                        , trn_keu_dt.item_nm
                        , trn_keu_dt.qty
                        , CASE WHEN m_sat.kd IS NULL THEN '' ELSE m_sat.kd END AS kd_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ' OR trn_keu_dt.item_jns = 'ASJ' 
                            OR trn_keu_dt.item_jns = 'DSP'  
                            THEN (-trn_keu_dt.sub_ttl / trn_keu_dt.qty)
                          ELSE (trn_keu_dt.sub_ttl / trn_keu_dt.qty) END AS hrg_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ' OR trn_keu_dt.item_jns = 'ASJ'  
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
                    -- AND trn_keu_dt.item_jns NOT IN ('DSJ','ASJ','DSP')
                    AND trn_keu_hd.jns = '".$this->jns."'
                    AND (trn_keu_hd.id = '". intval($id)."')
                    UNION ALL
                    select 
                        ROW_NUMBER () OVER (ORDER BY trn_keu_dt.id ASC) AS no
                        , trn_keu_hd.id
                        , trn_keu_dt.id AS trn_dt_id
                        , trn_keu_dt.item_jns
                        , trn_keu_dt.item_nm
                        , trn_keu_dt.qty
                        , CASE WHEN m_sat.kd IS NULL THEN '' ELSE m_sat.kd END AS kd_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ' OR trn_keu_dt.item_jns = 'ASJ' 
                            OR trn_keu_dt.item_jns = 'DSP'  
                            THEN (-trn_keu_dt.sub_ttl / trn_keu_dt.qty)
                          ELSE (trn_keu_dt.sub_ttl / trn_keu_dt.qty) END AS hrg_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ' OR trn_keu_dt.item_jns = 'ASJ' 
                            OR trn_keu_dt.item_jns = 'DSP'   
                            THEN (-trn_keu_dt.sub_ttl)
                          ELSE (trn_keu_dt.sub_ttl) END AS sub_ttl
                    from rs.trn_rujukan
                    JOIN rs.trn_keu_hd ON trn_rujukan.kd = trn_keu_hd.ref_kd
                    JOIN rs.trn_keu_dt ON trn_keu_dt.trn_hd_id = trn_keu_hd.id
                    LEFT JOIN farma.m_brg ON 
                        CASE WHEN trn_keu_dt.item_jns = 'OBT' 
                            THEN trn_keu_dt.item_id 
                        ELSE 0 END = m_brg.id
                    LEFT JOIN farma.m_sat ON m_brg.sat_id = m_sat.id
                    WHERE trn_rujukan.stat = '2'
                    -- AND trn_keu_dt.item_jns NOT IN ('DSJ','ASJ','DSP')
                    AND trn_keu_hd.jns = '".$this->jns."'
                    AND (trn_keu_hd.id = '". intval($id)."')
                    UNION ALL
                    select 
                        ROW_NUMBER () OVER (ORDER BY trn_keu_dt.id ASC) AS no
                        , trn_keu_hd.id
                        , trn_keu_dt.id AS trn_dt_id
                        , trn_keu_dt.item_jns
                        , trn_keu_dt.item_nm
                        , trn_keu_dt.qty
                        , CASE WHEN m_sat.kd IS NULL THEN '' ELSE m_sat.kd END AS kd_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ' OR trn_keu_dt.item_jns = 'ASJ' 
                            OR trn_keu_dt.item_jns = 'DSP'  
                            THEN (-trn_keu_dt.sub_ttl / trn_keu_dt.qty)
                          ELSE (trn_keu_dt.sub_ttl / trn_keu_dt.qty) END AS hrg_sat
                        , CASE WHEN trn_keu_dt.item_jns = 'DSJ' OR trn_keu_dt.item_jns = 'ASJ' 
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
                    WHERE (trn_keu_hd.id = '". intval($id)."')
                    -- AND trn_keu_dt.item_jns NOT IN ('DSJ','ASJ','DSP')
                    AND trn_keu_hd.jns = '200'
                    ) AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function hapus_list() {
        $res = $this->trn_tagihan_qry->hapus_list();
        echo $res;
    }
    
    public function update_list() {
        $res = $this->trn_tagihan_qry->update_list();
        echo $res;
    }
    
    public function update_list_manual() {
        $res = $this->trn_tagihan_qry->update_list_manual();
        echo $res;
    }
    
    public function update_subtotal() {
        $res = $this->trn_tagihan_qry->update_subtotal();
        echo $res;
    }
    
    public function simpan_transaksi() {
        $res = $this->trn_tagihan_qry->simpan_transaksi();
        echo $res;
    }
    
    public function simpan_transaksi_manual() {
        $res = $this->trn_tagihan_qry->simpan_transaksi_manual();
        echo $res;
    }
    
    private function _init_add($id, $jns, $kd) {
        $data = $this->trn_tagihan_qry->generate_tagihan($id, $jns, $kd);
        $this->data['form'] = array(
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => $data['trn_keu_hd_id'],
                'class' => 'form-control form-control-sm ',
            ),
            'bank_id' => array(
                'attr' => array(
                    'id' => 'bank_id',
                    'class' => 'form-control form-control-sm ',
                    'required' => '',
                ),
                'data' => $this->data['bank_id'],
                'value' => set_value('bank_id'),
                'name' => 'bank_id',
                'placeholder' => 'Jenis Pembayaran',
            ),
            'item_id' => array(
                'attr' => array(
                    'id' => 'item_id',
                    'class' => 'form-control form-control-sm ',
                    'required' => '',
                ),
                'data' => array(
                    '' => '-- Pilih Tambahan Item --',
                    '1' => 'DSJ - Diskon Jasa Medis'
                ),
                'value' => set_value('item_id'),
                'name' => 'item_id',
                'placeholder' => 'Tambahan Item',
            ),
            'ket_item' => array(
                'placeholder' => 'Keterangan Item',
                'id' => 'ket_item',
                'name' => 'ket_item',
                'value' => set_value('ket_item'),
                'class' => 'form-control form-control-sm ',
            ),
            'hrg_sat' => array(
                'placeholder' => 'Persentase Diskon',
                'id' => 'hrg_sat',
                'name' => 'hrg_sat',
                'value' => set_value('hrg_sat'),
                'maxlength' => '3',
                'class' => 'form-control form-control-sm ',
            ),
            'ket' => array(
                'placeholder' => 'Keterangan',
                'id' => 'ket',
                'name' => 'ket',
                'value' => set_value('ket'),
                'class' => 'form-control form-control-sm ',
                'style' => 'resize: vertical;min-height: 100px;height: 121px;'
            ),
            'ttl_ktr' => array(
                'placeholder' => 'Total Kotor',
                'id' => 'ttl_ktr',
                'name' => 'ttl_ktr',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
            't_disc_rp' => array(
                'placeholder' => 'Disc (Rp.)',
                'id' => 't_disc_rp',
                'name' => 't_disc_rp',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
            't_disc_ps' => array(
                'placeholder' => 'Disc (%)',
                'id' => 't_disc_ps',
                'name' => 't_disc_ps',
                'value' => 0,
                'class' => 'form-control',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
            't_ppn_ps' => array(
                'placeholder' => 'PPn (10%)',
                'id' => 'ppn_ps',
                'name' => 'ppn_ps',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
            'ttl' => array(
                'placeholder' => 'Total Bersih',
                'id' => 'ttl',
                'name' => 'ttl',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
            'pmb' => array(
                'placeholder' => 'Pembulatan',
                'id' => 'pmb',
                'name' => 'pmb',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
            ),
            'byr' => array(
                'placeholder' => 'Jumlah Bayar',
                'id' => 'byr',
                'name' => 'byr',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
            ),
            'kbl' => array(
                'placeholder' => 'Jumlah Kembali',
                'id' => 'kbl',
                'name' => 'kbl',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
        );
    }
    
    private function _init_add_manual() {
        $this->data['form'] = array(
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => '',
                'class' => 'form-control form-control-sm ',
            ),
            'trn_hd_id' => array(
                'attr' => array(
                    'id' => 'trn_hd_id',
                    'class' => 'form-control form-control-sm ',
                    'required' => '',
                ),
                'data' => array(),
                'value' => set_value('trn_hd_id'),
                'name' => 'trn_hd_id',
                'placeholder' => 'Nomor RM',
            ),
            'bank_id' => array(
                'attr' => array(
                    'id' => 'bank_id',
                    'class' => 'form-control form-control-sm ',
                    'required' => '',
                ),
                'data' => $this->data['bank_id'],
                'value' => set_value('bank_id'),
                'name' => 'bank_id',
                'placeholder' => 'Jenis Pembayaran',
            ),
            'item_id' => array(
                'attr' => array(
                    'id' => 'item_id',
                    'class' => 'form-control form-control-sm ',
                    'required' => '',
                ),
                'data' => array(
                    '' => '-- Pilih Tambahan Item --',
                ),
                'value' => set_value('item_id'),
                'name' => 'item_id',
                'placeholder' => 'Tambahan Item',
            ),
            'item_nm' => array(
                'placeholder' => 'Nama Item Pembayaran',
                'id' => 'item_nm',
                'name' => 'item_nm',
                'value' => '',
                'class' => 'form-control form-control-sm ',
                'style' => 'margin-top: 5px;display: none;',
            ),
            'qty' => array(
                'placeholder' => 'Jumlah',
                'id' => 'qty',
                'name' => 'qty',
                'value' => '1',
                'class' => 'form-control form-control-sm ',
            ),
            'hrg_sat' => array(
                'placeholder' => 'Harga Satuan',
                'id' => 'hrg_sat',
                'name' => 'hrg_sat',
                'value' => set_value('hrg_sat'),
                'class' => 'form-control form-control-sm money',
            ),
            'ket' => array(
                'placeholder' => 'Keterangan',
                'id' => 'ket',
                'name' => 'ket',
                'value' => set_value('ket'),
                'class' => 'form-control form-control-sm ',
                'style' => 'resize: vertical;min-height: 100px;height: 121px;'
            ),
            'ttl_ktr' => array(
                'placeholder' => 'Total Kotor',
                'id' => 'ttl_ktr',
                'name' => 'ttl_ktr',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
            't_disc_rp' => array(
                'placeholder' => 'Disc (Rp.)',
                'id' => 't_disc_rp',
                'name' => 't_disc_rp',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
            't_disc_ps' => array(
                'placeholder' => 'Disc (%)',
                'id' => 't_disc_ps',
                'name' => 't_disc_ps',
                'value' => 0,
                'class' => 'form-control',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
            't_ppn_ps' => array(
                'placeholder' => 'PPn (10%)',
                'id' => 'ppn_ps',
                'name' => 'ppn_ps',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
            'ttl' => array(
                'placeholder' => 'Total Bersih',
                'id' => 'ttl',
                'name' => 'ttl',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
            'pmb' => array(
                'placeholder' => 'Pembulatan',
                'id' => 'pmb',
                'name' => 'pmb',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
            ),
            'byr' => array(
                'placeholder' => 'Jumlah Bayar',
                'id' => 'byr',
                'name' => 'byr',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
            ),
            'kbl' => array(
                'placeholder' => 'Jumlah Kembali',
                'id' => 'kbl',
                'name' => 'kbl',
                'value' => 0,
                'class' => 'form-control money',
                'style' => 'font-size: 24px;',
                'readonly' => ''
            ),
        );
    }
}
