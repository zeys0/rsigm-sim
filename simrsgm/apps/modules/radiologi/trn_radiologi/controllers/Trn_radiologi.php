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
 * Description of Trn_radiologi
 *
 * @author adi
 */
class Trn_radiologi extends MY_Controller {

    protected $data = '';
    
    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('trn_radiologi/submit'),
            'add' => site_url('trn_radiologi/add'),
            'add_rujukan' => site_url('trn_radiologi/add_rujukan'),
            'edit' => site_url('trn_radiologi/edit'),
            'reload' => site_url('trn_radiologi'),
        );
        $this->load->model('trn_radiologi_qry');
        
        $this->data['elemen_gigi'][""] = "-- Pilih Elemen Gigi --";
        $this->data['elemen_gigi']["ALL"] = "Semua";
        $no_elemen = array(19, 20, 29, 30, 39, 40, 49, 50, 56, 57, 58, 59, 60, 66, 67, 68, 69, 70, 76, 77, 78, 79, 80,);
        for($i=11;$i<=85;$i++){
            if(!in_array($i, $no_elemen)){
                $this->data['elemen_gigi'][$i] = $i;
            }
        }
        
        $jenis_hrg = $this->trn_radiologi_qry->get_jenis_pasien();
        $this->data['jenis_hrg_id'][""] = "-- Pilih Jenis Pasien --";
        foreach ($jenis_hrg as $value) {
            $this->data['jenis_hrg_id'][$value['id']] = $value['nm'];
        }
    }

    public function index() {
        $this->data['form'] = array(
            'tgl_trn_awal' => array(
                'placeholder' => 'Periode Awal',
                'id' => 'tgl_trn_awal',
                'name' => 'tgl_trn_awal',
                'value' => date('01-m-Y'),
                'class' => 'form-control form-control-sm calendar',
                'autocomplete' => 'off',
            ),
            'tgl_trn_akhir' => array(
                'placeholder' => 'Periode Akhir',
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
        if(!$id){
            $this->index();
        }else{
            $this->_init_add($id);
            $this->load->view('form', $this->data, false);
        }
    }

    public function add_rujukan() {
        $id = $this->input->get('id');
        if(!$id){
            $this->index();
        }else{
            $this->_init_add_rujukan($id);
            $this->load->view('form_rujukan', $this->data, false);
        }
    }
    
    public function json_dgview() {
        $tgl_trn_awal = $this->input->post('tgl_trn_awal');
        $tgl_trn_akhir = $this->input->post('tgl_trn_akhir');
        if(!$tgl_trn_awal && !$tgl_trn_akhir){
            $tgl_trn_awal = date('Y-m-d');
            $tgl_trn_akhir = date('Y-m-d');
        }
        
        $columns = array('id'
            , 'kd_tran'
            , 'kd_psn'
            , 'nm_psn'
            , 'nm_dpjp'
            , 'diag_ket'
            , 'rujukan_ket'
            , 'hasil_ket'
            , 'tgl_add'
            , 'tgl_update'
            , 'stat'
            , 'jns_psn'
            , 'jns_psn_id');
        $table = "(
                    SELECT trn_rujukan.id, 
                            trn_rujukan.kd AS kd_tran,
                            m_psn.kd AS kd_psn,
                            m_psn.nm AS nm_psn,
                            'Pasien Rujukan Poli' AS jns_psn,
                            '1' AS jns_psn_id,
                            m_peg.nm AS nm_dpjp,
                            trn_rujukan.diag_ket, 
                            trn_rujukan.rujukan_ket, 
                            trn_rujukan.hasil_ket, 
                            trn_rujukan.tgl_add, 
                            trn_rujukan.tgl_update, 
                            CASE 
                                    WHEN trn_rujukan.stat = 1 THEN 'Menunggu'
                                    WHEN trn_rujukan.stat = 2 THEN 'Selesai'
                                    ELSE 'Tidak Diketahui'
                            END AS stat
                      FROM rs.trn_rujukan
                    JOIN rs.m_psn ON trn_rujukan.psn_id = m_psn.id
                    JOIN rs.m_peg ON trn_rujukan.id_dpjp = m_peg.id
                    LEFT JOIN rs.m_poli ON m_poli.id = trn_rujukan.poli_asal_id
                    WHERE trn_rujukan.poli_tuju_id = '8'
                    AND (trn_rujukan.stat = '1')
                    UNION ALL
                    SELECT trn_rujukan.id, 
                        trn_rujukan.kd AS kd_tran,
                        m_psn_luar.kd AS kd_psn,
                        m_psn_luar.nm AS nm_psn,
                        'Pasien Luar' AS jns_psn,
                        '2' AS jns_psn_id,
                        trn_rujukan.nm_instansi || ' - ' || trn_rujukan.nm_pengirim AS nm_dpjp,
                        trn_rujukan.diag_ket, 
                        trn_rujukan.rujukan_ket, 
                        trn_rujukan.hasil_ket, 
                        trn_rujukan.tgl_add, 
                        trn_rujukan.tgl_update, 
                        CASE 
                                WHEN trn_rujukan.stat = 1 THEN 'Menunggu'
                                WHEN trn_rujukan.stat = 2 THEN 'Selesai'
                                ELSE 'Tidak Diketahui'
                        END AS stat
                    FROM rs.trn_rujukan
                    JOIN rs.m_psn_luar ON trn_rujukan.psn_luar_id = m_psn_luar.id
                    JOIN rs.m_peg ON trn_rujukan.id_dpjp = m_peg.id
                    LEFT JOIN rs.m_poli ON m_poli.id = trn_rujukan.poli_asal_id
                    WHERE trn_rujukan.poli_tuju_id = '8'
                    AND (trn_rujukan.stat = '1')
                    ) AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function json_dgview_detail() {
        $id = $this->input->post('id');
        
        $columns = array('id'
            , 'tgl_add'
            , 'nm'
            , 'ket'
            , 'dosis'
            , 'id');
        $table = "(SELECT trn_rujukan_radiologi.id, 
                        trn_rujukan_radiologi.radiografis_id, 
                        m_radiografis.nm,
                        trn_rujukan_radiologi.ket, 
                        trn_rujukan_radiologi.dosis, 
                        trn_rujukan_radiologi.tgl_add, 
                        trn_rujukan_radiologi.user_id, 
                        trn_rujukan_radiologi.tgl_update, 
                        trn_rujukan_radiologi.user_update_id
                    FROM rs.trn_rujukan_radiologi
                    JOIN rs.m_radiografis ON m_radiografis.id = trn_rujukan_radiologi.radiografis_id
                    WHERE trn_rujukan_radiologi.rujukan_id = '".intval($id)."') AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function submit_radiologi() {
        $res = $this->trn_radiologi_qry->submit_radiologi();
        echo $res;
    }
    
    public function submit() {
        $res = $this->trn_radiologi_qry->submit();
        echo $res;
    }
    
    public function submit_rujukan() {
        $res = $this->trn_radiologi_qry->submit_rujukan();
        echo $res;
    }
    
    private function _init_add($id) {
        $header = $this->trn_radiologi_qry->select_header($id);
        $this->data['header'] = $header;
        $this->data['form'] = array(
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => $header->id,
                'class' => 'form-control form-control-sm ',
            ),
            'psn_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'psn_id',
                'name' => 'psn_id',
                'value' => $header->psn_id,
                'class' => 'form-control form-control-sm ',
            ),
            'peg_id' => array(
                'attr' => array(
                    'id' => 'peg_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('peg_id'),
                'name' => 'peg_id',
                'placeholder' => 'Pilih Dokter Radiologi',
            ),
        );
    }
    
    private function _init_add_rujukan($id) {
        $header = $this->trn_radiologi_qry->select_header_rujukan($id);
        $this->data['header'] = $header;
        $this->data['form'] = array(
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => $header->id,
                'class' => 'form-control form-control-sm ',
            ),
            'psn_luar_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'psn_luar_id',
                'name' => 'psn_luar_id',
                'value' => $header->psn_luar_id,
                'class' => 'form-control form-control-sm ',
            ),
            'peg_id' => array(
                'attr' => array(
                    'id' => 'peg_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('peg_id'),
                'name' => 'peg_id',
                'placeholder' => 'Pilih Dokter Radiologi',
            ),
            'ref_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'ref_id',
                'name' => 'ref_id',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'daftar_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'daftar_id',
                'name' => 'daftar_id',
                'value' => $header->daftar_id,
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            
            
            // Begin:: Rujukan Radiologi
            'jenis_hrg_id' => array(
                'attr' => array(
                    'id' => 'jenis_hrg_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['jenis_hrg_id'],
                'value' => $header->jenis_hrg_id,
                'name' => 'jenis_hrg_id',
                'placeholder' => 'Jenis Pasien',
            ),
            'poli_asal_id' => array(
                'type' => 'hidden',
                'placeholder' => 'Poli Asal ID',
                'id' => 'poli_asal_id',
                'name' => 'poli_asal_id',
                'value' => '3',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'diag_ket' => array(
                'placeholder' => 'Keterangan Diagnosa',
                'id' => 'diag_ket',
                'name' => 'diag_ket',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'style' => 'resize: vertical;max-height: 100px;height: 100px;'
            ),
            'rujukan_ket' => array(
                'placeholder' => 'Keterangan Rujukan',
                'id' => 'rujukan_ket',
                'name' => 'rujukan_ket',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'style' => 'resize: vertical;max-height: 100px;height: 100px;'
            ),
            'elemen_gigi' => array(
                'attr' => array(
                    'id' => 'elemen_gigi',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['elemen_gigi'],
                'value' => set_value('elemen_gigi'),
                'name' => 'elemen_gigi',
                'placeholder' => 'Elemen Gigi',
            ),
            'dingin' => array(
                'placeholder' => '...',
                'id' => 'dingin',
                'name' => 'dingin',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'sondasi' => array(
                'placeholder' => '...',
                'id' => 'sondasi',
                'name' => 'sondasi',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'perkusi' => array(
                'placeholder' => '...',
                'id' => 'perkusi',
                'name' => 'perkusi',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'tekan' => array(
                'placeholder' => '...',
                'id' => 'tekan',
                'name' => 'tekan',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'mobility' => array(
                'placeholder' => '...',
                'id' => 'mobility',
                'name' => 'mobility',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'jaringan' => array(
                'placeholder' => '...',
                'id' => 'jaringan',
                'name' => 'jaringan',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'radiografis_id' => array(
                'attr' => array(
                    'id' => 'radiografis_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('radiografis_id'),
                'name' => 'radiografis_id',
                'placeholder' => 'Pilih Teknik Radiografis',
            ),
            'ket' => array(
                'placeholder' => 'Keterangan',
                'id' => 'ket',
                'name' => 'ket',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'dosis' => array(
                'placeholder' => 'Dosis',
                'id' => 'dosis',
                'name' => 'dosis',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            // Begin:: Rujukan Radiologi
        );
    }
}
