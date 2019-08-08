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
 * Description of Rpt_psn_kunjungan
 *
 * @author adi
 */
class Rpt_psn_kunjungan extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $jns = '300';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_psn_kunjungan/submit'),
            'detail_tagihan' => site_url('rpt_psn_kunjungan/detail_tagihan'),
            'edit' => site_url('rpt_psn_kunjungan/edit'),
            'reload' => site_url('rpt_psn_kunjungan'),
        );
        $this->load->model('rpt_psn_kunjungan_qry');
    }

    public function index() {
        $this->data['form'] = array(
            'periode_awal' => array(
                'placeholder' => 'Periode Awal',
                'id' => 'periode_awal',
                'name' => 'periode_awal',
                'value' => date('01-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'autocomplete' => 'off',
            ),
            'periode_akhir' => array(
                'placeholder' => 'Periode Akhir',
                'id' => 'periode_akhir',
                'name' => 'periode_akhir',
                'value' => date('d-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'autocomplete' => 'off',
            ),
        );
        $this->load->view('index', $this->data, false);
    }
    
    public function json_dgview() {
        
        // Khusus Acara BKGN
        $periode_awal = $this->input->post('periode_awal');
        $periode_akhir = $this->input->post('periode_akhir');
        if (!$periode_awal && !$periode_akhir) {
            $periode_awal = date('01-m-Y');
            $periode_akhir = date('d-m-Y');
        }

        $columns = array('tgl_trn', 'kd_psn', 'nm_psn', 'tgl_lhr_psn', 'klmn_psn'
                , 'bl', 'almt_psn','code_icd', 'nm_diag', 'nm_trp', 'nm_poli', 'nm_peg'
                , 'nm_poli_center', 'nm_poli_dept');
        $table = "(SELECT tgl_trn, kd_psn, nm_psn, tgl_lhr_psn, klmn_psn, bl, almt_psn, code_icd, nm_diag, nm_trp ,nm_poli,nm_poli_center,nm_poli_dept ,nm_peg
                    FROM rs.vw_reg_psn
                    WHERE to_char(vw_reg_psn.tgl_trn, 'YYYY-MM-DD') 
                        BETWEEN '".$this->apps->dateconvert($periode_awal)."'
                        AND '".$this->apps->dateconvert($periode_akhir)."') AS a ";
//        echo $table;
        $index = "kd_psn";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function json_dgview_bkgn() {
        
        // Khusus Acara BKGN
        $periode_awal = $this->input->post('periode_awal');
        $periode_akhir = $this->input->post('periode_akhir');
        if (!$periode_awal && !$periode_akhir) {
            $periode_awal = date('Y-m-d');
            $periode_akhir = date('Y-m-d');
        }

        $columns = array('tanggal_daftar', 'no_pasien', 'nama', 'tanggal_lahir'
            , 'jenis_kelamin', 'nama_terapi', 'nm_kelompok');
        $table = "(SELECT default_pasien.tanggal_daftar, default_pasien.no_pasien
                        , default_pasien.nama, default_pasien.tanggal_lahir
                        , default_pasien.jenis_kelamin 
                        ,GROUP_CONCAT(
                            CASE WHEN default_terapi_gigi.nama_terapi IS NULL 
                            THEN 'Belum di Input' ELSE default_terapi_gigi.nama_terapi END
                          ) nama_terapi
                        , default_str_kelompok_pasien.nama AS nm_kelompok
                    FROM default_pasien
                    LEFT JOIN default_odontogram 
                            ON default_pasien.idpasien = default_odontogram.idpasien
                    LEFT JOIN default_terapi_gigi 
                            ON default_terapi_gigi.kode_terapi = default_odontogram.kode_terapi
                    LEFT JOIN default_str_kelompok_pasien ON default_str_kelompok_pasien.id = default_pasien.idkelompok
                    WHERE DATE_FORMAT(default_pasien.tanggal_daftar, '%Y-%m-%d') 
                        BETWEEN '".$this->apps->dateconvert($periode_awal)."'
                        AND '".$this->apps->dateconvert($periode_akhir)."'
                    GROUP BY default_pasien.tanggal_daftar, default_pasien.no_pasien
                        , default_pasien.nama, default_pasien.tanggal_lahir
                        , default_pasien.jenis_kelamin
                        , default_str_kelompok_pasien.nama) AS a ";
        $index = "no_pasien";
        $output = $this->paw_table->output($columns, $table, $index, null, null, 'rsgm');
        echo $output;
    }

}
