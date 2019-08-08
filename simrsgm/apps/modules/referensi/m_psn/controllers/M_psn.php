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
 * Description of M_psn
 *
 * @author adi
 */
class M_psn extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $opt_group_id = array();

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('m_psn/submit'),
            'submit_psn_trp' => site_url('m_psn/submit_psn_trp'),
            'form' => site_url('m_psn/form'),
            'reload' => site_url('m_psn'),
        );
        $this->load->model('m_psn_qry');
        $stat_nkh = $this->m_psn_qry->ref_stat_nkh();
        foreach ($stat_nkh as $value) {
            $this->data['stat_nkh'][$value['id']] = $value['nm'];
        }

        $gol_drh = $this->m_psn_qry->m_gol_drh();
        $this->data['gol_drh'][''] = '-- Pilih Golongan Darah --';
        foreach ($gol_drh as $value) {
            $this->data['gol_drh'][$value['nm']] = $value['ket'];
        }

        $pend = $this->m_psn_qry->ref_pend();
        $this->data['pend']["-"] = '-- Pilih Pendidikan Pasien --';
        foreach ($pend as $value) {
            $this->data['pend'][$value['nm']] = $value['nm'];
        }

        $pj_kerja = $this->m_psn_qry->ref_kerja();
        $this->data['pj_kerja'][''] = '-- Pilih Pekerjaan --';
        foreach ($pj_kerja as $value) {
            $this->data['pj_kerja'][$value['nm']] = $value['nm'];
        }

        $askes_id = $this->m_psn_qry->ref_askes();
        foreach ($askes_id as $value) {
            $this->data['askes_id'][$value['id']] = $value['nm'];
        }

        $kel_psn_id = $this->m_psn_qry->ref_m_kel_psn();
        foreach ($kel_psn_id as $value) {
            $this->data['kel_psn_id'][$value['id']] = $value['nm'];
        }

        $this->data['jn_idn'] = array(
            'tidak' => '-- Pilih Jenis Identitas --',
            'ktp' => 'KTP',
            'sim' => 'SIM',
            'ktm' => 'Kartu Mahasiswa',
        );

        $this->data['agama'] = array(
            '' => '-- Pilih Agama --',
            'Islam' => 'Islam',
            'Kristen' => 'Kristen',
            'Buddha' => 'Buddha',
            'Hindu' => 'Hindu',
            'Katholik' => 'Katholik',
            'Kong Hu Cu' => 'Kong Hu Cu',
        );
    }

    public function index() {
        $this->load->view('index', $this->data, false);
    }

    public function form() {
        $id = $this->input->get('id');
        if ($id) {
            $this->_init_edit($id);
        } else {
            $this->_init_add();
        }
        echo $this->load->view('form', $this->data, false);
    }

    public function json_dgview() {
        $columns = array('id','kd', 'nm',  'tgl_lhr', 'almt');
        $table = ' rs.m_psn ';
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function submit() {
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');

        if ($this->validate($id, $stat) == TRUE) {
            $res = $this->m_psn_qry->submit();
            echo $res;
        } else {
            $res = array(
                'state' => "0",
                'msg' => strip_tags(validation_errors()),
                'csrf_return' => $this->security->get_csrf_hash(),
            );
            echo json_encode($res);
        }
    }
    
    private function _init_add() {
        $this->data['form'] = array(
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => set_value('id'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'kd' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'kd',
                'name' => 'kd',
                'value' => set_value('kd'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'tgl_trn_awal' => array(
                'placeholder' => 'Tanggal Pendaftaran Awal',
                'id' => 'tgl_trn_awal',
                'name' => 'tgl_trn_awal',
                'value' => date('d-m-Y'),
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
            'stat_reg' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'stat_reg',
                'name' => 'stat_reg',
                'value' => "B",
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'psn_id' => array(
                'attr' => array(
                    'id' => 'psn_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => '',
                'name' => 'psn_id',
                'placeholder' => 'No. RM / Nama Pasien',
            ),
            'nm' => array(
                'placeholder' => 'Nama Lengkap Pasien',
                'id' => 'nm',
                'name' => 'nm',
                'value' => set_value('nm'),
                'class' => 'form-control form-control-sm',
                'autofocus' => '',
                'autocomplete' => 'off',
            ),
            'is_yayasan' => array(
                'type' => 'checkbox',
                'placeholder' => 'Karyawan YBWSA',
                'id' => 'is_yayasan',
                'name' => 'is_yayasan',
                'value' => true,
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'is_yayasan_kel' => array(
                'type' => 'checkbox',
                'placeholder' => 'Keluarga dari karyawan YBWSA',
                'id' => 'is_yayasan_kel',
                'name' => 'is_yayasan_kel',
                'value' => true,
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'jabatan' => array(
                'placeholder' => 'Jabatan di YBWSA',
                'id' => 'jabatan',
                'name' => 'jabatan',
                'value' => "",
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'kel_psn_id' => array(
                'attr' => array(
                    'id' => 'kel_psn_id',
                    'class' => 'form-control form-control-sm chosen-select',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['kel_psn_id'],
                'value' => '1',
                'name' => 'kel_psn_id',
                'placeholder' => 'Kelompok Pasien',
            ),
            'psn_gol_id' => array(
                'attr' => array(
                    'id' => 'psn_gol_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('psn_gol_id'),
                'name' => 'psn_gol_id',
                'placeholder' => 'Golongan Pasien',
            ),
            'jn_idn' => array(
                'attr' => array(
                    'id' => 'jn_idn',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['jn_idn'],
                'value' => set_value('jn_idn'),
                'name' => 'jn_idn',
                'placeholder' => 'Jenis Identitas',
            ),
            'no_idn' => array(
                'placeholder' => 'Nomor Identitas',
                'id' => 'no_idn',
                'name' => 'no_idn',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'klmn' => array(
                'attr' => array(
                    'id' => 'klmn',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(
                    '' => '-- Pilih Jenis Kelamin --'
                    , 'Laki-laki' => 'Laki-laki'
                    , 'Perempuan' => 'Perempuan'
                ),
                'value' => set_value('klmn'),
                'name' => 'klmn',
                'placeholder' => 'Jenis Kelamin',
            ),
            'tmp_lhr' => array(
                'placeholder' => 'Tempat Lahir',
                'id' => 'tmp_lhr',
                'name' => 'tmp_lhr',
                'value' => set_value('tmp_lhr'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'thn_psn' => array(
                'placeholder' => 'Tahun Pasien',
                'id' => 'thn_psn',
                'name' => 'thn_psn',
                'value' => set_value('thn_psn'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'tabindex' => '-1',
            ),
            'bln_psn' => array(
                'placeholder' => 'Bulan Pasien',
                'id' => 'bln_psn',
                'name' => 'bln_psn',
                'value' => set_value('bln_psn'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'tabindex' => '-1',
            ),
            'tgl_psn' => array(
                'placeholder' => 'Tanggal Pasien',
                'id' => 'tgl_psn',
                'name' => 'tgl_psn',
                'value' => set_value('tgl_psn'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'tabindex' => '-1',
            ),
            'tgl_lhr' => array(
                'placeholder' => 'Tgl Lahir',
                'id' => 'tgl_lhr',
                'name' => 'tgl_lhr',
                'value' => set_value('tgl_lhr'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'stat_nkh' => array(
                'attr' => array(
                    'id' => 'stat_nkh',
                    'class' => 'form-control form-control-sm chosen-select',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['stat_nkh'],
                'value' => set_value('stat_nkh'),
                'name' => 'stat_nkh',
                'placeholder' => 'Status Pernikahan',
            ),
            'agama' => array(
                'attr' => array(
                    'id' => 'agama',
                    'class' => 'form-control form-control-sm chosen-select',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['agama'],
                'value' => set_value('agama'),
                'name' => 'agama',
                'placeholder' => 'Agama',
            ),
            'gol_drh' => array(
                'attr' => array(
                    'id' => 'gol_drh chosen-select',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['gol_drh'],
                'value' => set_value('gol_drh'),
                'name' => 'gol_drh',
                'placeholder' => 'Golongan Darah',
            ),
            'telp' => array(
                'placeholder' => 'No. Telp',
                'id' => 'telp',
                'name' => 'telp',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'kerja' => array(
                'attr' => array(
                    'id' => 'kerja chosen-select',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['pj_kerja'],
                'value' => set_value('kerja'),
                'name' => 'kerja',
                'placeholder' => 'Pekerjaan',
            ),
            'pend' => array(
                'attr' => array(
                    'id' => 'pend',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['pend'],
                'value' => set_value('pend'),
                'name' => 'pend',
                'placeholder' => 'Pendidikan',
            ),
            'stat_wn' => array(
                'attr' => array(
                    'id' => 'stat_wn',
                    'class' => 'form-control form-control-sm chosen-select',
                    'autocomplete' => 'off',
                ),
                'data' => array(
                    'Warga Negara Indonesia' => 'Warga Negara Indonesia'
                    , 'Warga Negara Asing' => 'Warga Negara Asing'
                ),
                'value' => set_value('stat_wn'),
                'name' => 'stat_wn',
                'placeholder' => 'Status Warga Negara',
            ),
            'almt' => array(
                'placeholder' => 'Alamat Rumah',
                'id' => 'almt',
                'name' => 'almt',
                'value' => set_value('almt'),
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical; height: 100px; min-height: 100px;',
                'autocomplete' => 'off',
            ),
            'id_prov' => array(
                'attr' => array(
                    'id' => 'id_prov',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('id_prov'),
                'name' => 'id_prov',
                'placeholder' => 'Provinsi',
            ),
            'id_kab' => array(
                'attr' => array(
                    'id' => 'id_kab',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('id_kab'),
                'name' => 'id_kab',
                'placeholder' => 'Kabupaten',
            ),
            'id_kec' => array(
                'attr' => array(
                    'id' => 'id_kec',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('id_kec'),
                'name' => 'id_kec',
                'placeholder' => 'Kecamatan',
            ),
            'id_kel' => array(
                'attr' => array(
                    'id' => 'id_kel',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('id_kel'),
                'name' => 'id_kel',
                'placeholder' => 'Kelurahan',
            ),
            'ngr' => array(
                'placeholder' => 'Negara',
                'id' => 'ngr',
                'name' => 'ngr',
                'value' => 'INDONESIA',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'kdps' => array(
                'placeholder' => 'Kode Pos',
                'id' => 'kdps',
                'name' => 'kdps',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'pj_stat' => array(
                'attr' => array(
                    'id' => 'pj_stat',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(
                    'Diri Sendiri' => 'Diri Sendiri'
                    , 'Orangtua' => 'Orangtua'
                    , 'Suami' => 'Suami'
                    , 'Istri' => 'Istri'
                    , 'Anak' => 'Anak'
                    , 'Saudara' => 'Saudara'
                    , 'Lainnya' => 'Lainnya'
                ),
                'value' => set_value('pj_stat'),
                'name' => 'pj_stat',
                'placeholder' => 'Hubungan Kerabat',
            ),
            // Penanggung jawab lainnya (Polisi, Orang Asing, Atasan, dan Lainnya)
            'pj_lain' => array(
                'placeholder' => 'Penanggung Jawab Lainnya',
                'id' => 'pj_lain',
                'name' => 'pj_lain',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'pj_nm' => array(
                'placeholder' => 'Nama Lengkap',
                'id' => 'pj_nm',
                'name' => 'pj_nm',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'pj_almt' => array(
                'placeholder' => 'Alamat',
                'id' => 'pj_almt',
                'name' => 'pj_almt',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'style' => 'resize: vertical; height: 100px; min-height: 100px;',
            ),
            'pj_kerja' => array(
                'attr' => array(
                    'id' => 'pj_kerja chosen-select',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['pj_kerja'],
                'value' => set_value('pj_kerja'),
                'name' => 'pj_kerja',
                'placeholder' => 'Pekerjaan',
            ),
            'pj_telp' => array(
                'placeholder' => 'No. Telp',
                'id' => 'pj_telp',
                'name' => 'pj_telp',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'foto' => array(
                'type' => 'file',
                'placeholder' => 'Foto',
                'id' => 'foto',
                'name' => 'foto',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
        );
    }

    private function _init_edit($id = null) {
        if (!$id) {
            $id = $this->uri->segment(3);
        }
        $this->_check_id($id);
        $this->data['psn'] = $this->val[0];
        $this->data['form'] = array(
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => $this->val[0]['id'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'kd' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'kd',
                'name' => 'kd',
                'value' => $this->val[0]['kd'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'stat_reg' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'stat_reg',
                'name' => 'stat_reg',
                'value' => "B",
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'psn_id' => array(
                'attr' => array(
                    'id' => 'psn_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => '',
                'name' => 'psn_id',
                'placeholder' => 'No. RM / Nama Pasien',
            ),
            'nm' => array(
                'placeholder' => 'Nama Lengkap Pasien',
                'id' => 'nm',
                'name' => 'nm',
                'value' => $this->val[0]['nm'],
                'class' => 'form-control form-control-sm',
                'autofocus' => '',
                'autocomplete' => 'off',
            ),
            'is_yayasan' => array(
                'type' => 'checkbox',
                'placeholder' => 'Karyawan YBWSA',
                'id' => 'is_yayasan',
                'name' => 'is_yayasan',
                'value' => true,
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'is_yayasan_kel' => array(
                'type' => 'checkbox',
                'placeholder' => 'Keluarga dari karyawan YBWSA',
                'id' => 'is_yayasan_kel',
                'name' => 'is_yayasan_kel',
                'value' => true,
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'jabatan' => array(
                'placeholder' => 'Jabatan di YBWSA',
                'id' => 'jabatan',
                'name' => 'jabatan',
                'value' => $this->val[0]['jabatan'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'kel_psn_id' => array(
                'attr' => array(
                    'id' => 'kel_psn_id',
                    'class' => 'form-control form-control-sm chosen-select',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['kel_psn_id'],
                'value' => '1',
                'name' => 'kel_psn_id',
                'placeholder' => 'Kelompok Pasien',
            ),
            'psn_gol_id' => array(
                'attr' => array(
                    'id' => 'psn_gol_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => $this->val[0]['psn_gol_id'],
                'name' => 'psn_gol_id',
                'placeholder' => 'Golongan Pasien',
            ),
            'jn_idn' => array(
                'attr' => array(
                    'id' => 'jn_idn',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['jn_idn'],
                'value' => $this->val[0]['jn_idn'],
                'name' => 'jn_idn',
                'placeholder' => 'Jenis Identitas',
            ),
            'no_idn' => array(
                'placeholder' => 'Nomor Identitas',
                'id' => 'no_idn',
                'name' => 'no_idn',
                'value' => $this->val[0]['no_idn'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'klmn' => array(
                'attr' => array(
                    'id' => 'klmn',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(
                    '' => '-- Pilih Jenis Kelamin --'
                    , 'Laki-laki' => 'Laki-laki'
                    , 'Perempuan' => 'Perempuan'
                ),
                'value' => $this->val[0]['klmn'],
                'name' => 'klmn',
                'placeholder' => 'Jenis Kelamin',
            ),
            'tmp_lhr' => array(
                'placeholder' => 'Tempat Lahir',
                'id' => 'tmp_lhr',
                'name' => 'tmp_lhr',
                'value' => $this->val[0]['tmp_lhr'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'thn_psn' => array(
                'placeholder' => 'Tahun Pasien',
                'id' => 'thn_psn',
                'name' => 'thn_psn',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'tabindex' => '-1',
            ),
            'bln_psn' => array(
                'placeholder' => 'Bulan Pasien',
                'id' => 'bln_psn',
                'name' => 'bln_psn',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'tabindex' => '-1',
            ),
            'tgl_psn' => array(
                'placeholder' => 'Tanggal Pasien',
                'id' => 'tgl_psn',
                'name' => 'tgl_psn',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'tabindex' => '-1',
            ),
            'tgl_lhr' => array(
                'placeholder' => 'Tgl Lahir',
                'id' => 'tgl_lhr',
                'name' => 'tgl_lhr',
                'value' => $this->apps->dateConvert($this->val[0]['tgl_lhr']),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'stat_nkh' => array(
                'attr' => array(
                    'id' => 'stat_nkh',
                    'class' => 'form-control form-control-sm chosen-select',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['stat_nkh'],
                'value' => $this->val[0]['stat_nkh'],
                'name' => 'stat_nkh',
                'placeholder' => 'Status Pernikahan',
            ),
            'agama' => array(
                'attr' => array(
                    'id' => 'agama',
                    'class' => 'form-control form-control-sm chosen-select',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['agama'],
                'value' => $this->val[0]['agama'],
                'name' => 'agama',
                'placeholder' => 'Agama',
            ),
            'gol_drh' => array(
                'attr' => array(
                    'id' => 'gol_drh chosen-select',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['gol_drh'],
                'value' => $this->val[0]['gol_drh'],
                'name' => 'gol_drh',
                'placeholder' => 'Golongan Darah',
            ),
            'telp' => array(
                'placeholder' => 'No. Telp',
                'id' => 'telp',
                'name' => 'telp',
                'value' => $this->val[0]['telp'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'kerja' => array(
                'attr' => array(
                    'id' => 'kerja chosen-select',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['pj_kerja'],
                'value' => $this->val[0]['kerja'],
                'name' => 'kerja',
                'placeholder' => 'Pekerjaan',
            ),
            'pend' => array(
                'attr' => array(
                    'id' => 'pend',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['pend'],
                'value' => $this->val[0]['pend'],
                'name' => 'pend',
                'placeholder' => 'Pendidikan',
            ),
            'stat_wn' => array(
                'attr' => array(
                    'id' => 'stat_wn',
                    'class' => 'form-control form-control-sm chosen-select',
                    'autocomplete' => 'off',
                ),
                'data' => array(
                    'Warga Negara Indonesia' => 'Warga Negara Indonesia'
                    , 'Warga Negara Asing' => 'Warga Negara Asing'
                ),
                'value' => $this->val[0]['stat_wn'],
                'name' => 'stat_wn',
                'placeholder' => 'Status Warga Negara',
            ),
            'almt' => array(
                'placeholder' => 'Alamat Rumah',
                'id' => 'almt',
                'name' => 'almt',
                'value' => $this->val[0]['almt'],
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical; height: 100px; min-height: 100px;',
                'autocomplete' => 'off',
            ),
            'id_prov' => array(
                'attr' => array(
                    'id' => 'id_prov',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => $this->val[0]['id_prov'],
                'name' => 'id_prov',
                'placeholder' => 'Provinsi',
            ),
            'id_kab' => array(
                'attr' => array(
                    'id' => 'id_kab',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => $this->val[0]['id_kab'],
                'name' => 'id_kab',
                'placeholder' => 'Kabupaten',
            ),
            'id_kec' => array(
                'attr' => array(
                    'id' => 'id_kec',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => $this->val[0]['id_kec'],
                'name' => 'id_kec',
                'placeholder' => 'Kecamatan',
            ),
            'id_kel' => array(
                'attr' => array(
                    'id' => 'id_kel',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => $this->val[0]['id_kel'],
                'name' => 'id_kel',
                'placeholder' => 'Kelurahan',
            ),
            'ngr' => array(
                'placeholder' => 'Negara',
                'id' => 'ngr',
                'name' => 'ngr',
                'value' => 'INDONESIA',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'kdps' => array(
                'placeholder' => 'Kode Pos',
                'id' => 'kdps',
                'name' => 'kdps',
                'value' => $this->val[0]['kdps'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'pj_stat' => array(
                'attr' => array(
                    'id' => 'pj_stat',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(
                    'Diri Sendiri' => 'Diri Sendiri'
                    , 'Orangtua' => 'Orangtua'
                    , 'Suami' => 'Suami'
                    , 'Istri' => 'Istri'
                    , 'Anak' => 'Anak'
                    , 'Saudara' => 'Saudara'
                    , 'Lainnya' => 'Lainnya'
                ),
                'value' => $this->val[0]['pj_stat'],
                'name' => 'pj_stat',
                'placeholder' => 'Hubungan Kerabat',
            ),
            // Penanggung jawab lainnya (Polisi, Orang Asing, Atasan, dan Lainnya)
            'pj_lain' => array(
                'placeholder' => 'Penanggung Jawab Lainnya',
                'id' => 'pj_lain',
                'name' => 'pj_lain',
                'value' => $this->val[0]['pj_lain'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'pj_nm' => array(
                'placeholder' => 'Nama Lengkap',
                'id' => 'pj_nm',
                'name' => 'pj_nm',
                'value' => $this->val[0]['pj_nm'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'pj_almt' => array(
                'placeholder' => 'Alamat',
                'id' => 'pj_almt',
                'name' => 'pj_almt',
                'value' => $this->val[0]['pj_almt'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'style' => 'resize: vertical; height: 100px; min-height: 100px;',
            ),
            'pj_kerja' => array(
                'attr' => array(
                    'id' => 'pj_kerja chosen-select',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['pj_kerja'],
                'value' => $this->val[0]['pj_kerja'],
                'name' => 'pj_kerja',
                'placeholder' => 'Pekerjaan',
            ),
            'pj_telp' => array(
                'placeholder' => 'No. Telp',
                'id' => 'pj_telp',
                'name' => 'pj_telp',
                'value' => $this->val[0]['pj_telp'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'foto' => array(
                'type' => 'file',
                'placeholder' => 'Foto',
                'id' => 'foto',
                'name' => 'foto',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
        );
    }

    private function _check_id($id) {
        if (empty($id)) {
            return false;
        }

        $this->val = $this->m_psn_qry->select_data($id);

        if (empty($this->val)) {
            return false;
        }
    }

    private function validate($id, $stat) {
        if (!empty($id) && !empty($stat)) {
            return true;
        }
        $config = array(
            array(
                'field' => 'nm',
                'label' => 'Nama Pegawai',
                'rules' => 'required|max_length[100]',
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run() == FALSE) {
            return false;
        } else {
            return true;
        }
    }

}
