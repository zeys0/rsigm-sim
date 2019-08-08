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
 * Description of Rpt_his_radiologi
 *
 * @author adi
 */
class Rpt_his_radiologi extends MY_Controller {

    protected $data = '';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('rpt_his_radiologi/submit'),
            'add' => site_url('rpt_his_radiologi/add'),
            'edit' => site_url('rpt_his_radiologi/edit'),
            'reload' => site_url('rpt_his_radiologi'),
        );
        $this->load->model('rpt_his_radiologi_qry');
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
        if (!$id) {
            $this->index();
        } else {

            $this->data['header'] = $this->rpt_his_radiologi_qry->select_header($id);
            $this->data['detail'] = $this->rpt_his_radiologi_qry->select_detail($id);
            $this->load->view('form', $this->data, false);
        }
    }

    public function cetak_transaksi() {
        $id = $this->uri->segment(3);
        $this->data['header'] = $this->rpt_his_radiologi_qry->select_header($id);
        $this->data['detail'] = $this->rpt_his_radiologi_qry->select_detail($id);
        ini_set("memory_limit", "256M");
        ini_set('max_execution_time', 360000);
        set_time_limit(360000);
        $this->load->library('M_pdf');

        $pdf = $this->m_pdf->load();
        $pdf->SetTitle("Laporan Radiologi Per Pasien");
        $pdf->SetAuthor($this->apps->title);
        $pdf->SetCreator($this->apps->name);
        $pdf->SetSubject("Laporan Radiologi Per Pasien");
        $pdf->SetKeywords("Laporan Radiologi Per Pasien, RSIGM Sultan Agung, " . $this->apps->title);

        $pdf->SetHTMLFooter('
            <table width="100%">
                <tr>
                    <td width="60%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . $this->session->userdata('name') . '</small></i></td>
                    <td width="" style="text-align: right;"><i><small>Lembar {PAGENO} / Dari {nbpg}</small></i></td>
                </tr>
            </table>');

        $header = '<table width="100%" border="0" style="border-collapse: collapse">';
        $header .= '<tr>';
        $header .= '<td style="width:90px;">';
        $header .= '<img src="./assets/img/logo-lengkap.png" style="height: 80px;"/>';
        $header .= '</td>';
        $header .= '<td style="text-align: left;word-wrap: break-word;vertical-align: top;">';
        $header .= '<span style="font-size: 20px;font-weight: bold;">' . $this->apps->companyname . '</span><br>';
        $header .= '<span style="font-size: 14px;">' . $this->apps->companyaddr . '</span><br>';
        $header .= '<span style="font-size: 12px;">' . $this->apps->companyinfo . '</span>';
        $header .= '</td>';
        $header .= '<td style="text-align: right;vertical-align: top;">';
        $header .= '<span style="font-size: 16px;font-weight: bold;"></span><br>';
        $header .= '</td>';
        $header .= '</tr>';
        $header .= '</table>';
        $header .= '<hr>';
        $pdf->SetHTMLHeader($header);
        
        $pdf->AddPage('P', '', '', '', '', 5, 5, 35, 5, 5, 0, '', '', '', '', '', '', '', '', '', 'Legal');
        $rpt = $this->load->view('detail_radiologi_pasien', $this->data, true);
        $pdf->WriteHTML($rpt);
        $pdfFilePath = "laporan_radiologi_pasien.pdf";
        $pdf->Output('./files/' . $pdfFilePath, "I");
    }

    public function json_dgview() {
        $tgl_trn_awal = $this->input->post('tgl_trn_awal');
        $tgl_trn_akhir = $this->input->post('tgl_trn_akhir');
        if (!$tgl_trn_awal && !$tgl_trn_akhir) {
            $tgl_trn_awal = date('Y-m-d');
            $tgl_trn_akhir = date('Y-m-d');
        }

        $columns = array('id'
            , 'kd_tran'
            , 'kd_psn'
            , 'nm_psn'
            , 'nm_dpjp'
            , 'nm_radiografis'
            , 'diag_ket'
            , 'rujukan_ket'
            , 'hasil_ket'
            , 'tgl_add'
            , 'tgl_update'
            , 'stat');
        $table = "(SELECT trn_rujukan.id, 
                        trn_rujukan.kd AS kd_tran,
                        m_psn.kd AS kd_psn,
                        m_psn.nm AS nm_psn,
                        m_peg.nm AS nm_dpjp,
                        m_radiografis.nm AS nm_radiografis,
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
                    LEFT JOIN rs.trn_rujukan_radiologi ON trn_rujukan_radiologi.rujukan_id = trn_rujukan.id
                    LEFT JOIN rs.m_radiografis ON m_radiografis.id = trn_rujukan_radiologi.radiografis_id
                    WHERE trn_rujukan.poli_tuju_id = '8'
                    AND trn_rujukan.stat = '2'
                    UNION ALL
                    SELECT trn_rujukan.id, 
                    trn_rujukan.kd AS kd_tran,
                    m_psn_luar.kd AS kd_psn,
                    m_psn_luar.nm AS nm_psn,
                    trn_rujukan.nm_instansi || ' - ' || trn_rujukan.nm_pengirim AS nm_dpjp,
                    m_radiografis.nm AS nm_radiografis,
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
                    LEFT JOIN rs.trn_rujukan_radiologi ON trn_rujukan_radiologi.rujukan_id = trn_rujukan.id
                    LEFT JOIN rs.m_radiografis ON m_radiografis.id = trn_rujukan_radiologi.radiografis_id
                    WHERE trn_rujukan.poli_tuju_id = '8'
                    AND (trn_rujukan.stat = '2')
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
                    WHERE trn_rujukan_radiologi.rujukan_id = '" . intval($id) . "') AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function submit_radiologi() {
        $res = $this->rpt_his_radiologi_qry->submit_radiologi();
        echo $res;
    }

    public function submit() {
        $res = $this->rpt_his_radiologi_qry->submit();
        echo $res;
    }

}
