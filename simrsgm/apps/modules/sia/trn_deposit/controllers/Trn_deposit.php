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
 * Description of Trn_deposit
 *
 * @author adi
 */
class Trn_deposit extends MY_Controller {

    protected $data = '';
    protected $val = '';
    protected $opt_group_id = array();

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('trn_deposit/submit'),
            'form' => site_url('trn_deposit/form'),
            'reload' => site_url('trn_deposit'),
        );
        $this->load->model('trn_deposit_qry');
    }

    public function index() {
        $this->load->view('index', $this->data, false);
    }

    public function form() {
        $id = $this->input->get('id');
        $this->_init_edit($id);
        echo $this->load->view('form', $this->data, false);
    }

    public function edit_data() {
        $res = $this->trn_deposit_qry->edit_data();
        echo json_encode($res);
    }
    
    public function json_dgview() {
        $columns = array(  'tgl_trn','kd', 'nm', 'debet', 'kredit', 'saldo','id',);
        $table = "( SELECT m_peg.id, 
                            m_peg.kd, 
                            m_peg.nm,
                            deposit.tgl_trn,
                            deposit.debet,
                            deposit.kredit,
                            deposit.saldo
                    FROM rs.m_peg
                    LEFT JOIN (
                        SELECT peg_id, 
                            MAX(tgl_trn) AS tgl_trn, 
                            SUM(debet) AS debet, 
                            SUM(kredit) AS kredit, 
                            SUM(debet) - SUM(kredit) AS saldo 
                        FROM sia.trn_deposit_log 
                        WHERE trn_deposit_log.s_aktif = '1'
                        GROUP BY peg_id
                    ) AS deposit ON deposit.peg_id = m_peg.id
                    JOIN rbac.users ON users.id = m_peg.id
                    JOIN rbac.users_groups ON users_groups.user_id = users.id
                    WHERE users_groups.group_id = 3
                    AND m_peg.del = 'f'
                    ORDER BY m_peg.kd ) AS saldo";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function json_dgview_detail() {
        $peg_id = $this->input->post('peg_id');
        $columns = array('tgl_trn', 'ref_kd', 'ket', 'debet', 'kredit', 'saldo','id','stat_peg');
        $table = "( 
                    SELECT trn_deposit_log.id
                            , trn_deposit_log.peg_id
                            , trn_deposit_log.tgl_trn
                            , trn_deposit_log.ket
                            , trn_deposit_log.debet
                            , trn_deposit_log.kredit
                            , trn_deposit_log.saldo
                            , trn_deposit_log.ref_kd
                            , trn_deposit_log.s_aktif
                            , trn_deposit_log.tgl_ref
                            , CASE 
                                WHEN log_after.peg_id IS NULL 
                                THEN 0 ELSE 1 
                              END AS stat_peg
                      FROM sia.trn_deposit_log
                    LEFT JOIN (SELECT peg_id,MAX(tgl_trn) AS tgl_trn FROM sia.trn_deposit_log GROUP BY peg_id) AS log_after
                    ON log_after.peg_id = trn_deposit_log.peg_id 
                    AND log_after.tgl_trn > trn_deposit_log.tgl_trn 
                    WHERE trn_deposit_log.peg_id = '".intval($peg_id)."'
                        AND trn_deposit_log.s_aktif = '1'
                        ORDER BY trn_deposit_log.tgl_trn ASC
                    ) AS saldo";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function hapus_data() {
        $res = $this->trn_deposit_qry->submit();
        echo $res;
    }


    public function submit() {
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');

        if ($this->validate($id, $stat) == TRUE) {
            $res = $this->trn_deposit_qry->submit();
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

    public function cetak_bukti_bayar($id) {
        $this->data['header'] = $this->trn_deposit_qry->select_bukti_bayar($id);
        ini_set("memory_limit", "256M");
        ini_set('max_execution_time', 360000);
        set_time_limit(360000);
        $this->load->library('M_pdf');

        $pdf = $this->m_pdf->load();
        $pdf->SetTitle("Bukti Bayar Deposit Mahasiswa");
        $pdf->SetAuthor($this->apps->title);
        $pdf->SetCreator($this->apps->name);
        $pdf->SetSubject("Bukti Bayar Deposit Mahasiswa");
        $pdf->SetKeywords("Bukti Bayar Deposit Mahasiswa, RSIGM Sultan Agung, " . $this->apps->title);

        $pdfFilePath = "bukti_bayar.pdf";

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
//        $header .= '<span style="font-size: 16px;font-weight: bold;"><u>' . $this->data['header']->nm_bank . '</u></span><br>';
        $header .= '</td>';
        $header .= '</tr>';
        $header .= '</table>';
        $header .= '<hr>';
        $pdf->SetHTMLHeader($header);
        $pdf->AddPage('P', '', '', '', '', 5, 5, 35, 5, 5, 0, '', '', '', '', '', '', '', '', '', "A4"); //[250, 150]
        $rpt = $this->load->view('bukti_bayar', $this->data, true);
        $pdf->WriteHTML($rpt);

        $pdf->Output('./files/' . $pdfFilePath, "I");
    }

    private function _init_edit($id = null) {
        if (!$id) {
            $id = $this->uri->segment(3);
        }
        $this->_check_id($id);
        $this->data['form'] = array(
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => '',
                'class' => 'form-control form-control-sm ',
            ),
            'peg_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'peg_id',
                'name' => 'peg_id',
                'value' => $this->val[0]['id'],
                'class' => 'form-control form-control-sm ',
            ),
            'kd' => array(
                'placeholder' => 'Kode Transaksi (Otomatis)',
                'id' => 'kd',
                'name' => 'kd',
                'value' => '',
                'class' => 'form-control form-control-sm ',
                'autocomplete' => 'off',
                'readonly' => '',
            ),
            'ket' => array(
                'placeholder' => 'Keterangan',
                'id' => 'ket',
                'name' => 'ket',
                'value' => '',
                'class' => 'form-control form-control-sm ',
                'autocomplete' => 'off',
                'style' => 'resize: vertical;min-height: 100px;height: 100px;'
            ),
            'item_kd' => array(
                'attr' => array(
                    'id' => 'item_kd',
                    'class' => 'form-control form-control-sm ',
                ),
                'data' => array(
                    'DEP' => "Deposit Mahasiswa"
                ),
                'value' => set_value('item_kd'),
                'name' => 'item_kd',
            ),
            'sub_ttl' => array(
                'placeholder' => 'Subtotal',
                'id' => 'sub_ttl',
                'name' => 'sub_ttl',
                'value' => '',
                'class' => 'form-control form-control-sm money',
                'autocomplete' => 'off',
            ),
        );
    }

    private function _check_id($id) {
        if (empty($id)) {
            return false;
        }

        $this->val = $this->trn_deposit_qry->select_data($id);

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
                'field' => 'peg_id',
                'label' => 'ID Mahasiswa',
                'rules' => 'required|max_length[100]',
            ),
            array(
                'field' => 'ket',
                'label' => 'Keterangan',
                'rules' => 'required|max_length[255]',
            ),
            array(
                'field' => 'item_kd',
                'label' => 'Item Pembayaran',
                'rules' => 'required',
            ),
            array(
                'field' => 'sub_ttl',
                'label' => 'Jumlah',
                'rules' => 'required|integer',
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
