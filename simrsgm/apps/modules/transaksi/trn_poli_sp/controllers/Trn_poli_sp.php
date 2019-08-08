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
 * Description of Trn_poli_sp
 *
 * @author adi
 */
class Trn_poli_sp extends MY_Controller {

    protected $data = '';
    protected $val = '';

    public function __construct() {
        parent::__construct();
        $this->data = array(
            'msg_main' => $this->msg_main,
            'msg_detail' => $this->msg_detail,
            'submit' => site_url('trn_poli_sp/submit'),
            'show_odontogram_awal' => site_url('trn_poli_sp/show_odontogram_awal'),
            'show_form' => site_url('trn_poli_sp/show_form'),
            'show_resep' => site_url('trn_poli_sp/show_resep'),
            'show_rujukan' => site_url('trn_poli_sp/show_rujukan'),
            'reload' => site_url('trn_poli_sp'),
        );
        $this->load->model('trn_poli_sp_qry');
        $adl = $this->trn_poli_sp_qry->get_ref_adl();
        $this->data['adl'][''] = '-- Pilih ADL --';
        foreach ($adl as $value) {
            $this->data['adl'][$value['nm']] = $value['nm'];
        }

        $resiko_jatuh = $this->trn_poli_sp_qry->get_ref_res_jatuh();
        $this->data['resiko_jatuh'][''] = '-- Pilih Resiko Jatuh --';
        foreach ($resiko_jatuh as $value) {
            $this->data['resiko_jatuh'][$value['nm']] = $value['nm'];
        }

        $nm_nyeri = $this->trn_poli_sp_qry->get_ref_nyeri();
        $skala_nyeri = $this->trn_poli_sp_qry->get_ref_skala_nyeri();
        foreach ($nm_nyeri as $head) {
            $arr_skala_nyeri = array();
            foreach ($skala_nyeri as $detail) {
                if ($head['nm'] === $detail['nm']) {
                    $arr_detail = array(
                        $detail['skala'] => $detail['skala'],
                    );
                    $arr_skala_nyeri += $arr_detail;
                    $this->data['skala_nyeri'][$head['nm']] = $arr_skala_nyeri;
                }
            }
        }

        $pengkajian_nutrisi = $this->trn_poli_sp_qry->get_ref_p_nutrisi();
        $this->data['pengkajian_nutrisi'][''] = '-- Pilih Pengkajian Nutrisi --';
        foreach ($pengkajian_nutrisi as $value) {
            $this->data['pengkajian_nutrisi'][$value['kd']] = $value['nm'];
        }

        $this->data['edukasi'] = $this->trn_poli_sp_qry->get_ref_edukasi();
        
        $this->data['elemen_gigi'][""] = "-- Pilih Elemen Gigi --";
        $this->data['elemen_gigi']["ALL"] = "Semua";
        $no_elemen = array(19, 20, 29, 30, 39, 40, 49, 50, 56, 57, 58, 59, 60, 66, 67, 68, 69, 70, 76, 77, 78, 79, 80,);
        for($i=11;$i<=85;$i++){
            if(!in_array($i, $no_elemen)){
                $this->data['elemen_gigi'][$i] = $i;
            }
        }
    }

    public function index() {
        $this->_init_add();
        $this->load->view('index', $this->data, false);
    }
    
    // Begin Tindakan Pasien
    public function show_form() {
        $id = $this->input->get('id');
        if ($id) {
            $this->_init_add($id);
            $this->data['psn'] = $this->trn_poli_sp_qry->select_detail_pasien($id);
            echo $this->load->view('form_pasien_detail', $this->data, false);
        } else {
            echo "<h1>ID Pasien tidak ditemukan!</h1>";
        }
    }

    public function get_ref_perawat() {
        $res = $this->trn_poli_sp_qry->get_ref_perawat();
        echo $res;
    }

    public function get_trn_odon_tindak() {
        $data = $this->trn_poli_sp_qry->get_trn_odon_tindak();
        if ($data) {
            $res = array(
                'state' => "1",
                'data' => $data,
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        } else {
            $res = array(
                'state' => "0",
                'data' => null,
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        }
        echo json_encode($res);
    }

    public function get_table_odon_tindak() {
        $data = $this->trn_poli_sp_qry->get_table_odon_tindak();
        if ($data) {
            $res = array(
                'state' => "1",
                'data' => $data,
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        } else {
            $res = array(
                'state' => "0",
                'data' => null,
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        }
        echo json_encode($res);
    }

    public function json_dgview() {
        $tgl_trn_awal = $this->input->post('tgl_trn_awal');
        $tgl_trn_akhir = $this->input->post('tgl_trn_akhir');
        if (!$tgl_trn_awal && !$tgl_trn_akhir) {
            $tgl_trn_awal = date('Y-m-d');
            $tgl_trn_akhir = date('Y-m-d');
        }
        $columns = array('id', 'kd_tran', 'kd_psn', 'nm_psn', 'tgl_trn', 'nm_poli', 'nm_poli_center'
            , 'nm_poli_dept', 'nm_bng'
            , 'nm_peg', 'ket_stat', 'ket_batal', 'stat','s_aktif_keu',);
        $table = "(select 
                        trn_daftar.kd as kd_tran
                        , trn_daftar.id
                        , m_psn.kd as kd_psn
                        , m_psn.nm as nm_psn
                        , m_poli.nm as nm_poli
                        , ref_askes.nm as nm_askes
                        , trn_daftar.tgl_trn
                        , m_peg.nm as nm_peg
                        , CASE 
                            WHEN trn_daftar.stat = '1' THEN 'Menunggu'
                            WHEN trn_daftar.stat = '2' THEN 'Sedang Ditangani'
                            WHEN trn_daftar.stat = '3' THEN 'Selesai'
                            WHEN trn_daftar.stat = '99' THEN 'Dibatalkan'
                            END AS ket_stat
                        , trn_daftar.stat
                        , trn_daftar.ket_batal
                        , m_poli_center.nm as nm_poli_center
                        , m_poli_dept.nm as nm_poli_dept
                        , m_bng.nm as nm_bng
                        , CASE WHEN trn_keu_hd.s_aktif = 1 THEN 1 ELSE 0 END AS s_aktif_keu
                    from rs.trn_daftar
                    join rs.m_poli on m_poli.id = trn_daftar.poli_id
                    join rs.m_poli_center on m_poli_center.id = trn_daftar.poli_center_id
                    join rs.m_poli_dept on m_poli_dept.id = trn_daftar.poli_dept_id
                    left join rs.m_bng on m_bng.id = trn_daftar.bng_id
                    join rs.m_psn on trn_daftar.psn_id = m_psn.id
                    join rs.ref_askes on trn_daftar.askes_id = ref_askes.id
                    join rs.m_peg on m_peg.id = trn_daftar.peg_id
                    left join rs.trn_keu_hd on trn_keu_hd.ref_kd = trn_daftar.kd
                    WHERE trn_daftar.stat IN (1,2,3)
                    AND (to_char(trn_daftar.tgl_trn,'YYYY-MM-DD') BETWEEN '"
                . $this->apps->dateconvert($tgl_trn_awal)
                . "' AND '"
                . $this->apps->dateconvert($tgl_trn_akhir)
                . "')
                    ) AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function json_odon_tindak() {
        $psn_id = $this->input->post('psn_id');
        $id = $this->input->post('id');
        $columns = array('urut',
            'elemen_gigi',
            'nm_sisi_gigi',
            'nm_diag',
            'nm_trp_gigi',
            'sisi_gigi',
            'diag_id',
            'trp_gigi_id',
            'tgl_trn',
            'user_id',
            'posisi',
            'x',
            'y',
            'psn_id',
            'id');
        $table = "(select
                        row_number() OVER () as urut,
                        trn_odon_tindak.rm_psn_id,
                        trn_odon_tindak.id,
                        trn_odon_tindak.psn_id,
                        trn_odon_tindak.elemen_gigi,
                        trn_odon_tindak.sisi_gigi,
                        trn_odon_tindak.diag_id,
                        trn_odon_tindak.trp_gigi_id,
                        trn_odon_tindak.tgl_trn,
                        trn_odon_tindak.user_id,
                        trn_odon_tindak.posisi,
                        trn_odon_tindak.x,
                        trn_odon_tindak.y,
                        m_diag.nm as nm_diag,
                        m_trp_gigi.nm as nm_trp_gigi,
                        m_sisi_gigi.nm as nm_sisi_gigi
                    from
                        rs.trn_odon_tindak
                    join rs.m_diag on m_diag.id = trn_odon_tindak.diag_id
                    join rs.m_trp_gigi on m_trp_gigi.id = trn_odon_tindak.trp_gigi_id
                    join rs.m_sisi_gigi on m_sisi_gigi.id = trn_odon_tindak.sisi_gigi
                    where trn_odon_tindak.psn_id = '" . intval($psn_id) . "'
                        AND trn_odon_tindak.rm_psn_id = '" . intval($id) . "'
                    ) AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function submit() {
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        $array = $this->input->post();

        if ($this->validate($id, $stat, $array) === TRUE) {
            $res = $this->trn_poli_sp_qry->submit();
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

    public function submit_selesai_tindakan() {
        $res = $this->trn_poli_sp_qry->submit_selesai_tindakan();
        echo $res;
    }

    private function _init_add($id = null) {
        if (!$id) {
            $id = $this->input->get('id');
        }

        $this->_check_id($id);
        $this->data['val'] = @$this->val[0];
        $tindakan = $this->trn_poli_sp_qry->select_tindakan(@$this->val[0]['daftar_id']);
        $this->data['tindakan'] = $tindakan;
//        var_dump(@$this->val[0]['daftar_id']);
        $this->data['form'] = array(
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => @$tindakan['id'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'daftar_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'daftar_id',
                'name' => 'daftar_id',
                'value' => @$this->val[0]['daftar_id'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'psn_id' => array(
                'type' => 'hidden',
                'placeholder' => 'Pasien ID',
                'id' => 'psn_id',
                'name' => 'psn_id',
                'value' => @$this->val[0]['psn_id'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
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
            'oa_sisi_gigi' => array(
                'attr' => array(
                    'id' => 'oa_sisi_gigi',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('oa_sisi_gigi'),
                'name' => 'oa_sisi_gigi',
                'placeholder' => 'Pilih Sisi Gigi',
            ),
            'oa_diag_id' => array(
                'attr' => array(
                    'id' => 'oa_diag_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('oa_diag_id'),
                'name' => 'oa_diag_id',
                'placeholder' => 'Pilih Diagnosis',
            ),
            'oa_trp_gigi_id' => array(
                'attr' => array(
                    'id' => 'oa_trp_gigi_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('oa_trp_gigi_id'),
                'name' => 'oa_trp_gigi_id',
                'placeholder' => 'Pilih Terapi',
            ),
            // Odontogram awal end
            // DPJP Start
            'tinggi_badan' => array(
                'placeholder' => 'Tinggi Badan',
                'id' => 'tinggi_badan',
                'name' => 'tinggi_badan',
                'value' => @$tindakan['tinggi_badan'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'berat_badan' => array(
                'placeholder' => 'Berat Badan',
                'id' => 'berat_badan',
                'name' => 'berat_badan',
                'value' => @$tindakan['berat_badan'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'darah_sistolik' => array(
                'placeholder' => 'mm',
                'id' => 'darah_sistolik',
                'name' => 'darah_sistolik',
                'value' => @$tindakan['darah_sistolik'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'darah_diastolik' => array(
                'placeholder' => 'hg',
                'id' => 'darah_diastolik',
                'name' => 'darah_diastolik',
                'value' => @$tindakan['darah_diastolik'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'tipe_tekanan_darah' => array(
                'attr' => array(
                    'id' => 'tipe_tekanan_darah',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(
                    '' => 'Tipe Tekanan Darah',
                    'Hypertensi' => 'Hypertensi',
                    'Hypotensi' => 'Hypotensi',
                    'Normal' => 'Normal',
                ),
                'value' => @$tindakan['tipe_tekanan_darah'],
                'name' => 'tipe_tekanan_darah',
                'placeholder' => 'Pilih Tipe Tekanan Darah',
            ),
            'vs_nadi' => array(
                'placeholder' => 'Nadi',
                'id' => 'vs_nadi',
                'name' => 'vs_nadi',
                'value' => @$tindakan['vs_nadi'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'vs_temperature' => array(
                'placeholder' => 'Temperature',
                'id' => 'vs_temperature',
                'name' => 'vs_temperature',
                'value' => @$tindakan['vs_temperature'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'vs_respiration' => array(
                'placeholder' => 'Respiration rate',
                'id' => 'vs_respiration',
                'name' => 'vs_respiration',
                'value' => @$tindakan['vs_respiration'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'alat_bantu_ya' => array(
                'placeholder' => 'Ya',
                'id' => 'alat_bantu_ya',
                'name' => 'alat_bantu',
                'value' => 'Ya',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'alat_bantu_tidak' => array(
                'placeholder' => 'Tidak',
                'id' => 'alat_bantu_ya',
                'name' => 'alat_bantu',
                'value' => 'Tidak',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'adl' => array(
                'attr' => array(
                    'id' => 'adl',
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['adl'],
                'value' => @$tindakan['adl'],
                'name' => 'adl',
                'placeholder' => 'ADL',
            ),
            'resiko_jatuh' => array(
                'attr' => array(
                    'id' => 'resiko_jatuh',
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['resiko_jatuh'],
                'value' => @$tindakan['resiko_jatuh'],
                'name' => 'resiko_jatuh',
                'placeholder' => 'Pilih Resiko Jatuh',
            ),
            'skala_nyeri' => array(
                'attr' => array(
                    'id' => 'skala_nyeri',
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['skala_nyeri'],
                'value' => @$tindakan['skala_nyeri'],
                'name' => 'skala_nyeri',
                'placeholder' => 'Pilih Skala Nyeri [0-10]',
            ),
            'pengkajian_nutrisi' => array(
                'attr' => array(
                    'id' => 'pengkajian_nutrisi',
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ),
                'data' => $this->data['pengkajian_nutrisi'],
                'value' => @$tindakan['pengkajian_nutrisi'],
                'name' => 'pengkajian_nutrisi',
                'placeholder' => 'Pengkajian Nutrisi',
            ),
            'riwayat_alergi_ya' => array(
                'placeholder' => 'Ya',
                'id' => 'riwayat_alergi_ya',
                'name' => 'riwayat_alergi',
                'value' => '1',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'riwayat_alergi_tidak' => array(
                'placeholder' => 'Tidak',
                'id' => 'riwayat_alergi_tidak',
                'name' => 'riwayat_alergi',
                'value' => '0',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'ket_riwayat_alergi' => array(
                'placeholder' => 'Keterangan Riwayat Alergi ',
                'id' => 'ket_riwayat_alergi',
                'name' => 'ket_riwayat_alergi',
                'value' => @$tindakan['ket_riwayat_alergi'],
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical;height: 100px;min-height: 100px;',
                'autocomplete' => 'off',
            ),
            'hambatan_komunikasi_ya' => array(
                'placeholder' => 'Ya',
                'id' => 'hambatan_komunikasi_ya',
                'name' => 'hambatan_komunikasi',
                'value' => '1',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'hambatan_komunikasi_tidak' => array(
                'placeholder' => 'Tidak',
                'id' => 'hambatan_komunikasi_tidak',
                'name' => 'hambatan_komunikasi',
                'value' => '0',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'id_perawat' => array(
                'attr' => array(
                    'id' => 'id_perawat',
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('id_perawat'),
                'name' => 'id_perawat',
                'placeholder' => 'Pilih Perawat',
            ),
            // Pengkajian Medis
            'keluhan_utama' => array(
                'placeholder' => 'Keluhan Utama',
                'id' => 'keluhan_utama',
                'name' => 'keluhan_utama',
                'value' => @$tindakan['keluhan_utama'],
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical;height: 100px;min-height: 100px',
                'autocomplete' => 'off',
            ),
            'anamnesa' => array(
                'placeholder' => 'Anamnesa',
                'id' => 'anamnesa',
                'name' => 'anamnesa',
                'value' => @$tindakan['anamnesa'],
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical;height: 100px;min-height: 100px',
                'autocomplete' => 'off',
            ),
            'pemeriksaan_objektif' => array(
                'placeholder' => 'Pemeriksaan Objektif',
                'id' => 'pemeriksaan_objektif',
                'name' => 'pemeriksaan_objektif',
                'value' => @$tindakan['pemeriksaan_objektif'],
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical;height: 100px;min-height: 100px',
                'autocomplete' => 'off',
            ),
            'pemeriksaan_penunjang' => array(
                'placeholder' => 'Pemeriksaan Penunjang',
                'id' => 'pemeriksaan_penunjang',
                'name' => 'pemeriksaan_penunjang',
                'value' => @$tindakan['pemeriksaan_penunjang'],
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical;height: 100px;min-height: 100px',
                'autocomplete' => 'off',
            ),
            'diagnosis_utama' => array(
                'attr' => array(
                    'id' => 'diagnosis_utama',
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('diagnosis_utama'),
                'name' => 'diagnosis_utama',
                'placeholder' => 'Pilih Diagnosis Utama',
            ),
            'diagnosis_penyerta' => array(
                'attr' => array(
                    'id' => 'diagnosis_penyerta',
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('diagnosis_penyerta'),
                'name' => 'diagnosis_penyerta',
                'placeholder' => 'Pilih Diagnosis Penyerta / Tambahan / Banding',
            ),
            'terapi' => array(
                'placeholder' => 'Terapi',
                'id' => 'terapi',
                'name' => 'terapi',
                'value' => @$tindakan['terapi'],
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical;height: 100px;min-height: 100px',
                'autocomplete' => 'off',
            ),
            'anjuran' => array(
                'placeholder' => 'Anjuran',
                'id' => 'anjuran',
                'name' => 'anjuran',
                'value' => @$tindakan['anjuran'],
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical;height: 100px;min-height: 100px',
                'autocomplete' => 'off',
            ),
            'tindakan' => array(
                'placeholder' => 'Tindakan',
                'id' => 'tindakan',
                'name' => 'tindakan',
                'value' => @$tindakan['tindakan'],
                'class' => 'form-control form-control-sm',
                'style' => 'resize: vertical;height: 100px;min-height: 100px',
                'autocomplete' => 'off',
            ),
            'id_dpjp' => array(
                'attr' => array(
                    'id' => 'id_dpjp',
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('id_dpjp'),
                'name' => 'id_dpjp',
                'placeholder' => 'Pilih Dokter Penanggung Jawab Pasien',
            ),
                // DPJP End
        );
    }

    private function _check_id($id) {
        if (empty($id)) {
            return false;
        }

        $this->val = $this->trn_poli_sp_qry->select_data($id);

        if (empty($this->val)) {
            return false;
        }
    }

    private function validate($id, $stat) {
        if (!empty($id) && !empty($stat)) {
            return true;
        }
        if ($this->session->userdata('groupid') > "2") {
            // Mahasiswa
            $config = array(
//                array(
//                    'field' => 'tinggi_badan',
//                    'label' => 'Tinggi Badan',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'berat_badan',
//                    'label' => 'Berat Badan',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'darah_sistolik',
//                    'label' => 'Tekanan Sistolik / mm',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'darah_diastolik',
//                    'label' => 'Tekanan Diastolik / hg',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'tipe_tekanan_darah',
//                    'label' => 'Tipe Tekanan Darah',
//                    'rules' => 'required|max_length[25]',
//                ),
//                array(
//                    'field' => 'vs_nadi',
//                    'label' => 'Denyut Nadi',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'vs_temperature',
//                    'label' => 'Temperature',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'vs_respiration',
//                    'label' => 'Respiration Rate',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'alat_bantu',
//                    'label' => 'Penggunaan Alat Bantu',
//                    'rules' => 'required|max_length[15]',
//                ),
//                array(
//                    'field' => 'resiko_jatuh',
//                    'label' => 'Resiko Jatuh',
//                    'rules' => 'required|max_length[25]',
//                ),
//                array(
//                    'field' => 'adl',
//                    'label' => 'ADL',
//                    'rules' => 'required|max_length[25]',
//                ),
//                array(
//                    'field' => 'skala_nyeri',
//                    'label' => 'Skala Nyeri',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'pengkajian_nutrisi',
//                    'label' => 'Pengkajian Nutrisi',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'riwayat_alergi',
//                    'label' => 'Alergi Obat dan Makanan',
//                    'rules' => 'required|max_length[25]',
//                ),
//                array(
//                    'field' => 'hambatan_komunikasi',
//                    'label' => 'Hambatan Komunikasi',
//                    'rules' => 'required|max_length[25]',
//                ),
                array(
                    'field' => 'id_perawat',
                    'label' => 'Perawat',
                    'rules' => 'required|integer|max_length[25]',
                ),
            );
        } 
        elseif ($this->session->userdata('groupid') == "2") {
            // Dosen
            $config = array(
//                array(
//                    'field' => 'keluhan_utama',
//                    'label' => 'Keluhan Utama',
//                    'rules' => 'required|max_length[255]',
//                ),
//                array(
//                    'field' => 'anamnesa',
//                    'label' => 'Anamnesa',
//                    'rules' => 'required|max_length[255]',
//                ),
//                array(
//                    'field' => 'pemeriksaan_objektif',
//                    'label' => 'Pemerkisaan Objektif',
//                    'rules' => 'required|max_length[255]',
//                ),
//                array(
//                    'field' => 'pemeriksaan_penunjang',
//                    'label' => 'Pemerkisaan Penunjang',
//                    'rules' => 'required|max_length[255]',
//                ),
//                array(
//                    'field' => 'anjuran',
//                    'label' => 'Anjuran',
//                    'rules' => 'required|max_length[255]',
//                ),
//                array(
//                    'field' => 'tindakan',
//                    'label' => 'Tindakan',
//                    'rules' => 'required|max_length[255]',
//                ),
                array(
                    'field' => 'id_dpjp',
                    'label' => 'Dokter Penanggung Jawab Pasien',
                    'rules' => 'required|integer|max_length[25]',
                ),
            );
        } 
        else {
            $config = array(
//                array(
//                    'field' => 'tinggi_badan',
//                    'label' => 'Tinggi Badan',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'berat_badan',
//                    'label' => 'Berat Badan',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'darah_sistolik',
//                    'label' => 'Tekanan Sistolik / mm',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'darah_diastolik',
//                    'label' => 'Tekanan Diastolik / hg',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'tipe_tekanan_darah',
//                    'label' => 'Tipe Tekanan Darah',
//                    'rules' => 'required|max_length[25]',
//                ),
//                array(
//                    'field' => 'vs_nadi',
//                    'label' => 'Denyut Nadi',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'vs_temperature',
//                    'label' => 'Temperature',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'vs_respiration',
//                    'label' => 'Respiration Rate',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'alat_bantu',
//                    'label' => 'Penggunaan Alat Bantu',
//                    'rules' => 'required|max_length[15]',
//                ),
//                array(
//                    'field' => 'resiko_jatuh',
//                    'label' => 'Resiko Jatuh',
//                    'rules' => 'required|max_length[25]',
//                ),
//                array(
//                    'field' => 'adl',
//                    'label' => 'ADL',
//                    'rules' => 'required|max_length[25]',
//                ),
//                array(
//                    'field' => 'skala_nyeri',
//                    'label' => 'Skala Nyeri',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'pengkajian_nutrisi',
//                    'label' => 'Pengkajian Nutrisi',
//                    'rules' => 'required|integer|max_length[3]',
//                ),
//                array(
//                    'field' => 'riwayat_alergi',
//                    'label' => 'Alergi Obat dan Makanan',
//                    'rules' => 'required|max_length[25]',
//                ),
//                array(
//                    'field' => 'hambatan_komunikasi',
//                    'label' => 'Hambatan Komunikasi',
//                    'rules' => 'required|max_length[25]',
//                ),
                array(
                    'field' => 'id_perawat',
                    'label' => 'Perawat',
                    'rules' => 'required|integer|max_length[25]',
                ),
//                array(
//                    'field' => 'keluhan_utama',
//                    'label' => 'Keluhan Utama',
//                    'rules' => 'required|max_length[255]',
//                ),
//                array(
//                    'field' => 'anamnesa',
//                    'label' => 'Anamnesa',
//                    'rules' => 'required|max_length[255]',
//                ),
//                array(
//                    'field' => 'pemeriksaan_objektif',
//                    'label' => 'Pemerkisaan Objektif',
//                    'rules' => 'required|max_length[255]',
//                ),
//                array(
//                    'field' => 'pemeriksaan_penunjang',
//                    'label' => 'Pemerkisaan Penunjang',
//                    'rules' => 'required|max_length[255]',
//                ),
//                array(
//                    'field' => 'anjuran',
//                    'label' => 'Anjuran',
//                    'rules' => 'required|max_length[255]',
//                ),
//                array(
//                    'field' => 'tindakan',
//                    'label' => 'Tindakan',
//                    'rules' => 'required|max_length[255]',
//                ),
                array(
                    'field' => 'id_dpjp',
                    'label' => 'Dokter Penanggung Jawab Pasien',
                    'rules' => 'required|integer|max_length[25]',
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
    // End Tindakan Pasien

    // Begin Odontogram Awal
    public function show_odontogram_awal() {
        $id = $this->input->get('id');
        if ($id) {
            $this->_init_add($id);
            $this->data['psn'] = $this->trn_poli_sp_qry->select_detail_pasien($id);
            echo $this->load->view('form_odontogram_awal', $this->data, false);
        } else {
            echo "<h1>ID Pasien tidak ditemukan!</h1>";
        }
    }

    public function get_trn_odon_awal() {
        $data = $this->trn_poli_sp_qry->get_trn_odon_awal();
        if ($data) {
            $res = array(
                'state' => "1",
                'data' => $data,
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        } else {
            $res = array(
                'state' => "0",
                'data' => null,
                'csrf_return' => $this->security->get_csrf_hash(),
            );
        }
        echo json_encode($res);
    }

    public function json_odon_awal() {
        $psn_id = $this->input->post('psn_id');
        $columns = array('urut',
            'elemen_gigi',
            'nm_sisi_gigi',
            'nm_diag',
            'nm_trp_gigi',
            'sisi_gigi',
            'diag_id',
            'trp_gigi_id',
            'tgl_trn',
            'user_id',
            'posisi',
            'x',
            'y',
            'psn_id',
            'id');
        $table = "(select
                        row_number() OVER () as urut,
                        trn_odon_awal.id,
                        trn_odon_awal.psn_id,
                        trn_odon_awal.elemen_gigi,
                        trn_odon_awal.sisi_gigi,
                        trn_odon_awal.diag_id,
                        trn_odon_awal.trp_gigi_id,
                        trn_odon_awal.tgl_trn,
                        trn_odon_awal.user_id,
                        trn_odon_awal.posisi,
                        trn_odon_awal.x,
                        trn_odon_awal.y,
                        m_diag.nm as nm_diag,
                        m_trp_gigi.nm as nm_trp_gigi,
                        m_sisi_gigi.nm as nm_sisi_gigi
                    from
                        rs.trn_odon_awal
                    join rs.m_diag on m_diag.id = trn_odon_awal.diag_id
                    join rs.m_trp_gigi on m_trp_gigi.id = trn_odon_awal.trp_gigi_id
                    join rs.m_sisi_gigi on m_sisi_gigi.id = trn_odon_awal.sisi_gigi
                    where trn_odon_awal.psn_id = '" . intval($psn_id) . "'
                    ) AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }

    public function delete_odontogram_awal() {
        $res = $this->trn_poli_sp_qry->submit_odon_awal();
        echo $res;
    }

    public function submit_odon_awal() {
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');

        if ($this->validate_odon_awal($id, $stat) === TRUE) {
            $res = $this->trn_poli_sp_qry->submit_odon_awal();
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

    private function validate_odon_awal($id, $stat) {
        if (!empty($id) && !empty($stat)) {
            return true;
        }
        $config = array(
            array(
                'field' => 'psn_id',
                'label' => 'ID Pasien',
                'rules' => 'required|integer|max_length[11]',
            ),
            array(
                'field' => 'diag_id',
                'label' => 'Diagnosa',
                'rules' => 'required|integer|max_length[11]',
            ),
            array(
                'field' => 'sisi_gigi',
                'label' => 'Sisi gigi',
                'rules' => 'required|max_length[100]',
            ),
            array(
                'field' => 'trp_gigi_id',
                'label' => 'Terapi gigi',
                'rules' => 'required|integer|max_length[11]',
            ),
            array(
                'field' => 'elemen_gigi',
                'label' => 'Elemen gigi',
                'rules' => 'required|max_length[100]',
            ),
            array(
                'field' => 'posisi',
                'label' => 'Posisi gigi',
                'rules' => 'required|max_length[25]',
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run() == FALSE) {
            return $config;
        } else {
            return true;
        }
    }
    // End Odontogram Awal
    
    // Begin Resep Obat
    public function show_resep() {
        $id = $this->input->get('id');
        if ($id) {
            $this->_init_add_resep($id);
            $this->data['psn'] = $this->trn_poli_sp_qry->select_detail_pasien($id);
            echo $this->load->view('form_resep', $this->data, false);
        } else {
            echo "<h1>ID Pasien tidak ditemukan!</h1>";
        }
    }

    public function cek_transaksi() {
        echo $this->trn_poli_sp_qry->cek_transaksi();
    }
    
    public function cek_list() {
        echo $this->trn_poli_sp_qry->cek_list();
    }
    
    public function update_list() {
        echo $this->trn_poli_sp_qry->update_list();
    }

    public function hapus_list() {
        echo $this->trn_poli_sp_qry->hapus_list();
    }
    
    public function submit_resep() {
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        $array = $this->input->post();

        if ($this->validate_resep($id, $stat, $array) === TRUE) {
            $res = $this->trn_poli_sp_qry->submit_resep();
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
    
    private function validate_resep($id, $stat) {
        if (!empty($id) && !empty($stat)) {
            return true;
        }
        $config = array(
            array(
                'field' => 'psn_id',
                'label' => 'ID Pasien',
                'rules' => 'required|integer|max_length[11]',
            ),
            array(
                'field' => 'peg_id',
                'label' => 'Dokter',
                'rules' => 'required|integer|max_length[11]',
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run() == FALSE) {
            return $config;
        } else {
            return true;
        }
    }
    
    private function _init_add_resep($id = null) {
        if (!$id) {
            $id = $this->input->get('id');
        }

        $this->_check_id($id);
        $this->data['val'] = @$this->val[0];
        $tindakan = $this->trn_poli_sp_qry->select_tindakan(@$this->val[0]['daftar_id']);
        $this->data['tindakan'] = $tindakan;
//        var_dump(@$this->val[0]['daftar_id']);
        $this->data['form'] = array(
            // Start:: Resep header
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => set_value('id'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'trn_dt_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID Detail Resep',
                'id' => 'trn_dt_id',
                'name' => 'trn_dt_id',
                'value' => set_value('trn_dt_id'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'ref_kd' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'ref_kd',
                'name' => 'ref_kd',
                'value' => @$tindakan['kd'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'psn_id' => array(
                'type' => 'hidden',
                'placeholder' => 'Pasien ID',
                'id' => 'psn_id',
                'name' => 'psn_id',
                'value' => @$this->val[0]['psn_id'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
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
            'ket' => array(
                'placeholder' => 'Catatan',
                'id' => 'ket',
                'name' => 'ket',
                'value' => set_value('ket'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
                'style' => 'resize: vertical; min-height: 100px; height: 100px;'
            ),
            'ref_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'ref_id',
                'name' => 'ref_id',
                'value' => @$tindakan['id'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'daftar_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'daftar_id',
                'name' => 'daftar_id',
                'value' => @$this->val[0]['daftar_id'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            // End:: Resep header
            // Start:: Resep detail
            'brg_id' => array(
                'attr' => array(
                    'id' => 'brg_id',
                    'class' => 'form-control form-control-sm',
                    'autocomplete' => 'off',
                ),
                'data' => array(),
                'value' => set_value('brg_id'),
                'name' => 'brg_id',
                'placeholder' => 'Pilih Obat',
            ),
            'qty' => array(
                'placeholder' => 'Jumlah',
                'id' => 'qty',
                'name' => 'qty',
                'value' => set_value('qty'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'aturan' => array(
                'placeholder' => 'Aturan Pakai',
                'id' => 'aturan',
                'name' => 'aturan',
                'value' => set_value('aturan'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'dosis' => array(
                'placeholder' => 'Dosis',
                'id' => 'dosis',
                'name' => 'dosis',
                'value' => set_value('dosis'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
                // End:: Resep detail
        );
    }
    // End Resep Obat
    
    // Begin Rujukan Pasien
    public function show_rujukan() {
        $id = $this->input->get('id');
        if ($id) {
            $this->_init_add_rujukan($id);
            $this->data['psn'] = $this->trn_poli_sp_qry->select_detail_pasien($id);
            echo $this->load->view('form_rujukan', $this->data, false);
        } else {
            echo "<h1>ID Pasien tidak ditemukan!</h1>";
        }
    }
    
    public function edit_radiologi() {
        $res = $this->trn_poli_sp_qry->edit_radiologi();
        echo $res;
    }
    
    public function json_radiologi() {
        $psn_id = $this->input->post('psn_id');
        $columns = array('urut',
            'tgl_add',
            'diag_ket',
            'rujukan_ket',
            'hasil_ket',
            'elemen_gigi',
            'dingin',
            'sondasi',
            'perkusi',
            'tekan',
            'mobility',
            'jaringan',
            'id',
            'stat',);
        $table = "(select
                        row_number() OVER () as urut,
                        id, jenis_hrg_id, rm_psn_id, psn_id, daftar_id, psn_luar_id, 
                            poli_asal_id, poli_tuju_id, diag_ket, rujukan_ket, hasil_ket, 
                            elemen_gigi, dingin, sondasi, perkusi, tekan, mobility, jaringan, 
                            nm_dpjp, id_dpjp, id_mahasiswa, tgl_add, user_id, tgl_update, 
                            user_update_id, main_id, stat
                       FROM rs.trn_rujukan
                    where psn_id = '" . intval($psn_id) . "'
                        and stat <> '99'
                    ) AS a ";
        $index = "id";
        $output = $this->paw_table->output($columns, $table, $index);
        echo $output;
    }
    
    public function submit_radiologi() {
        $config = array(
            array(
                'field' => 'psn_id',
                'label' => 'ID Pasien',
                'rules' => 'required|integer|max_length[11]',
            ),
            array(
                'field' => 'daftar_id',
                'label' => 'ID Pendaftaran',
                'rules' => 'required|integer|max_length[11]',
            ),
            array(
                'field' => 'diag_ket',
                'label' => 'Keterangan Diagnosa',
                'rules' => 'required|max_length[255]',
            ),
            array(
                'field' => 'rujukan_ket',
                'label' => 'Keterangan Rujukan',
                'rules' => 'required|max_length[255]',
            ),
        );
        
        $id = $this->input->post('id');
        $stat = $this->input->post('stat');
        $this->form_validation->set_rules($config);
        if(!empty($id) && !empty($stat)){
            $res = $this->trn_poli_sp_qry->submit_radiologi();
            echo $res;
        }else if ($this->form_validation->run() == FALSE) {
            $res = array(
                'state' => "0",
                'title' => "Kesalahan!",
                'msg' => validation_errors(),
                'csrf_return' => $this->security->get_csrf_hash(),
            );
            echo json_encode($res);
        } else {
            $res = $this->trn_poli_sp_qry->submit_radiologi();
            echo $res;
        }
    }
    
    private function _init_add_rujukan($id) {
        if (!$id) {
            $id = $this->input->get('id');
        }
        $this->_check_id($id);
        $this->data['val'] = @$this->val[0];
        $tindakan = $this->trn_poli_sp_qry->select_tindakan(@$this->val[0]['daftar_id']);
        $this->data['tindakan'] = $tindakan;
//        var_dump(@$this->val[0]['daftar_id']);
        $this->data['form'] = array(
            // Start:: Rujukan header
            'id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'id',
                'name' => 'id',
                'value' => set_value('id'),
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'ref_kd' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'ref_kd',
                'name' => 'ref_kd',
                'value' => @$tindakan['kd'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'psn_id' => array(
                'type' => 'hidden',
                'placeholder' => 'Pasien ID',
                'id' => 'psn_id',
                'name' => 'psn_id',
                'value' => @$this->val[0]['psn_id'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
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
            'ref_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'ref_id',
                'name' => 'ref_id',
                'value' => @$tindakan['id'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            'daftar_id' => array(
                'type' => 'hidden',
                'placeholder' => 'ID',
                'id' => 'daftar_id',
                'name' => 'daftar_id',
                'value' => @$this->val[0]['daftar_id'],
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
            ),
            // End:: Rujukan header
            
            // Begin:: Rujukan Radiologi
            'jenis_hrg_id' => array(
                'type' => 'hidden',
                'placeholder' => 'Jenis Harga ID',
                'id' => 'jenis_hrg_id',
                'name' => 'jenis_hrg_id',
                'value' => '3',
                'class' => 'form-control form-control-sm',
                'autocomplete' => 'off',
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
            // Begin:: Rujukan Radiologi
        );
    }
    // End Rujukan Pasien
}
