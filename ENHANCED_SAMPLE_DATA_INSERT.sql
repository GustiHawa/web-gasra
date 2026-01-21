
-- Ensure required columns exist
-- Add missing columns to payment_history if not exist
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'payment_history' AND COLUMN_NAME = 'payment_date')
    ALTER TABLE payment_history ADD payment_date DATETIME NULL;
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'payment_history' AND COLUMN_NAME = 'amount_paid')
    ALTER TABLE payment_history ADD amount_paid DECIMAL(18,2) NULL;
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'payment_history' AND COLUMN_NAME = 'payment_method')
    ALTER TABLE payment_history ADD payment_method VARCHAR(50) NULL;
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'payment_history' AND COLUMN_NAME = 'created_by')
    ALTER TABLE payment_history ADD created_by NVARCHAR(50) NULL;

-- Add missing column to log_volume_bulanan if not exist
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'log_volume_bulanan' AND COLUMN_NAME = 'created_date')
    ALTER TABLE log_volume_bulanan ADD created_date DATETIME NULL;
USE [UJI_DB]
GO

PRINT '========================================';
PRINT 'Starting Enhanced Data Insertion...';
PRINT '========================================';

-- 1. Insert racks with various statuses
PRINT 'Step 1: Inserting Racks with Various Statuses...';
MERGE INTO master_rack AS target
USING (
    VALUES 
    ('RR-010', 'RR', 10.0, 'TERSEDIA', 200.0, GETDATE(), 28.8, 1),
    ('RR-011', 'RR', 10.0, 'IN_USE', 180.0, DATEADD(DAY, -2, GETDATE()), 25.9, 1),
    ('RR-012', 'RR', 10.0, 'MAINTENANCE', 0, DATEADD(DAY, -7, GETDATE()), 0, 1),
    ('RC-010', 'RC', 6.67, 'ON_DELIVERY', 195.0, DATEADD(DAY, -1, GETDATE()), 19.2, 1),
    ('RC-011', 'RC', 6.67, 'FILLING', 190.0, GETDATE(), 18.2, 1),
    ('RC-012', 'RC', 6.67, 'DI_CUSTOMER', 0, DATEADD(DAY, -10, GETDATE()), 0, 1)
) AS source (no_rack, jenis_rack, kapasitas_m3, status_rack, tekanan_terakhir, tanggal_filling_terakhir, volume_sm3_estimated, is_active)
ON target.no_rack = source.no_rack
WHEN NOT MATCHED THEN
    INSERT (no_rack, jenis_rack, kapasitas_m3, status_rack, tekanan_terakhir, tanggal_filling_terakhir, volume_sm3_estimated, is_active)
    VALUES (source.no_rack, source.jenis_rack, source.kapasitas_m3, source.status_rack, source.tekanan_terakhir, source.tanggal_filling_terakhir, source.volume_sm3_estimated, source.is_active);
PRINT '✓ Racks Inserted/Updated: 6 racks with various statuses';

-- 2. Update customers: kebutuhan & stock per customer
PRINT 'Step 2: Updating Customer Stock & Needs...';
UPDATE master_customer
SET 
    min_contract_vol = CASE WHEN id_customer % 2 = 0 THEN 60 ELSE 40 END,
    target_contract_vol = CASE WHEN id_customer % 2 = 0 THEN 80 ELSE 60 END,
    max_contract_vol = CASE WHEN id_customer % 2 = 0 THEN 100 ELSE 70 END,
    current_outstanding = CASE WHEN id_customer % 3 = 0 THEN 2000000 ELSE 0 END,
    credit_limit = 5000000,
    zona = CASE WHEN id_customer % 3 = 0 THEN 'ZONA A' WHEN id_customer % 3 = 1 THEN 'ZONA B' ELSE 'ZONA C' END,
    kereta = CASE WHEN id_customer % 2 = 0 THEN 'RR' ELSE 'RC' END
WHERE is_active = 1;
PRINT '✓ Customers Updated: kebutuhan & stock per customer';

-- 3. Insert transactions (weekly, various status)
PRINT 'Step 3: Inserting Weekly Transactions...';
DECLARE @today DATE = CAST(GETDATE() AS DATE);
DECLARE @week INT = 0;
WHILE @week < 4
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM transaksi_pengiriman WHERE nomor_transaksi = 'TRX-' + FORMAT(DATEADD(DAY, -7*@week, @today), 'yyyyMMdd') + '-ENH'
    )
    BEGIN
        INSERT INTO transaksi_pengiriman (
            nomor_transaksi, tanggal, id_customer, id_rack, no_rack,
            jam_kirim, tekanan_serah_terima, volume_sm3_flowmeter, volume_sm3_final, sm3,
            harga_per_sm3, total_biaya, biaya_kirim,
            status_pengiriman, keterangan
        )
        SELECT TOP 1
            'TRX-' + FORMAT(DATEADD(DAY, -7*@week, @today), 'yyyyMMdd') + '-ENH',
            DATEADD(DAY, -7*@week, @today),
            c.id_customer,
            r.id_rack,
            r.no_rack,
            '08:00',
            200.0 - 5*@week,
            28.0 - @week,
            28.5 - @week,
            28.5 - @week,
            c.harga_per_sm3,
            (28.5 - @week) * c.harga_per_sm3,
            150000 + 10000*@week,
            CASE WHEN @week = 0 THEN 'DELIVERED' WHEN @week = 1 THEN 'ON_DELIVERY' WHEN @week = 2 THEN 'IN_USE' ELSE 'MAINTENANCE' END,
            'Weekly delivery, status: ' + CASE WHEN @week = 0 THEN 'DELIVERED' WHEN @week = 1 THEN 'ON_DELIVERY' WHEN @week = 2 THEN 'IN_USE' ELSE 'MAINTENANCE' END
        FROM master_customer c
        CROSS JOIN (SELECT TOP 1 * FROM master_rack WHERE is_active = 1 ORDER BY NEWID()) r
        WHERE c.is_active = 1;
    END
    SET @week = @week + 1;
END
PRINT '✓ Weekly Transactions Inserted: 4 transactions';

-- 4. Insert invoices & payment history for revenue & biaya
PRINT 'Step 4: Inserting Invoices & Payment History...';
DECLARE @periode_bulan INT = YEAR(@today)*100 + MONTH(@today);
INSERT INTO invoice_bulanan (
    nomor_invoice, id_customer, nama_customer, periode_bulan, min_contract_vol, delivered_volume, billable_volume, billing_type, total_tagihan, status_payment, invoice_date, due_date, created_by, created_date
)
SELECT 
    'INV-' + FORMAT(@today, 'yyyyMM') + '-' + RIGHT('0000' + CAST(c.id_customer AS VARCHAR), 4),
    c.id_customer,
    c.nama_customer,
    @periode_bulan,
    c.min_contract_vol,
    28.5,
    28.5,
    'REGULAR',
    28.5 * c.harga_per_sm3,
    CASE WHEN c.id_customer % 2 = 0 THEN 'PAID' ELSE 'UNPAID' END,
    @today,
    DATEADD(DAY, 14, @today),
    'SYSTEM',
    @today
FROM master_customer c
WHERE c.is_active = 1
AND NOT EXISTS (
    SELECT 1 FROM invoice_bulanan i WHERE i.nomor_invoice = 'INV-' + FORMAT(@today, 'yyyyMM') + '-' + RIGHT('0000' + CAST(c.id_customer AS VARCHAR), 4)
);

INSERT INTO payment_history (
    id_invoice, tanggal_bayar, amount_paid, payment_method, created_by
)
SELECT 
    i.id_invoice,
    DATEADD(DAY, 1, i.invoice_date),
    i.total_tagihan,
    'TRANSFER',
    'SYSTEM'
FROM invoice_bulanan i
WHERE i.status_payment = 'PAID';
PRINT '✓ Invoices & Payment History Inserted';

-- 5. Insert alerts: stock tidak mencukupi & keterlambatan
PRINT 'Step 5: Inserting Alerts...';
INSERT INTO alert_system (
    alert_type, alert_level, id_customer, alert_title, alert_message, suggested_action, status_alert, is_read, alert_date
)
SELECT 
    'STOCK',
    'CRITICAL',
    c.id_customer,
    'Stock Tidak Mencukupi - ' + c.nama_customer,
    'Stock kereta customer kurang dari kebutuhan minimum bulan ini.',
    'Segera lakukan pengiriman tambahan.',
    'ACTIVE',
    0,
    GETDATE()
FROM master_customer c
WHERE c.min_contract_vol > 50 AND c.is_active = 1;

INSERT INTO alert_system (
    alert_type, alert_level, id_customer, alert_title, alert_message, suggested_action, status_alert, is_read, alert_date
)
SELECT 
    'DELIVERY',
    'WARNING',
    c.id_customer,
    'Keterlambatan Pengiriman - ' + c.nama_customer,
    'Pengiriman kereta terlambat lebih dari 7 hari.',
    'Follow up pengiriman segera.',
    'ACTIVE',
    0,
    DATEADD(DAY, -8, GETDATE())
FROM master_customer c
WHERE c.is_active = 1;
PRINT '✓ Alerts Inserted';

-- 6. Insert log_volume_bulanan for weekly trend
PRINT 'Step 6: Inserting Weekly Volume Logs...';
DECLARE @week2 INT = 0;
WHILE @week2 < 4
BEGIN
    INSERT INTO log_volume_bulanan (
        id_customer, periode_bulan, delivered_volume, created_date
    )
    SELECT 
        c.id_customer,
        YEAR(DATEADD(DAY, -7*@week2, @today))*100 + MONTH(DATEADD(DAY, -7*@week2, @today)),
        28.5 - @week2,
        DATEADD(DAY, -7*@week2, @today)
    FROM master_customer c
    WHERE c.is_active = 1;
    SET @week2 = @week2 + 1;
END
PRINT '✓ Weekly Volume Logs Inserted';

PRINT 'Step 7: Inserting Predictive Jadwal Pengiriman...';
IF NOT EXISTS (
    SELECT 1 FROM transaksi_pengiriman WHERE nomor_transaksi = 'TRX-PRED-' + FORMAT(DATEADD(DAY, 3, @today), 'yyyyMMdd')
)
BEGIN
    INSERT INTO transaksi_pengiriman (
        nomor_transaksi, tanggal, id_customer, id_rack, no_rack,
        jam_kirim, tekanan_serah_terima, volume_sm3_flowmeter, volume_sm3_final, sm3,
        harga_per_sm3, total_biaya, biaya_kirim,
        status_pengiriman, keterangan
    )
    SELECT TOP 1
        'TRX-PRED-' + FORMAT(DATEADD(DAY, 3, @today), 'yyyyMMdd'),
        DATEADD(DAY, 3, @today),
        c.id_customer,
        r.id_rack,
        r.no_rack,
        '10:00',
        200.0,
        28.5,
        28.8,
        28.8,
        c.harga_per_sm3,
        28.8 * c.harga_per_sm3,
        160000,
        'SCHEDULED',
        'Prediksi jadwal pengiriman berikutnya'
    FROM master_customer c
    CROSS JOIN (SELECT TOP 1 * FROM master_rack WHERE is_active = 1 ORDER BY NEWID()) r
    WHERE c.is_active = 1;
END
PRINT '✓ Predictive Jadwal Pengiriman Inserted';

PRINT '========================================';
PRINT 'Enhanced Data Insertion COMPLETED!';
PRINT '========================================';
