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
 * Description of Trn_trm_resep
 *
 * @author adi
 */
class Trn_trm_resep extends MY_Controller {

    protected $data = '';
    protected $val = '';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('trn_trm_resep/submit'),
            'form' => site_url('trn_trm_resep/form'),
            'reload' => site_url('trn_trm_resep'),
        );
        $this->load->model('trn_trm_resep_qry');
    }

    public function index() {
        $this->data['input'] = array(
            'tgl_trn_awal' => array(
                'placeholder' => 'Tanggal Awal',
                'id' => 'tgl_trn_awal',
                'name' => 'tgl_trn_awal',
                'value' => date('d-m-Y'),
                'class' => 'form-control form-control-sm calendar',
            ),
            'tgl_trn_akhir' => array(
                'placeholder' => 'Tanggal Akhir',
                'id' => 'tgl_trn_akhir',
                'name' => 'tgl_trn_akhir',
                'value' => date('d-m-Y'),
                'class' => 'form-control form-control-sm calendar',
            ),
        );
        $this->load->view('index', $this->data, false);
    }

    public function form() {
        $id = $this->input->get('id');
        $this->data['rsp'] = $this->trn_trm_resep_qry->select_data($id);
        $detail = $this->trn_trm_resep_qry->get_detail_resep($id);
        $this->data['detail'] = $detail;
        $this->_init_add($detail);
        echo $this->load->view('form', $this->data, false);
    }

    public function json_dgview() {
        $tgl_trn_awal = $this->input->post('tgl_trn_awal');
        $tgl_trn_akhir = $this->input->post('tgl_trn_akhir');
        $columns = array('id', 'ref_kd', 'tgl_trn', 'nm_psn', 'nm_dokter', 'ket', 'ket_aktif', 's_aktif');
        $table = " (SELECT trn_rsp_hd.id
                            , trn_rsp_hd.ref_kd 
                            , trn_rsp_hd.tgl_trn
                            , m_psn.nm AS nm_psn
                            , m_peg.nm AS nm_dokter
                            , trn_rsp_hd.ket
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
                    WHERE trn_rsp_hd.s_aktif IS NOT NULL
                    AND (to_char(trn_rsp_hd.tgl_trn, 'YYYY-MM-DD') BETWEEN '".$this->apps->dateconvert($tgl_trn_awal)."'
                            AND '".$this->apps->dateconvert($tgl_trn_akhir)."')
                    ) AS a ";
        $index = "id";
        //Jika ingin membuat sub table tambahkan 2 parameter 
        // subtable dan key
        $subtable = "SELECT m_brg.nm AS nm_brg
                            , trn_rsp_dt.qty
                            , m_sat.kd AS sat_kd
                            , trn_rsp_dt.aturan
                            , trn_rsp_dt.dosis
                            , CASE WHEN trn_rsp_dt.is_racikan = TRUE THEN 'Racikan' ELSE '' END AS is_racikan
                            , trn_rsp_hd.id
                      FROM farma.trn_rsp_dt
                    JOIN farma.trn_rsp_hd ON trn_rsp_hd.id = trn_rsp_dt.trn_rsp_hd_id
                    JOIN farma.m_brg ON m_brg.id = trn_rsp_dt.brg_id
                    JOIN farma.m_sat ON m_sat.id = trn_rsp_dt.sat_id
                    WHERE (to_char(trn_rsp_hd.tgl_trn, 'YYYY-MM-DD') BETWEEN '".$this->apps->dateconvert($tgl_trn_awal)."'
                            AND '".$this->apps->dateconvert($tgl_trn_akhir)."')";
        $output = $this->paw_table->output($columns, $table, $index, $subtable, "id");
        echo $output;
    }
    
    public function json_dgview_resep() {
        $trn_hd_id = $this->input->post('trn_hd_id');
        $columns = array( 'no', 'uq_kd', 'nm', 'tgl_exp', 'qty', 'sat_kd', 'id', 'brg_id' );
        $table = " (SELECT trn_dt.id, trn_dt.uq_kd, m_brg.nm
                    , to_char(trn_dt.tgl_exp,'DD-MM-YYYY') AS tgl_exp
                    , trn_dt.brg_id, trn_dt.qty, m_sat.kd AS sat_kd
                    , ROW_NUMBER () OVER (ORDER BY trn_dt.id) AS no
                        FROM farma.trn_dt
                      JOIN farma.m_brg ON m_brg.id = trn_dt.brg_id
                      JOIN farma.m_sat ON m_sat.id = trn_dt.sat_id
                      WHERE trn_dt.trn_hd_id = '". intval($trn_hd_id)."') AS trn_dt";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function update_list() {
        echo $this->trn_trm_resep_qry->update_list();
    }
    
    public function batal_resep() {
        echo $this->trn_trm_resep_qry->batal_resep();
    }
    
    public function hapus_list() {
        echo $this->trn_trm_resep_qry->hapus_list();
    }
    
    public function simpan_transaksi() {
        echo $this->trn_trm_resep_qry->simpan_transaksi();
    }

    public function rpt_label() {
        $id = $this->input->get('id');
        $this->data['header'] = $this->trn_trm_resep_qry->select_data($id);
        $this->data['detail'] = $this->trn_trm_resep_qry->select_detail($id);
        $this->load->view('rpt_lbl_resep_pdf', $this->data);
    }    
    
    private function _init_add($detail) {
        $data = json_decode($detail);
//        var_dump($data->header);
        $this->data['form'] = array(
            'trn_hd_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'trn_hd_id',
                'name' => 'trn_hd_id',
                'value' => $data->trn_hd_id,
                'class' => 'form-control form-control-sm ',
            ),
            'resep_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID Detail',
                'id' => 'resep_id',
                'name' => 'resep_id',
                'value' => $data->header->id,
                'class' => 'form-control form-control-sm ',
            ),
            'brg_id' => array(
                'attr' => array(
                    'id' => 'brg_id',
                    'class' => 'form-control form-control-sm ',
                    'required' => '',
                ),
                'data' => array(),
                'value' => set_value('brg_id'),
                'name' => 'brg_id',
                'placeholder' => 'Pilih Barang',
            ),
            'qty' => array(
                'placeholder' => 'Qty',
                'id' => 'qty',
                'name' => 'qty',
                'value' => set_value('qty'),
                'class' => 'form-control form-control-sm money',
            ),
        );
    }
}
