<?php

namespace App\Repositories;

use DB;
use App\LogLabDental;
use App\LogRekamMedis;
use App\LogTindakan;
use Carbon\Carbon;

class LogLabDentalRepository implements LogRepository
{
    /**
     * Ambil data log Rawat Inap
     *
     * @param int $labDentalId
     *
     * @return mixed
     */
    public function get(int $labDentalId)
    {
        return LogLabDental::where('id', '=', $labDentalId)->first();
    }

    public function getLog()
    {
        if(Auth()->user()->tipe == 'Mahasiswa') {
            return LogLabDental::select('log_klinik_integrasi.id','log_klinik_integrasi.created_at','log_pendaftaran_id','user_id','mahasiswa_id','pasien_id')
                ->with('pasien:id,nama,nomor_rm,kelamin')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('mahasiswa:id,name,username')
                ->where('mahasiswa_id', '=', Auth()->user()->id)
                ->where('status', '=', 'Ready')->get();
        } else {
            return LogLabDental::select('log_klinik_integrasi.id','log_klinik_integrasi.created_at','log_pendaftaran_id','user_id','mahasiswa_id','pasien_id')
                ->with('pasien:id,nama,nomor_rm,kelamin')
                ->with('pendaftaran:id,nomor_pendaftaran')
                ->with('mahasiswa:id,name,username')
                ->where('status', '=', 'Ready')->get();
        }
    }

    /**
     * Membuat log Klinik Integrasi baru.
     *
     * @param int        $pendaftaranId
     * @param int        $userId
     * @param int        $pasienId
     * @param array|null $detail
     *
     * @return mixed
     */
    public function create(int $pendaftaranId, int $userId, int $pasienId, ?array $detail)
    {
        return LogLabDental::create(
            array_merge(
                [
                    'log_pendaftaran_id'=> $pendaftaranId,
                    'datetime'          => date('Y-m-d H:i:s'),
                    'user_id'           => $userId,
                    'pasien_id'         => $pasienId,
                    'information'       => json_encode(array())
                ],
                $detail
            )
        );
    }

    /**
     * Update data log Klinik Integrasi.
     *
     * @param int         $logKlinikIntegrasi
     * @param string|null $information
     * @param int|null    $dokterId
     * @param string|null $status
     *
     * @return none
     */
    public function update(int $logKlinikIntegrasi, ?string $information, ?int $dokterId, ?string $status = StatusTransaksi::READY)
    {
        LogKlinikIntegrasi::where('id', '=', $logKlinikIntegrasi)
            ->update(
                [
                    'information' => $information,
                    'supervisor_id' => $dokterId,
                    'status' => $status,
                ]
            );
    }


    /**
     * Mengambil data log Klinik Integrasi diantara 2 tanggal.
     *
     * @param string $startDate
     * @param string $endDate
     * @param string $poli      get nama poli
     *
     * @return mixed
     */
    public function getInRange($startDate, $endDate)
    {

        return LogKlinikIntegrasi::where(
            DB::raw('LEFT(`log_klinik_integrasi`.`datetime`, 10)'),
            '>=',
            date(
                'Y-m-d',
                strtotime($startDate)
            )
        )
            ->where(
                DB::raw('LEFT(`log_klinik_integrasi`.`datetime`, 10)'),
                '<=',
                date(
                    'Y-m-d',
                    strtotime($endDate)
                )
            )
            ->with('pasien:id,nomor_rm,nama,kelamin')
            ->with('dokter:id,name')
            ->with('pendaftaran:id,nomor_pendaftaran');
    }

    public function importData($pendaftaranId, $data)
    {
        $information = [];
        return LogKlinikIntegrasi::create(
            [
                'log_pendaftaran_id' => $pendaftaranId,
                'unit_id' => 20,                        // id master unit untuk klinik integrasi
                'tanggal' => Carbon::parse($data->tanggal)->format('Y-m-d'),
                'user_id' => Auth()->user()->id,
                'mahasiswa_id' => $data->operator_id,
                'supervisor_id' => $data->idpetugas,
                'pasien_id' => $data->idpasien,
                'ok1' => 'ok1',                         //next fix
                'tanggal_ok1' => null,
                'ok2' => 'ok2',                         //next fix
                'tanggal_ok2' => null,
                'information' => json_encode($information),
                'status' => ($data->status == null) ? 'Ready' : $data->status,
            ]
        );
    }

    public function reportData($tanggal_awal, $tanggal_akhir, $unit_id) {
        $tanggal_awal = date('Y-m-d', strtotime($tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($tanggal_akhir));

        // $sintaxQuery = "SELECT
        //                     log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
        //                     log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
        //                     log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.pasien_id,
        //                     IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama) AS nama_pasien,
        //                     IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm) AS no_rm,
        //                     IFNULL(master_faskes_eksternal.nama, master_unit.unit) AS poli_perujuk,
        //                     COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name) AS dokter_perujuk,
        //                     log_rekam_medis.status, log_rekam_medis.information, log_rekam_medis.tanggal_selesai, log_rekam_medis.log_pendaftaran_id
        //                 FROM log_rekam_medis
        //                     INNER JOIN log_pendaftaran ON log_pendaftaran.id=log_rekam_medis.log_pendaftaran_id
        //                     INNER JOIN master_unit ON master_unit.id=log_pendaftaran.unit_id
        //                     LEFT JOIN master_faskes_eksternal ON log_pendaftaran.faskes_eksternal_id=master_faskes_eksternal.id
        //                     LEFT JOIN master_dokter_eksternal ON log_pendaftaran.dokter_eksternal_id=master_dokter_eksternal.id
        //                     LEFT JOIN (log_klinik_integrasi lk INNER JOIN users u ON lk.supervisor_id = u.id)
        //                         ON log_pendaftaran.id = lk.log_pendaftaran_id
        //                     LEFT JOIN (log_spesialis ls INNER JOIN users u2 ON ls.dokter_id = u2.id)
        //                         ON log_pendaftaran.id = ls.log_pendaftaran_id
        //                     LEFT JOIN (log_igd li INNER JOIN users u3 ON li.dokter_id = u3.id)
        //                         ON log_pendaftaran.id = li.log_pendaftaran_id
        //                     LEFT JOIN pasien ON log_rekam_medis.pasien_id=pasien.id
        //                 WHERE
        //                     log_rekam_medis.unit_id = $unit_id AND LEFT(log_rekam_medis.created_at, 10)>='$tanggal_awal' AND LEFT(log_rekam_medis.created_at, 10)<='$tanggal_akhir';";

        $sintaxQuery =  "SELECT
                            log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
                            log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
                            log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.pasien_id,
                            IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama) AS nama_pasien,
                            IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm) AS no_rm,
                            IFNULL(master_faskes_eksternal.nama, master_unit.unit) AS poli_perujuk,
                            COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name) AS dokter_perujuk,
                            log_rekam_medis.status, log_rekam_medis.information, log_rekam_medis.tanggal_selesai,
                            log_rekam_medis.log_pendaftaran_id,
                            IFNULL(SUM(view_tindakan.lab_cost), 0) + IFNULL(SUM(lt2.lab_cost),0) AS total_lab_cost,
                            IFNULL(SUM(view_tindakan.biaya_tambahan), 0) + IFNULL(SUM(ltd2.total_tarif),0) AS total_biaya_tambahan,
                            (IFNULL(SUM(view_tindakan.lab_cost), 0) + IFNULL(SUM(view_tindakan.biaya_tambahan), 0)) +
                            (IFNULL(SUM(lt2.lab_cost),0) + IFNULL(SUM(ltd2.total_tarif),0)) AS total_biaya_lab_dental
                        FROM log_rekam_medis
                            INNER JOIN log_pendaftaran ON log_pendaftaran.id=log_rekam_medis.log_pendaftaran_id
                            INNER JOIN master_unit ON master_unit.id=log_pendaftaran.unit_id
                            LEFT JOIN
                                (SELECT lt.log_pendaftaran_id, lt.lab_cost, IFNULL(SUM(ltd.total_tarif),0) as biaya_tambahan
                                FROM log_tindakan lt LEFT JOIN log_tindakan_dental ltd ON lt.id=ltd.log_tindakan_id
                                GROUP BY lt.log_pendaftaran_id, lt.lab_cost) view_tindakan ON view_tindakan.log_pendaftaran_id=log_rekam_medis.log_pendaftaran_id
                            LEFT JOIN rujukan r ON r.riwayat_pasien_rujukan_id=log_rekam_medis.id AND r.riwayat_pasien_rujukan_type='log_rekam_medis'
                            LEFT JOIN riwayat_pasien rp ON r.riwayat_pasien_asal_id=rp.id AND r.riwayat_pasien_asal_type='riwayat_pasien'
                            LEFT JOIN log_tindakan lt2 ON rp.log_pendaftaran_id=lt2.log_pendaftaran_id AND lt2.lab_cost>0
                            LEFT JOIN log_tindakan_dental ltd2 ON lt2.id=ltd2.log_tindakan_id
                            LEFT JOIN master_faskes_eksternal ON log_pendaftaran.faskes_eksternal_id=master_faskes_eksternal.id
                            LEFT JOIN master_dokter_eksternal ON log_pendaftaran.dokter_eksternal_id=master_dokter_eksternal.id
                            LEFT JOIN (log_klinik_integrasi lk INNER JOIN users u ON lk.supervisor_id = u.id)
                            ON log_pendaftaran.id = lk.log_pendaftaran_id
                            LEFT JOIN (log_spesialis ls INNER JOIN users u2 ON ls.dokter_id = u2.id)
                            ON log_pendaftaran.id = ls.log_pendaftaran_id
                            LEFT JOIN (log_igd li INNER JOIN users u3 ON li.dokter_id = u3.id)
                            ON log_pendaftaran.id = li.log_pendaftaran_id
                            LEFT JOIN pasien ON log_rekam_medis.pasien_id=pasien.id
                        WHERE
                            log_rekam_medis.unit_id = 6 AND LEFT(log_rekam_medis.created_at, 10)>='$tanggal_awal' AND
                            LEFT(log_rekam_medis.created_at, 10)<='$tanggal_akhir'
                        GROUP BY
                            log_rekam_medis.id, log_pendaftaran.nomor_pendaftaran, log_pendaftaran.pasien_type,
                            log_pendaftaran.datetime, log_pendaftaran.instalasi_id, log_pendaftaran.unit_id,
                            log_rekam_medis.tipe, log_rekam_medis.tanggal_mulai, log_rekam_medis.pasien_id,
                            IF(pasien.nama='~', log_rekam_medis.pasien, pasien.nama),
                            IF(pasien.nomor_rm='blank', 'Pasien Lab Dental', pasien.nomor_rm),
                            IFNULL(master_faskes_eksternal.nama, master_unit.unit),
                            COALESCE(master_dokter_eksternal.nama, u.name, u2.name, u3.name),
                            log_rekam_medis.status, log_rekam_medis.information, log_rekam_medis.tanggal_selesai,
                            log_rekam_medis.log_pendaftaran_id;";

        $data = DB::select($sintaxQuery);

        foreach ($data as $content) {
            $content->prosesing = $this->getProsesing($content);
            $content->keterangan = $this->getKeterangan($content);
            $content->vita = $this->getVita($content);
            $content->elemen_gigi = $this->getElemenGigi($content);
            $content->masuk = $this->getMasuk($content);
            $content->jadi = $this->getJadi($content);
            $content->indikator_mutu = $this->getIndikatorMutu($content);
            $content->indikator_mutu_checklist = $this->getIndikatorMutuChecklist($content);
            $content->harga = $this->getHarga($content);
        }

        return $data;
    }

    public function getProsesing($data)
    {
        $tindakan = LogTindakan::where('log_pendaftaran_id', '=', $data->log_pendaftaran_id)->get();
        $tindakan_array = [];
        foreach ($tindakan as $t ) {
            array_push($tindakan_array, $t->nama_tindakan);
        }
        return implode(', ', $tindakan_array);
    }

    public function getKeterangan($data) {
        $information_json = json_decode($data->information, true);
        if (isset($information_json['type_of_work_deskripsi_singkat'])) {
            return $information_json['type_of_work_deskripsi_singkat'];
        } else if (isset($information_json['form_order_keterangan'])) {
            return $information_json['form_order_keterangan'];
        } else {
            return '';
        }
    }

    public function getVita($data) {
        $information_json = json_decode($data->information, true);
        if (isset($information_json['vita'])) {
            return $information_json['vita'];
        } else {
            return '';
        }
    }

    public function getElemenGigi($data) {
        $information_json = json_decode($data->information, true);
        $elemen_gigi_array = [];
        for ($i = 1; $i <= 37; $i+=1) {
            if (isset($information_json['ld_gigi_' . $i])) {
                array_push($elemen_gigi_array, $i);
            }
        }
        return implode(', ', $elemen_gigi_array);
    }

    public function getMasuk($data) {
        $information_json = json_decode($data->information, true);
        if (isset($information_json['pengerjaan']) && $information_json['pengerjaan']=='Eksternal') {
            if (isset($information_json['pengerjaan_tanggal_order'])) {
                return date('Y-m-d', strtotime($information_json['pengerjaan_tanggal_order']));
            } else {
                return '';
            }
        } else{
            if (isset($data->tanggal_mulai)) {
                return date('Y-m-d', strtotime($data->tanggal_mulai));
            } else {
                return '';
            }
        }
    }

    public function getJadi($data) {
        $information_json = json_decode($data->information, true);
        if (isset($information_json['pengerjaan_eks_tanggal_selesai'])) {
            return date('Y-m-d', strtotime($information_json['pengerjaan_eks_tanggal_selesai']));
        } elseif (isset($information_json['pengerjaan_in_tanggal_selesai'])) {
            return date('Y-m-d', strtotime($information_json['pengerjaan_in_tanggal_selesai']));
        } else {
            return '';
        }
    }

    public function getIndikatorMutu($data) {
        $information_json = json_decode($data->information, true);

        if (isset($information_json['pengerjaan_eks_tanggal_selesai']) && isset($information_json['pengerjaan_tanggal_order'])) {
            $tanggal_mulai = strtotime($information_json['pengerjaan_tanggal_order']);
            $tanggal_selesai = strtotime($information_json['pengerjaan_eks_tanggal_selesai']);
            $datediff = $tanggal_selesai - $tanggal_mulai;

            return ceil(round($datediff / (60 * 60 * 24)) / 7);
        } elseif (isset($information_json['pengerjaan_in_tanggal_selesai']) && isset($data->tanggal_masuk)) {
            $tanggal_mulai = strtotime($data->tanggal_masuk);
            $tanggal_selesai = strtotime($information_json['pengerjaan_in_tanggal_selesai']);
            $datediff = $tanggal_selesai - $tanggal_mulai;

            return ceil(round($datediff / (60 * 60 * 24)) / 7);
        } else {
            return '';
        }
    }

    public function getHarga($data) {
        $tindakan = LogTindakan::where('log_pendaftaran_id', '=', $data->log_pendaftaran_id)->get();

        $harga = 0;
        foreach ($tindakan as $t ) {
            $harga += $t->total_tarif;
        }
        if ($harga != 0) {
            return "Rp " . number_format($harga, 0, ', ', '.');
        } else {
            return '';
        }
    }

    public function getIndikatorMutuChecklist($data)
    {
        // Regular time each services
        $information = json_decode($data->information, true);
        $timeInDays = [
            'lab-dental-gigi-tiruan-sebagian-lepasan' => 7,
            'lab-dental-orthodontik-lepasan' => 7,
            'lab-dental-gigi-tiruan-cekat' => 5
        ];
        $validRegulerDay = isset($information['master_form']) ? $timeInDays[$information['master_form']] :  0;

        if (isset($information['custom_check_indikator_mutu']) && isset($information['custom_check_indikator_mutu_value'])) {
            return $information['custom_check_indikator_mutu_value'] == "on";
        }

        if (isset($information['pengerjaan']) && $information['pengerjaan'] == 'Internal' && isset($information['pengerjaan_tanggal_order'])) {
            $tanggalAwal = strtotime($information['pengerjaan_tanggal_order']);
            $tanggalAkhir = strtotime($information['pengerjaan_in_tanggal_selesai']);
            $total = floor(($tanggalAkhir - $tanggalAwal) / (60*60*24));
            return $total < $validRegulerDay;
        } else if (isset($information['pengerjaan']) && $information['pengerjaan'] == 'Eksternal' && isset($information['pengerjaan_tanggal_order']) &&
            isset($information['pengerjaan_eks_tanggal_selesai'])) {
            $tanggalAwal = strtotime($information['pengerjaan_tanggal_order']);
            $tanggalAkhir = strtotime($information['pengerjaan_eks_tanggal_selesai']);
            $total = floor(($tanggalAkhir - $tanggalAwal) / (60*60*24));
            return $total < $validRegulerDay;
        }

        return false;
    }

    public function updateCheckIndikatorMutu($id, $condition)
    {
        $data = LogRekamMedis::where('id', $id)->first('information');
        $information = json_decode($data->information, true);
        $information["custom_check_indikator_mutu"] = true;
        $information["custom_check_indikator_mutu_value"] = $condition;
        $information = json_encode($information);
        return LogRekamMedis::where('id', $id)->update([
            'information' => $information
        ]);
    }
}
