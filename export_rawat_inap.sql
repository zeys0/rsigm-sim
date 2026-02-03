-- 1. set master_unit untuk rawat-inap
UPDATE `master_unit` SET `log_table`='log_rekam_medis', `master_form`='rawat-inap' WHERE  `id`=19;

INSERT INTO log_rekam_medis (
    log_pendaftaran_id,
    tipe,
    tarif_jenis_id,
    master_form,
    tanggal_mulai,
    tanggal_selesai,
    instalasi_id,
    unit_id,
    kamar_id,
    dokter_id,
    pasien_id,
    rekanan_id,
    keluhan_utama,
    information,
    total,
    status,
    user_id,
    sort,
    referensi_id,
    pasien,
    telepon,
    handphone,
    estimasi,
    tanggal_estimasi,
    created_at,
    created_by,
    updated_at,
    updated_by,
    deleted_at,
    deleted_by,
    log_kontrol_id
)
SELECT
    lri.log_pendaftaran_id,
    'Rawat Inap' AS tipe,           -- bisa disesuaikan sesuai kebutuhan
    NULL AS tarif_jenis_id,
    'rawat-inap' AS master_form,
    lri.datetime AS tanggal_mulai,
    lri.datetime AS tanggal_selesai,
    3 AS instalasi_id,
    19 AS unit_id,
    lri.kamar_id,
    lri.dokter_id,
    lri.pasien_id,
    NULL AS rekanan_id,
    NULL AS keluhan_utama,
    lri.information,
    0 AS total,
    lri.status,
    lri.user_id,
    0 AS sort,
    lri.id AS referensi_id,         -- id dari log_rawat_inap
    NULL AS pasien,
    NULL AS telepon,
    '' AS handphone,
    0 AS estimasi,
    NULL AS tanggal_estimasi,
    lri.created_at,
    lri.user_id AS created_by,
    lri.updated_at,
    lri.user_id AS updated_by,
    lri.deleted_at,
    NULL AS deleted_by,
    NULL AS log_kontrol_id
FROM log_rawat_inap lri
WHERE lri.deleted_at IS NULL;       -- opsional: hanya ambil yang belum dihapus


-- SELECT * FROM riwayat_pasien r
-- WHERE r.log_type = 'Rawat Inap' AND  r.log_table = 'log_rawat_inap';

UPDATE riwayat_pasien r INNER JOIN log_rekam_medis m ON r.log_id = m.referensi_id AND r.log_pendaftaran_id = m.log_pendaftaran_id
SET r.log_table = 'log_rekam_medis', r.log_id = m.id
WHERE r.log_type = 'Rawat Inap' AND  r.log_table = 'log_rawat_inap';

-- UPDATE log_tindakan
UPDATE log_tindakan lt INNER JOIN log_rekam_medis m ON lt.log_id = m.referensi_id AND lt.log_pendaftaran_id = m.log_pendaftaran_id
SET lt.log_table = 'log_rekam_medis', lt.log_id = m.id
WHERE lt.log_type = 'Rawat Inap' AND  lt.log_table = 'log_rawat_inap';

-- Update content form dokter dan kamar
UPDATE log_rekam_medis SET information = CONCAT('{"dokter_id":"', dokter_id, '","kamar_id":"', kamar_id,'"}')
WHERE tipe='Rawat Inap' AND master_form='rawat-inap';


-- IBS

-- ID : 22
INSERT INTO master_unit
	( departemen_id, tarif_jenis_id, unit, deskripsi, log_type, log_table, created_at, updated_at, deleted_at, sort_master_unit, rujukan, master_form)
VALUES
	(2, 1, 'IBS', 'Instalasi Bedah Sentral', 'Instalasi Bedah Sentral', 'log_rekam_medis', '2025-10-07 00:00:00', '2025-10-07 00:00:00', NULL, 0, 'Aktif', 'instalasi-bedah-sentral');


-- Optimasi Tabel
-- log_tindakan = penambahan index untuk optimasi load query
-- log_billing_bayar = penambahan index untuk optimasi load query

