<?php

namespace App\Repositories;

use DB;

class RekapitulasiRepository {

    public function pasienWithFilter(
        $tanggal_awal,
        $tanggal_akhir,
        $minimal_umur,
        $maksimal_umur,
        $gender,
        $diagnosa,
        $terapi
    ) {
        $where = [];

        if ($tanggal_awal != '' && $tanggal_akhir != '') {
            $tanggal_condition = "LEFT(pasien.created_at, 10)>='$tanggal_awal' AND LEFT(pasien.created_at, 10)<='$tanggal_akhir'";
            array_push($where, $tanggal_condition);
        }

        if ($minimal_umur != '' && $maksimal_umur != '') {
            $umur_condition = "timestampdiff(year, tanggal_lahir, curdate())>=" . $minimal_umur . " AND timestampdiff(year, tanggal_lahir, curdate())<=" . $maksimal_umur . "";
            array_push($where, $umur_condition);
        } else if ($minimal_umur != '') {
            $umur_condition = "timestampdiff(year, tanggal_lahir, curdate())>=" . $minimal_umur . "";
            array_push($where, $umur_condition);
        } else if ($maksimal_umur != '') {
            $umur_condition = "timestampdiff(year, tanggal_lahir, curdate())<=" . $maksimal_umur . "";
            array_push($where, $umur_condition);
        }

        if ($gender != '') {
            $gender_condition = "pasien.kelamin LIKE '%" . $gender . "%'";
            array_push($where, $gender_condition);
        }

        if ($diagnosa != '') {
            $diagnosa_condition = "log_odontogram_detail.diagnosa_id=". $diagnosa ."";
            array_push($where, $diagnosa_condition);
        }

        if ($terapi != '') {
            $terapi_condition = "log_odontogram_detail.tindakan_id=". $terapi ."";
            array_push($where, $terapi_condition);
        }

        $where_statement = implode(" AND ", $where);

        if ($where_statement == '') {
            $sintaxQuery = "SELECT
                                nama, tanggal_lahir, kelamin, diagnosa, tindakan, timestampdiff(year, tanggal_lahir, curdate()) AS umur
                            FROM pasien
                                LEFT JOIN log_odontogram ON pasien.id=log_odontogram.pasien_id
                                LEFT JOIN log_odontogram_detail ON log_odontogram.id=log_odontogram_detail.log_odontogram_id
                                LEFT JOIN master_diagnosa ON log_odontogram_detail.diagnosa_id=master_diagnosa.id
                                LEFT JOIN master_tindakan ON log_odontogram_detail.tindakan_id=master_tindakan.id
                            GROUP BY nama, tanggal_lahir, kelamin, diagnosa, tindakan";
        } else {
            $sintaxQuery = "SELECT
                                nama, tanggal_lahir, kelamin, diagnosa, tindakan, timestampdiff(year, tanggal_lahir, curdate()) AS umur
                            FROM pasien
                                LEFT JOIN log_odontogram ON pasien.id=log_odontogram.pasien_id
                                LEFT JOIN log_odontogram_detail ON log_odontogram.id=log_odontogram_detail.log_odontogram_id
                                LEFT JOIN master_diagnosa ON log_odontogram_detail.diagnosa_id=master_diagnosa.id
                                LEFT JOIN master_tindakan ON log_odontogram_detail.tindakan_id=master_tindakan.id
                            WHERE " . $where_statement . " GROUP BY nama, tanggal_lahir, kelamin, diagnosa, tindakan";
        }

        $data = DB::select($sintaxQuery);
        return $data;
    }

    public function penangananTerbanyak($tanggal_awal, $tanggal_akhir, $limit) {

        if ($tanggal_awal == '' && $tanggal_akhir == '') {
            $sintaxQuery = "SELECT
                                master_tindakan.tindakan, COUNT(log_tindakan.tindakan_id) AS jumlah_tindakan
                            FROM master_tindakan
                            LEFT JOIN log_tindakan ON log_tindakan.tindakan_id=master_tindakan.id
                            WHERE master_tindakan.tindakan != 'Pendaftaran Pasien Lama'
                                AND master_tindakan.tindakan != 'Pendaftaran Pasien Baru'
                            GROUP BY master_tindakan.tindakan
                            ORDER BY jumlah_tindakan DESC
                            LIMIT " . $limit . "";
        } else {
            $sintaxQuery = "SELECT
                                master_tindakan.tindakan, COUNT(log_tindakan.tindakan_id) AS jumlah_tindakan
                            FROM master_tindakan
                                LEFT JOIN log_tindakan ON log_tindakan.tindakan_id=master_tindakan.id
                                    AND LEFT(log_tindakan.created_at, 10)>='$tanggal_awal'
                                    AND LEFT(log_tindakan.created_at, 10)<='$tanggal_akhir'
                            WHERE master_tindakan.tindakan != 'Pendaftaran Pasien Lama'
                                AND master_tindakan.tindakan != 'Pendaftaran Pasien Baru'
                            GROUP BY master_tindakan.tindakan
                            ORDER BY jumlah_tindakan DESC
                            LIMIT " . $limit . "";
        }

        $data = DB::select($sintaxQuery);
        return $data;
    }

    public function omset($tanggal_awal, $tanggal_akhir) {
        if ($tanggal_awal == '' && $tanggal_akhir == '') {
            $sintaxQuery = "SELECT
                                master_unit.unit, SUM(log_billing.pembayaran_bersih) AS omset
                            FROM master_unit
                                LEFT JOIN riwayat_pasien ON riwayat_pasien.unit_id=master_unit.id
                            AND riwayat_pasien.log_status='Done'
                            LEFT JOIN log_billing ON riwayat_pasien.log_pendaftaran_id=log_billing.log_pendaftaran_id
                            WHERE master_unit.unit!='Billing'
                            GROUP BY master_unit.unit";
        } else {
            $sintaxQuery = "SELECT
                                master_unit.unit, SUM(log_billing.pembayaran_bersih) AS omset
                            FROM master_unit
                                LEFT JOIN riwayat_pasien ON riwayat_pasien.unit_id=master_unit.id
                            AND riwayat_pasien.log_status='Done'
                                AND LEFT(riwayat_pasien.created_at, 10)>='$tanggal_awal'
                                AND LEFT(riwayat_pasien.created_at, 10)<='$tanggal_akhir'
                                LEFT JOIN log_billing ON riwayat_pasien.log_pendaftaran_id=log_billing.log_pendaftaran_id
                            WHERE master_unit.unit!='Billing'
                            GROUP BY master_unit.unit";
        }

        $data = DB::select($sintaxQuery);
        return $data;
    }
}
