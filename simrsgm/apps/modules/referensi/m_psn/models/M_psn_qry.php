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
 * Description of M_psn_qry
 *
 * @author adi
 */
class M_psn_qry extends CI_Model {

    //put your code here
    protected $res = "";
    protected $delete = "";
    protected $state = "";

    public function __construct() {
        parent::__construct();
    }

    public function ref_m_kel_psn() {
        $this->db->where("s_aktif", "1");
        $this->db->order_by('urut', 'ASC');
        $query = $this->db->get('rs.m_kel_psn');
        return $query->result_array();
    }

    public function ref_pend() {
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get('rs.ref_pend');
        return $query->result_array();
    }

    public function m_gol_drh() {
        $this->db->order_by('urut', 'ASC');
        $query = $this->db->get('rs.m_gol_drh');
        return $query->result_array();
    }

    public function ref_stat_nkh() {
        $this->db->order_by('urut', 'ASC');
        $query = $this->db->get('rs.ref_stat_nkh');
        return $query->result_array();
    }

    public function ref_kerja() {
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get('rs.ref_kerja');
        return $query->result_array();
    }

    public function ref_askes() {
        $this->db->order_by('urut', 'ASC');
        $query = $this->db->get('rs.ref_askes');
        return $query->result_array();
    }

    public function select_data($param) {
        $this->db->where('id', $param);
        $query = $this->db->get('rs.m_psn');
        return $query->result_array();
    }

    public function submit() {
        try {
            $array = $this->input->post();
            if (empty($array['id'])) {
                if ($this->rbac->module_access('add') === false) {
                    throw new Exception('Anda tidak berhak menambah data');
                }
                unset($array['id']);
                throw new Exception("Input data pasien baru tidak tersedia");
            } 
            elseif (!empty($array['id']) && empty($array['stat'])) {
                if ($this->rbac->module_access('edit') === false) {
                    throw new Exception('Anda tidak berhak mengedit data');
                }
                $array['tgl_lhr'] = $this->apps->dateMask($array['tgl_lhr']);
                $pasien = array(
                    'nm' => strtoupper($array['nm']),
                    'kel_psn_id' => $array['kel_psn_id'],
                    'psn_gol_id' => $array['psn_gol_id'],
                    'is_yayasan' => (isset($array['is_yayasan'])) ? $array['is_yayasan'] : false,
                    'is_yayasan_kel' => (isset($array['is_yayasan_kel'])) ? $array['is_yayasan_kel'] : false,
                    'jabatan' => (isset($array['jabatan'])) ? $array['jabatan'] : '',
                    'jn_idn' => $array['jn_idn'],
                    'no_idn' => $array['no_idn'],
                    'klmn' => $array['klmn'],
                    'tmp_lhr' => strtoupper($array['tmp_lhr']),
                    'tgl_lhr' => $array['tgl_lhr'],
                    'stat_nkh' => $array['stat_nkh'],
                    'agama' => $array['agama'],
                    'gol_drh' => $array['gol_drh'],
                    'pend' => $array['pend'],
                    'stat_wn' => $array['stat_wn'],
                    'almt' => strtoupper($array['almt']),
                    'id_prov' => @$array['id_prov'],
                    'id_kab' => @$array['id_kab'],
                    'id_kec' => @$array['id_kec'],
                    'id_kel' => @$array['id_kel'],
                    'ngr' => strtoupper($array['ngr']),
                    'kdps' => $array['kdps'],
                    'telp' => $array['telp'],
                    'kerja' => $array['kerja'],
                    'pj_stat' => $array['pj_stat'],
                    'pj_lain' => strtoupper($array['pj_lain']),
                    'pj_nm' => strtoupper($array['pj_nm']),
                    'pj_almt' => strtoupper($array['pj_almt']),
                    'pj_telp' => $array['pj_telp'],
                    'pj_kerja' => $array['pj_kerja'],
                    'user_id' => $this->session->userdata('userid'),
                );
                $pasien['id'] = $array['id'];
                $this->db->where("id", $array['id']);
                $this->db->update('rs.m_psn', $pasien);
                $stat_rsgm = $this->submit_edit_rsgm($pasien);
                if (!$stat_rsgm) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Diupdate";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && ($array['stat'] == "delete")) {
                if ($this->rbac->module_access('del') === false) {
                    throw new Exception('Anda tidak berhak menghapus data');
                }
                $this->db->where('id', $array['id']);
                $resl = $this->db->delete('rs.m_psn');
                if (!$resl) {
                    $err = $this->db->error();
                    throw new Exception(" Kesalahan : " . $this->apps->err_code($err['message']));
                } else {
                    $this->title = "Berhasil";
                    $this->msg = "Data Berhasil Dihapus";
                    $this->state = "1";
                }
            } elseif (!empty($array['id']) && ($array['stat'] == "deleteall")) {
                if ($this->rbac->module_access('del') === false) {
                    throw new Exception('Anda tidak berhak menghapus data');
                }
                $this->db->trans_begin();
                foreach ($array['id'] as $value) {
                    $this->db->where('id', $value);
                    $resl = $this->db->delete('rs.m_psn');
                    if (!$resl) {
                        $this->db->trans_rollback();
                        $err = $this->db->error();
                        throw new Exception($this->apps->err_code($err['message']));
                    }
                }
                $this->db->trans_commit();
                $this->title = "Berhasil";
                $this->msg = "Data Berhasil Dihapus";
                $this->state = "1";
            } else {
                $this->title = "Kesalahan";
                $this->msg = "Variabel Tidak Sesuai";
                $this->state = "0";
            }
        } catch (Exception $e) {
            $this->title = "Kesalahan";
            $this->msg = $e->getMessage();
            $this->state = "0";
        }

        $arr = array(
            'title' => $this->title,
            'msg' => $this->msg,
            'state' => $this->state,
            'csrf_return' => $this->security->get_csrf_hash(),
        );
        return json_encode($arr);
    }

    private function submit_edit_rsgm($array) {
        // Menambah data pasien pada sistem lama
        $kota = $this->db->get_where("rs.ref_id_kab", array("id_kab" => $array['id_kab']))->row();
        $provinsi = $this->db->get_where("rs.ref_id_prov", array("id_prov" => $array['id_prov']))->row();

        $data = array(
            "nama" => $array['nm']
            , "identitas" => $array['jn_idn']
            , "identitas_nomor" => $array['no_idn']
            , "idkelompok" => $array['kel_psn_id']
            , "tempat_lahir" => $array['tmp_lhr']
            , "tanggal_lahir" => $array['tgl_lhr']
            , "jenis_kelamin" => $array['klmn']
            , "pendidikan" => $array['pend']
            , "pekerjaan" => $array['kerja']
            , "agama" => $array['agama']
            , "warganegara" => $array['stat_wn']
            , "status_pernikahan" => $array['stat_nkh']
            , "goldarah" => $array['gol_drh']
            , "penanggungjawab_status" => $array['pj_stat']
            , "penanggungjawab_nama" => $array['pj_nm']
            , "penanggungjawab_alamat" => $array['pj_almt']
            , "penanggungjawab_kerja" => $array['pj_kerja']
            , "alamat" => $array['almt']
            , "kota" => @$kota->nama
            , "provinsi" => @$provinsi->nama
            , "negara" => $array['ngr']
            , "kodepos" => $array['kdps']
            , "telp" => $array['telp']
        );

        $dbrsgm = $this->load->database("rsgm", true);
        $dbrsgm->where("idpasien", $array['id']);
        $query = $dbrsgm->update("default_pasien", $data);
        $this->load->database("rsgm", false);
        if ($query) {
            return true;
        } else {
            return false;
        }
    }

}
