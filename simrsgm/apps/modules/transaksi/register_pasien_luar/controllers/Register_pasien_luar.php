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
 * Description of Register_pasien_luar
 *
 * @author adi
 */
class Register_pasien_luar extends MY_Controller {

    protected $data = '';
    protected $val = '';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit_baru' => site_url('register_pasien_luar/submit_baru'),
            'submit_lama' => site_url('register_pasien_luar/submit_lama'),
            'submit_batal' => site_url('register_pasien_luar/submit_batal'),
            'rm_baru' => site_url('register_pasien_luar/rm_baru'),
            'rm_lama' => site_url('register_pasien_luar/rm_lama'),
            'reload' => site_url('register_pasien_luar'),
        );
        $this->load->model('register_pasien_luar_qry');
        $stat_nkh = $this->register_pasien_luar_qry->ref_stat_nkh();
        foreach ($stat_nkh as $value) {
            $this->data['stat_nkh'][$value['id']] = $value['nm'];
        }

        $gol_drh = $this->register_pasien_luar_qry->m_gol_drh();
        $this->data['gol_drh'][''] = '-- Pilih Golongan Darah --';
        foreach ($gol_drh as $value) {
            $this->data['gol_drh'][$value['nm']] = $value['ket'];
        }

        $pend = $this->register_pasien_luar_qry->ref_pend();
        $this->data['pend']["-"] = '-- Pilih Pendidikan Pasien --';
        foreach ($pend as $value) {
            $this->data['pend'][$value['nm']] = $value['nm'];
        }

        $pj_kerja = $this->register_pasien_luar_qry->ref_kerja();
        $this->data['pj_kerja'][''] = '-- Pilih Pekerjaan --';
        foreach ($pj_kerja as $value) {
            $this->data['pj_kerja'][$value['nm']] = $value['nm'];
        }

        $askes_id = $this->register_pasien_luar_qry->ref_askes();
        foreach ($askes_id as $value) {
            $this->data['askes_id'][$value['id']] = $value['nm'];
        }

        $kel_psn_id = $this->register_pasien_luar_qry->ref_m_kel_psn();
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
        $this->_init_add();
        $this->load->view('index', $this->data, false);
    }

    public function rm_detail() {
        $id = $this->input->get('id');
        if ($id) {
            $this->data['psn'] = $this->register_pasien_luar_qry->select_detail_pasien_luar($id);
            echo $this->load->view('form_pasien_detail', $this->data, false);
        } else {
            echo "<h1>ID Pasien tidak ditemukan!</h1>";
        }
    }

    public function rm_edit() {
        $this->_init_edit();
        echo $this->load->view('form_pasien_lama', $this->data, false);
    }

    public function rm_batal() {
        $this->_init_edit();
        echo $this->load->view('form_pasien_batal', $this->data, false);
    }

    public function rm_lama() {
        $this->data['id_pasien_luar_lama'] = $this->input->get('id');
        $this->_init_add();
        echo $this->load->view('form_pasien_lama', $this->data, false);
    }

    public function rm_baru() {
        $this->_init_add();
        echo $this->load->view('form_pasien_baru', $this->data, false);
    }

    public function get_m_peg() {
        echo $this->register_pasien_luar_qry->get_m_peg();
    }

    public function get_m_psn() {
        echo $this->register_pasien_luar_qry->get_m_psn();
    }

    public function get_m_psn_terdaftar() {
        echo $this->register_pasien_luar_qry->get_m_psn_terdaftar();
    }
    
    public function hitung_usia() {
        $tgl_lhr = $this->input->get('tgl_lhr');
        $res = explode(",", hitung_umur($this->apps->dateconvert($tgl_lhr), null, 'num'));
        echo json_encode($res);
        
    }
    
    public function json_dgview() {
        $tgl_trn = $this->input->post('tgl_trn');
        $psn_id = $this->input->post('psn_id');


        $tgl_trn_awal = $this->input->post('tgl_trn_awal');
        $tgl_trn_akhir = $this->input->post('tgl_trn_akhir');
        if (!$tgl_trn_awal && !$tgl_trn_akhir) {
            $tgl_trn_awal = date('Y-m-d');
            $tgl_trn_akhir = date('Y-m-d');
        }

        if ($tgl_trn && $psn_id) {
            $detail = " AND trn_rujukan.tgl_add < '{$tgl_trn}'
                    AND trn_rujukan.psn_luar_id = '{$psn_id}'
                    AND trn_rujukan.stat = '3'";
        } else {
            $detail = " AND (to_char(trn_rujukan.tgl_add,'YYYY-MM-DD') BETWEEN '"
                    . $this->apps->dateconvert($tgl_trn_awal)
                    . "' AND '"
                    . $this->apps->dateconvert($tgl_trn_akhir)
                    . "') ";
        }

        $columns = array('id', 'kd_tran', 'kd_psn', 'nm_psn', 'tgl_trn', 'nm_poli', 'nm_peg', 'asal', 'bl', 'stat','ket_stat','ket_batal');
        $table = "(SELECT 
                        trn_rujukan.id,
                        trn_rujukan.kd AS kd_tran,
                        m_psn_luar.kd AS kd_psn,
                        m_psn_luar.nm AS nm_psn,
                        trn_rujukan.tgl_add AS tgl_trn,
                        m_poli.nm AS nm_poli,
                        m_peg.nm AS nm_peg,
                        trn_rujukan.nm_instansi || ' - ' || trn_rujukan.nm_pengirim AS asal,
                        CASE WHEN trn_rujukan.bl = 'b' THEN 'Baru' ELSE 'Lama' END AS bl,
                        CASE 
                            WHEN trn_rujukan.stat = '1' THEN 'Menunggu'
                            WHEN trn_rujukan.stat = '2' THEN 'Selesai'
                            WHEN trn_rujukan.stat = '99' THEN 'Dibatalkan'
                            END AS ket_stat,
                        trn_rujukan.stat,
                        CASE WHEN trn_rujukan.ket_batal IS NULL THEN '' 
                        ELSE trn_rujukan.ket_batal
                        END AS ket_batal
                        FROM rs.trn_rujukan
                        JOIN rs.m_psn_luar ON m_psn_luar.id = trn_rujukan.psn_luar_id
                        JOIN rs.m_poli ON m_poli.id = trn_rujukan.poli_tuju_id
                        JOIN rs.m_peg ON m_peg.id = trn_rujukan.id_dpjp
                    WHERE trn_rujukan.stat <> '0'
                    {$detail}
                    ) AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function submit_baru() {
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        $array = $this->input->post();

        if ($this->validate_baru($id, $stat, $array) === TRUE) {
            $res = $this->register_pasien_luar_qry->submit_baru();
            echo $res;
        } else {
            $res = array(
                'state' => "0",
                'title' => "Kesalahan!",
                'msg' => validation_errors(),
                'csrf_return' => $this->security->get_csrf_hash(),
            );
            echo json_encode($res);
        }
    }

    public function submit_lama() {
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        $array = $this->input->post();

        if ($this->validate_lama($id, $stat, $array) === TRUE) {
            $res = $this->register_pasien_luar_qry->submit_lama();
            echo $res;
        } else {
            $res = array(
                'state' => "0",
                'title' => "Kesalahan!",
                'msg' => validation_errors(),
                'csrf_return' => $this->security->get_csrf_hash(),
            );
            echo json_encode($res);
        }
    }

    public function submit_batal() {
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');

        if ($this->validate_batal($id, $stat) === TRUE) {
            $res = $this->register_pasien_luar_qry->submit_batal();
            echo $res;
        } else {
            $res = array(
                'state' => "0",
                'title' => "Kesalahan!",
                'msg' => validation_errors(),
                'csrf_return' => $this->security->get_csrf_hash(),
            );
            echo json_encode($res);
        }
    }
    
    public function rpt_pasien() {
        $this->data['id'] = $this->input->get("id");
        $this->load->view('rpt_pasien', $this->data, false);
    }

    public function rpt_radiologi_pasien($id) {
        $this->data['psn'] = $this->register_pasien_luar_qry->select_detail_pasien_luar($id);
        $this->data['radiografis'] = $this->register_pasien_luar_qry->get_m_radiografis();
        $psn = "";
        if(isset($this->data['psn'][0])){
            $psn = $this->data['psn'][0];
        }
        ini_set("memory_limit", "256M");
        ini_set('max_execution_time', 360000);
        set_time_limit(360000);
        $this->load->library('M_pdf');

        $pdf = $this->m_pdf->load();
        $pdf->SetTitle("Formulir Pendaftaran Pasien");
        $pdf->SetAuthor($this->apps->title);
        $pdf->SetCreator($this->apps->name);
        $pdf->SetSubject("Formulir Pendaftaran Pasien");
        $pdf->SetKeywords("Formulir Pendaftaran Pasien, RSIGM Sultan Agung, " .$this->apps->title);

        $pdfFilePath = "formulir_pendaftaran_pasien_luar.pdf";

        $header = '<table width="100%" border="1" style="border-collapse: collapse">';
        $header .= '<tr>';
            $header .= '<td style="width:80px;">';
                $header .= '<img src="./assets/img/logo-lengkap.png" style="height: 80px;"/>';
            $header .= '</td>';
            $header .= '<td style="width:250px;text-align: center;word-wrap: break-word;">';
                $header .= '<span style="font-size: 12px;font-weight: bold;">Instalasi Radiologi Kedokteran Gigi</span><br>';
                $header .= '<span style="font-size: 12px;font-weight: bold;">' . $this->apps->companyname. '</span><br>';
                $header .= '<span style="font-size: 10px;">' . $this->apps->companyaddr. '</span><br>';
                $header .= '<span style="font-size: 9px;">' . $this->apps->companyinfo . '</span>';
            $header .= '</td>';
            $header .= '<td>';
                $header .= '<table width="100%" border="0">
                                <tr>
                                    <td style="font-weight: bold;">
                                       No. RM
                                    </td>
                                    <td style="font-weight: bold;">: '.($psn['kd_psn']).'</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold;font-size: 11px;">
                                       Nama 
                                    </td>
                                    <td style="font-weight: bold;font-size: 11px;">: '.$psn['nm_psn'].'</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 11px;">
                                       Alamat
                                    </td>
                                    <td style="font-size: 11px;">: '.$psn['almt'].'</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 11px;">
                                       Tanggal Lahir
                                    </td>
                                    <td style="font-size: 11px;">: '.$this->apps->dateconvert($psn['tgl_lhr']).', Jenis Kelamin : '.$psn['klmn'].'</td>
                                </tr>
                            </table>';
            $header .= '</td>';
        $header .= '</tr>';
        $header .= '</table>';
        $pdf->SetHTMLHeader($header);

        $pdf->SetHTMLFooter('
            <table width="100%">
                <tr>
                    <td width="60%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . $this->session->userdata('name') . '</small></i></td>
                    <td width="" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
                </tr>
            </table>');

        $pdf->AddPage('P', '', '', '', '', 15, 5, 35, 5, 5, 0, '', '', '', '', '', '', '', '', '', 'A4');
        $rpt = $this->load->view('rpt_radiologi_pasien_html', $this->data, true);
        $pdf->WriteHTML($rpt);

        $pdf->Output('./files/' . $pdfFilePath, "I");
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
                'placeholder' => 'Nama Lengkap Pasien Luar',
                'id' => 'nm',
                'name' => 'nm',
                'value' => set_value('nm'),
                'class' => 'form-control form-control-sm',
                'autofocus' => '',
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
            'telp' => array(
                'placeholder' => 'No. Telp',
                'id' => 'telp',
                'name' => 'telp',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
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
            'nm_instansi' => array(
                'placeholder' => 'Instansi Pengirim',
                'id' => 'nm_instansi',
                'name' => 'nm_instansi',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'nm_pengirim' => array(
                'placeholder' => 'Dokter/Petugas Medis Pengirim',
                'id' => 'nm_pengirim',
                'name' => 'nm_pengirim',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            
            // Pelayanan Pasien Start
            'poli_id' => array(
                'attr' => array(
                    'id' => 'poli_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('poli_id'),
                'name' => 'poli_id',
                'placeholder' => 'Pilih Poli',
            ),
            'poli_center_id' => array(
                'attr' => array(
                    'id' => 'poli_center_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('poli_center_id'),
                'name' => 'poli_center_id',
                'placeholder' => 'Pilih Poli Center',
            ),
            'poli_dept_id' => array(
                'attr' => array(
                    'id' => 'poli_dept_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('poli_dept_id'),
                'name' => 'poli_dept_id',
                'placeholder' => 'Pilih Poli Departemen',
            ),
            'bng_id' => array(
                'attr' => array(
                    'id' => 'bng_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('bng_id'),
                'name' => 'bng_id',
                'placeholder' => 'Pilih Bangsal',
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
                'placeholder' => 'Pilih Dokter',
            ),
                // Pelayanan Pasien End
        );
    }

    private function _init_edit($id = null) {
        if (!$id) {
            $id = $this->input->get('id');
        }

        $this->_check_id($id);
        $this->data['val'] = $this->val[0];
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
            'telp' => array(
                'placeholder' => 'No. Telp',
                'id' => 'telp',
                'name' => 'telp',
                'value' => '',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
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
            'nm_instansi' => array(
                'placeholder' => 'Instansi Pengirim',
                'id' => 'nm_instansi',
                'name' => 'nm_instansi',
                'value' => $this->val[0]['nm_instansi'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'nm_pengirim' => array(
                'placeholder' => 'Dokter/Petugas Medis Pengirim',
                'id' => 'nm_pengirim',
                'name' => 'nm_pengirim',
                'value' => $this->val[0]['nm_pengirim'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            // Pelayanan Pasien Start
            'poli_id' => array(
                'attr' => array(
                    'id' => 'poli_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('poli_id'),
                'name' => 'poli_id',
                'placeholder' => 'Pilih Poli',
            ),
            'poli_center_id' => array(
                'attr' => array(
                    'id' => 'poli_center_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('poli_center_id'),
                'name' => 'poli_center_id',
                'placeholder' => 'Pilih Poli Center',
            ),
            'poli_dept_id' => array(
                'attr' => array(
                    'id' => 'poli_dept_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('poli_dept_id'),
                'name' => 'poli_dept_id',
                'placeholder' => 'Pilih Poli Departemen',
            ),
            'bng_id' => array(
                'attr' => array(
                    'id' => 'bng_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('bng_id'),
                'name' => 'bng_id',
                'placeholder' => 'Pilih Bangsal',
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
                'placeholder' => 'Pilih Dokter',
            ),
            // Pelayanan Pasien End
            'ket_batal' => array(
                'type' => 'hidden',
                'placeholder' => 'Keterangan Batal',
                'id' => 'ket_batal',
                'name' => 'ket_batal',
                'value' => $this->val[0]['ket_batal'],
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical; height: 100px; min-height: 100px;',
                'autocomplete' => 'off',
            ),
        );
    }

    private function _check_id($id) {
        if (empty($id)) {
            return false;
        }

        $this->val = $this->register_pasien_luar_qry->select_data($id);

        if (empty($this->val)) {
            return false;
        }
    }

    private function validate_baru($id, $stat, $array) {
        if (!empty($id) && !empty($stat)) {
            return true;
        }

        if (@$array['poli_id'] == "1") {
            // Jika poli yang dipilih adalah Mahasiswa 
            // maka bangsal wajib dipilih
            $config = array(
                array(
                    'field' => 'nm',
                    'label' => 'Nama Lengkap Pasien',
                    'rules' => 'required|max_length[100]',
                ),
                array(
                    'field' => 'tmp_lhr',
                    'label' => 'Tempat Lahir',
                    'rules' => 'required|max_length[100]',
                ),
                array(
                    'field' => 'tgl_lhr',
                    'label' => 'Tanggal Lahir',
                    'rules' => 'required|max_length[13]',
                ),
                array(
                    'field' => 'klmn',
                    'label' => 'Jenis Kelamin',
                    'rules' => 'required|max_length[25]',
                ),
                array(
                    'field' => 'almt',
                    'label' => 'Alamat',
                    'rules' => 'required',
                ),
                array(
                    'field' => 'poli_id',
                    'label' => 'Layanan Poli',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'bng_id',
                    'label' => 'Bangsal',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'peg_id',
                    'label' => 'Dokter / Petugas Medis',
                    'rules' => 'required|integer|max_length[15]',
                ),
            );
        } elseif (@$array['poli_id'] == "3") {
            // Jika poli yang dipilih adalah Spesialis 
            // maka Poli Center dan Poli Departemen wajib dipilih
            $config = array(
                array(
                    'field' => 'nm',
                    'label' => 'Nama Lengkap Pasien',
                    'rules' => 'required|max_length[100]',
                ),
                array(
                    'field' => 'tmp_lhr',
                    'label' => 'Tempat Lahir',
                    'rules' => 'required|max_length[100]',
                ),
                array(
                    'field' => 'tgl_lhr',
                    'label' => 'Tanggal Lahir',
                    'rules' => 'required|max_length[13]',
                ),
                array(
                    'field' => 'klmn',
                    'label' => 'Jenis Kelamin',
                    'rules' => 'required|max_length[25]',
                ),
                array(
                    'field' => 'almt',
                    'label' => 'Alamat',
                    'rules' => 'required',
                ),
                array(
                    'field' => 'poli_id',
                    'label' => 'Layanan Poli',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'poli_center_id',
                    'label' => 'Layanan Poli Center',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'poli_dept_id',
                    'label' => 'Layanan Poli Departemen',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'peg_id',
                    'label' => 'Dokter / Petugas Medis',
                    'rules' => 'required|integer|max_length[15]',
                ),
            );
        } else {
            $config = array(
                array(
                    'field' => 'nm',
                    'label' => 'Nama Lengkap Pasien',
                    'rules' => 'required|max_length[100]',
                ),
                array(
                    'field' => 'tmp_lhr',
                    'label' => 'Tempat Lahir',
                    'rules' => 'required|max_length[100]',
                ),
                array(
                    'field' => 'tgl_lhr',
                    'label' => 'Tanggal Lahir',
                    'rules' => 'required|max_length[13]',
                ),
                array(
                    'field' => 'almt',
                    'label' => 'Alamat',
                    'rules' => 'required',
                ),
                array(
                    'field' => 'klmn',
                    'label' => 'Jenis Kelamin',
                    'rules' => 'required|max_length[25]',
                ),
                array(
                    'field' => 'poli_id',
                    'label' => 'Layanan Poli',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'peg_id',
                    'label' => 'Dokter / Petugas Medis',
                    'rules' => 'required|integer|max_length[15]',
                ),
            );
        }
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run() == FALSE) {
            return $config;
        } else {
            return true;
        }
    }

    private function validate_lama($id, $stat, $array) {
        if (!empty($id) && !empty($stat)) {
            return true;
        }

        if (@$array['poli_id'] == "1") {
            // Jika poli yang dipilih adalah Mahasiswa 
            // maka bangsal wajib dipilih
            $config = array(
                array(
                    'field' => 'psn_id',
                    'label' => 'Nama Lengkap Pasien',
                    'rules' => 'required|max_length[100]',
                ),
                array(
                    'field' => 'poli_id',
                    'label' => 'Layanan Poli',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'bng_id',
                    'label' => 'Bangsal',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'peg_id',
                    'label' => 'Dokter / Petugas Medis',
                    'rules' => 'required|integer|max_length[15]',
                ),
            );
        } elseif (@$array['poli_id'] == "3") {
            // Jika poli yang dipilih adalah Spesialis 
            // maka Poli Center dan Poli Departemen wajib dipilih
            $config = array(
                array(
                    'field' => 'psn_id',
                    'label' => 'Nama Lengkap Pasien',
                    'rules' => 'required|max_length[100]',
                ),
                array(
                    'field' => 'poli_id',
                    'label' => 'Layanan Poli',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'poli_center_id',
                    'label' => 'Layanan Poli Center',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'poli_dept_id',
                    'label' => 'Layanan Poli Departemen',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'peg_id',
                    'label' => 'Dokter / Petugas Medis',
                    'rules' => 'required|integer|max_length[15]',
                ),
            );
        } else {
            $config = array(
                array(
                    'field' => 'psn_id',
                    'label' => 'Nama Lengkap Pasien',
                    'rules' => 'required|max_length[100]',
                ),
                array(
                    'field' => 'poli_id',
                    'label' => 'Layanan Poli',
                    'rules' => 'required|integer|max_length[15]',
                ),
                array(
                    'field' => 'peg_id',
                    'label' => 'Dokter / Petugas Medis',
                    'rules' => 'required|integer|max_length[15]',
                ),
            );
        }
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run() == FALSE) {
            return $config;
        } else {
            return true;
        }
    }

    private function validate_batal($id, $stat) {
        if (!empty($id) && !empty($stat)) {
            return true;
        }
        $config = array(
            array(
                'field' => 'ket_batal',
                'label' => 'Keterangan',
                'rules' => 'required|max_length[255]',
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run() == FALSE) {
            return $config;
        } else {
            return true;
        }
    }

}
