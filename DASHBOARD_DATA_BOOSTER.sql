
-- Ensure required columns exist in master_customer
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'stock_kereta')
    ALTER TABLE master_customer ADD stock_kereta INT DEFAULT 0;
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'kebutuhan_kereta')
    ALTER TABLE master_customer ADD kebutuhan_kereta INT DEFAULT 0;
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'selisih_kereta')
    ALTER TABLE master_customer ADD selisih_kereta INT DEFAULT 0;
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'status_kebutuhan')
    ALTER TABLE master_customer ADD status_kebutuhan VARCHAR(20) DEFAULT 'Cukup';
USE [UJI_DB]
GO

-- 1. Update kereta status: maintenance, in use, available
UPDATE master_rack SET status_rack = 'MAINTENANCE' WHERE no_rack IN ('RR-010', 'RC-011');
UPDATE master_rack SET status_rack = 'IN_USE' WHERE no_rack IN ('RR-011', 'RC-012');
UPDATE master_rack SET status_rack = 'TERSEDIA' WHERE no_rack IN ('RR-012', 'RC-010');

-- 2. Assign kereta ke customer (simulate stock per customer)
-- Misal: PT Sinar Jaya dapat RR-010 (maintenance), PT Global Energy dapat RR-011 (in use), CV Maju Bersama dapat RC-010 (tersedia)
UPDATE master_customer SET stock_kereta = 1, kebutuhan_kereta = 2 WHERE nama_customer = 'PT Sinar Jaya';
UPDATE master_customer SET stock_kereta = 2, kebutuhan_kereta = 2 WHERE nama_customer = 'PT Global Energy';
UPDATE master_customer SET stock_kereta = 1, kebutuhan_kereta = 3 WHERE nama_customer = 'CV Maju Bersama';

-- 3. Update selisih dan status kebutuhan
UPDATE master_customer SET selisih_kereta = stock_kereta - kebutuhan_kereta;
UPDATE master_customer SET status_kebutuhan = CASE WHEN stock_kereta >= kebutuhan_kereta THEN 'Cukup' ELSE 'Kurang Stock' END;

-- 4. Insert transaksi pengiriman dengan status berbeda
INSERT INTO transaksi_pengiriman (
    nomor_transaksi, tanggal, id_customer, id_rack, no_rack,
    jam_kirim, tekanan_serah_terima, volume_sm3_flowmeter, volume_sm3_final, sm3,
    harga_per_sm3, total_biaya, biaya_kirim,
    status_pengiriman, keterangan
)
SELECT 
    'TRX-BOOST-0001', DATEADD(DAY, -2, GETDATE()), c.id_customer, r.id_rack, r.no_rack,
    '09:00', 180, 25, 25, 25, c.harga_per_sm3, 25*c.harga_per_sm3, 120000, 'IN_USE', 'Kereta sedang digunakan'
FROM master_customer c JOIN master_rack r ON c.nama_customer = 'PT Global Energy' AND r.no_rack = 'RR-011'
WHERE NOT EXISTS (SELECT 1 FROM transaksi_pengiriman WHERE nomor_transaksi = 'TRX-BOOST-0001');

INSERT INTO transaksi_pengiriman (
    nomor_transaksi, tanggal, id_customer, id_rack, no_rack,
    jam_kirim, tekanan_serah_terima, volume_sm3_flowmeter, volume_sm3_final, sm3,
    harga_per_sm3, total_biaya, biaya_kirim,
    status_pengiriman, keterangan
)
SELECT 
    'TRX-BOOST-0002', DATEADD(DAY, -1, GETDATE()), c.id_customer, r.id_rack, r.no_rack,
    '10:00', 200, 28, 28, 28, c.harga_per_sm3, 28*c.harga_per_sm3, 130000, 'MAINTENANCE', 'Kereta dalam perbaikan'
FROM master_customer c JOIN master_rack r ON c.nama_customer = 'PT Sinar Jaya' AND r.no_rack = 'RR-010'
WHERE NOT EXISTS (SELECT 1 FROM transaksi_pengiriman WHERE nomor_transaksi = 'TRX-BOOST-0002');

INSERT INTO transaksi_pengiriman (
    nomor_transaksi, tanggal, id_customer, id_rack, no_rack,
    jam_kirim, tekanan_serah_terima, volume_sm3_flowmeter, volume_sm3_final, sm3,
    harga_per_sm3, total_biaya, biaya_kirim,
    status_pengiriman, keterangan
)
SELECT 
    'TRX-BOOST-0003', GETDATE(), c.id_customer, r.id_rack, r.no_rack,
    '11:00', 195, 19, 19, 19, c.harga_per_sm3, 19*c.harga_per_sm3, 110000, 'TERSEDIA', 'Kereta siap digunakan'
FROM master_customer c JOIN master_rack r ON c.nama_customer = 'CV Maju Bersama' AND r.no_rack = 'RC-010'
WHERE NOT EXISTS (SELECT 1 FROM transaksi_pengiriman WHERE nomor_transaksi = 'TRX-BOOST-0003');

-- 5. Insert log volume bulanan agar grafik terisi
INSERT INTO log_volume_bulanan (
    id_customer, periode_bulan, delivered_volume, created_date
)
SELECT c.id_customer, YEAR(GETDATE())*100 + MONTH(GETDATE()), 25, GETDATE()
FROM master_customer c WHERE c.nama_customer IN ('PT Sinar Jaya', 'PT Global Energy', 'CV Maju Bersama')
AND NOT EXISTS (
    SELECT 1 FROM log_volume_bulanan WHERE id_customer = c.id_customer AND periode_bulan = YEAR(GETDATE())*100 + MONTH(GETDATE())
);

-- 6. Insert alert kebutuhan kurang
INSERT INTO alert_system (
    alert_type, alert_level, id_customer, alert_title, alert_message, suggested_action, status_alert, is_read, alert_date
)
SELECT 'STOCK', 'CRITICAL', c.id_customer, 'Stock Tidak Mencukupi - ' + c.nama_customer,
    'Stock kereta kurang dari kebutuhan.', 'Segera tambah alokasi kereta.', 'ACTIVE', 0, GETDATE()
FROM master_customer c WHERE c.selisih_kereta < 0
AND NOT EXISTS (
    SELECT 1 FROM alert_system WHERE id_customer = c.id_customer AND alert_type = 'STOCK' AND status_alert = 'ACTIVE'
);

-- 7. Update agar dashboard tidak 0 semua
UPDATE master_rack SET is_active = 1 WHERE no_rack IN ('RR-010', 'RR-011', 'RC-010');

PRINT '========================================';
PRINT 'Data Booster for Dashboard COMPLETED!';
PRINT '========================================';
