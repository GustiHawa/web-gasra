-- ========================================
-- SAMPLE DATA FOR TESTING RACK CRADLE SYSTEM
-- Database: UJI_DB
-- Purpose: Populate tables with realistic test data
-- ========================================

USE [UJI_DB]
GO

PRINT '========================================';
PRINT 'Starting Sample Data Insertion...';
PRINT '========================================';

-- ========================================
-- STEP 1: INSERT SAMPLE RACKS
-- ========================================
PRINT 'Step 1: Inserting Sample Racks...';

-- Check if master_rack table exists (created from EXECUTE_ALL_IN_ORDER.sql)
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'master_rack') AND type = 'U')
BEGIN
    -- Use MERGE to avoid duplicate key errors
    MERGE INTO master_rack AS target
    USING (
        VALUES 
        -- RR Type Racks (Capacity 10 m³)
        ('RR-001', 'RR', 10.0, 'TERSEDIA', 200.0, GETDATE(), 28.8, 1),
        ('RR-002', 'RR', 10.0, 'FILLING', 180.0, GETDATE(), 25.9, 1),
        ('RR-003', 'RR', 10.0, 'TERSEDIA', 200.0, GETDATE(), 28.8, 1),
        ('RR-004', 'RR', 10.0, 'ON_DELIVERY', 195.0, GETDATE(), 28.1, 1),
        ('RR-005', 'RR', 10.0, 'TERSEDIA', 200.0, GETDATE(), 28.8, 1),
        
        -- RC Type Racks (Capacity 6.67 m³)
        ('RC-001', 'RC', 6.67, 'TERSEDIA', 200.0, GETDATE(), 19.2, 1),
        ('RC-002', 'RC', 6.67, 'FILLING', 190.0, GETDATE(), 18.2, 1),
        ('RC-003', 'RC', 6.67, 'TERSEDIA', 200.0, GETDATE(), 19.2, 1),
        ('RC-004', 'RC', 6.67, 'DI_CUSTOMER', 0, DATEADD(DAY, -5, GETDATE()), 0, 1),
        ('RC-005', 'RC', 6.67, 'TERSEDIA', 200.0, GETDATE(), 19.2, 1)
    ) AS source (no_rack, jenis_rack, kapasitas_m3, status_rack, tekanan_terakhir, tanggal_filling_terakhir, volume_sm3_estimated, is_active)
    ON target.no_rack = source.no_rack
    WHEN NOT MATCHED THEN
        INSERT (no_rack, jenis_rack, kapasitas_m3, status_rack, tekanan_terakhir, tanggal_filling_terakhir, volume_sm3_estimated, is_active)
        VALUES (source.no_rack, source.jenis_rack, source.kapasitas_m3, source.status_rack, source.tekanan_terakhir, source.tanggal_filling_terakhir, source.volume_sm3_estimated, source.is_active);
    
    PRINT 'Sample Racks Inserted/Updated: 10 racks (5 RR + 5 RC)';
END
ELSE
    PRINT 'WARNING: master_rack table not found. Please run EXECUTE_ALL_IN_ORDER.sql first!';

-- Verify
SELECT 
    jenis_rack,
    status_rack,
    COUNT(*) AS jumlah
FROM master_rack
GROUP BY jenis_rack, status_rack;

-- ========================================
-- STEP 2: UPDATE EXISTING CUSTOMERS WITH PAYMENT INFO
-- ========================================
PRINT 'Step 2: Updating Existing Customers...';

-- Update top 10 customers dengan complete payment info
UPDATE master_customer
SET 
    zona = CASE 
        WHEN id_customer % 3 = 0 THEN 'ZONA A'
        WHEN id_customer % 3 = 1 THEN 'ZONA B'
        ELSE 'ZONA C'
    END,
    payment_terms = CASE 
        WHEN id_customer % 10 = 0 THEN 'PREPAID'  -- 10% prepaid
        ELSE 'POSTPAID'  -- 90% postpaid
    END,
    token_aging = 'LUNAS',
    min_contract_vol = CASE 
        WHEN kereta = 'RR' THEN 50.0   -- ~2 racks per month
        WHEN kereta = 'RC' THEN 35.0   -- ~2 racks per month
        ELSE 40.0
    END,
    target_contract_vol = CASE 
        WHEN kereta = 'RR' THEN 75.0
        WHEN kereta = 'RC' THEN 50.0
        ELSE 60.0
    END,
    max_contract_vol = CASE 
        WHEN kereta = 'RR' THEN 100.0
        WHEN kereta = 'RC' THEN 70.0
        ELSE 80.0
    END,
    credit_limit = 50000000,  -- 50 million
    current_outstanding = 0,
    harga_per_sm3 = CASE 
        WHEN id_customer % 5 = 0 THEN 16000  -- VIP customer
        ELSE 15000  -- Standard customer
    END
WHERE id_customer IN (
    SELECT TOP 10 id_customer 
    FROM master_customer 
    WHERE is_active = 1 
    ORDER BY id_customer
);

PRINT 'Customers Updated: 10 customers dengan payment info';

-- Verify
SELECT 
    id_customer,
    nama_customer,
    zona,
    kereta,
    payment_terms,
    token_aging,
    min_contract_vol,
    harga_per_sm3
FROM master_customer
WHERE payment_terms IS NOT NULL
ORDER BY id_customer;

-- ========================================
-- STEP 3: INSERT SAMPLE TRANSACTIONS (CURRENT MONTH)
-- ========================================
PRINT 'Step 3: Inserting Sample Transactions...';

DECLARE @current_month_start DATE = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1);
DECLARE @today DATE = CAST(GETDATE() AS DATE);

-- Transaction 1: Recent delivery (5 days ago)
IF NOT EXISTS (SELECT 1 FROM transaksi_pengiriman WHERE nomor_transaksi = 'TRX-' + FORMAT(@today, 'yyyyMMdd') + '-0001')
BEGIN
    INSERT INTO transaksi_pengiriman (
        nomor_transaksi, tanggal, id_customer, id_rack, no_rack,
        jam_kirim, tekanan_serah_terima, volume_sm3_flowmeter, volume_sm3_final, sm3,
        harga_per_sm3, total_biaya, biaya_kirim,
        status_pengiriman, keterangan
    )
    SELECT TOP 1
        'TRX-' + FORMAT(@today, 'yyyyMMdd') + '-0001',
        DATEADD(DAY, -5, @today),
        c.id_customer,
        r.id_rack,
        r.no_rack,
        '08:30',
        200.0,  -- tekanan
        28.5,   -- flowmeter reading
        28.8,   -- final SM³ (RR calculation)
        28.8,   -- sm3
        c.harga_per_sm3,
        28.8 * c.harga_per_sm3,
        150000,  -- biaya_kirim
        'DELIVERED',
        'Delivered and returned successfully'
    FROM master_customer c
    CROSS JOIN (SELECT TOP 1 * FROM master_rack WHERE no_rack = 'RR-001') r
    WHERE c.payment_terms = 'POSTPAID' AND c.is_active = 1;
END

-- Transaction 2: Active delivery (still at customer)
IF NOT EXISTS (SELECT 1 FROM transaksi_pengiriman WHERE nomor_transaksi = 'TRX-' + FORMAT(@today, 'yyyyMMdd') + '-0002')
BEGIN
    INSERT INTO transaksi_pengiriman (
        nomor_transaksi, tanggal, id_customer, id_rack, no_rack,
        jam_kirim, tekanan_serah_terima, volume_sm3_final, sm3,
        harga_per_sm3, total_biaya, biaya_kirim,
        status_pengiriman, keterangan
    )
    SELECT TOP 1
        'TRX-' + FORMAT(@today, 'yyyyMMdd') + '-0002',
        DATEADD(DAY, -3, @today),
        c.id_customer,
        r.id_rack,
        r.no_rack,
        '09:15',
        195.0,
        28.1,
        28.1,
        c.harga_per_sm3,
        28.1 * c.harga_per_sm3,
        150000,
        'ON_DELIVERY',
        'Currently at customer location'
    FROM (SELECT TOP 1 * FROM master_customer WHERE payment_terms = 'POSTPAID' AND is_active = 1 ORDER BY id_customer DESC) c
    CROSS JOIN (SELECT TOP 1 * FROM master_rack WHERE no_rack = 'RR-004') r;
END

-- Transaction 3: Old delivery for TABUNG SILUMAN testing (35 days ago)
IF NOT EXISTS (SELECT 1 FROM transaksi_pengiriman WHERE nomor_transaksi = 'TRX-' + FORMAT(DATEADD(DAY, -35, @today), 'yyyyMMdd') + '-0001')
BEGIN
    INSERT INTO transaksi_pengiriman (
        nomor_transaksi, tanggal, id_customer, id_rack, no_rack,
        jam_kirim, tekanan_serah_terima, volume_sm3_final, sm3,
        harga_per_sm3, total_biaya, biaya_kirim,
        status_pengiriman, keterangan
    )
    SELECT TOP 1
        'TRX-' + FORMAT(DATEADD(DAY, -35, @today), 'yyyyMMdd') + '-0001',
        DATEADD(DAY, -35, @today),
        c.id_customer,
        r.id_rack,
        r.no_rack,
        '10:00',
        190.0,
        18.2,
        18.2,
        c.harga_per_sm3,
        18.2 * c.harga_per_sm3,
        150000,
        'ON_DELIVERY',
        'TABUNG SILUMAN - Not returned for 35 days'
    FROM (SELECT TOP 1 * FROM master_customer WHERE payment_terms = 'POSTPAID' AND is_active = 1 ORDER BY id_customer) c
    CROSS JOIN (SELECT TOP 1 * FROM master_rack WHERE no_rack = 'RC-004') r;
END

-- Transaction 4-6: More transactions for volume tracking
DECLARE @counter INT = 3;
DECLARE @customer_id INT;
DECLARE @rack_id INT;
DECLARE @rack_no VARCHAR(50);
DECLARE @harga DECIMAL(18,2);
DECLARE @volume DECIMAL(18,2);

WHILE @counter <= 5
BEGIN
    DECLARE @trx_number VARCHAR(50) = 'TRX-' + FORMAT(@today, 'yyyyMMdd') + '-000' + CAST(@counter AS VARCHAR);
    
    IF NOT EXISTS (SELECT 1 FROM transaksi_pengiriman WHERE nomor_transaksi = @trx_number)
    BEGIN
        SELECT TOP 1 
            @customer_id = id_customer,
            @harga = harga_per_sm3
        FROM master_customer 
        WHERE payment_terms = 'POSTPAID' AND is_active = 1
        ORDER BY NEWID();
        
        SELECT TOP 1 
            @rack_id = id_rack,
            @rack_no = no_rack,
            @volume = CASE 
                WHEN jenis_rack = 'RR' THEN 28.8
                WHEN jenis_rack = 'RC' THEN 19.2
                ELSE 25.0
            END
        FROM master_rack 
        WHERE status_rack = 'TERSEDIA'
        ORDER BY NEWID();
        
        INSERT INTO transaksi_pengiriman (
            nomor_transaksi, tanggal, id_customer, id_rack, no_rack,
            jam_kirim, tekanan_serah_terima, volume_sm3_final, sm3,
            harga_per_sm3, total_biaya, biaya_kirim,
            status_pengiriman, keterangan
        )
        VALUES (
            @trx_number,
            DATEADD(DAY, -(@counter + 2), @today),
            @customer_id,
            @rack_id,
            @rack_no,
            FORMAT(DATEADD(HOUR, @counter, '08:00'), 'HH:mm'),
            200.0,
            @volume,
            @volume,
            @harga,
            @volume * @harga,
            150000,
            'DELIVERED',
            'Regular delivery - Month ' + FORMAT(@today, 'MMMM yyyy')
        );
    END
    
    SET @counter = @counter + 1;
END

PRINT 'Sample Transactions Inserted: 6 transactions';

-- Verify
SELECT 
    nomor_transaksi,
    tanggal,
    c.nama_customer,
    no_rack,
    volume_sm3_final,
    status_pengiriman,
    DATEDIFF(DAY, tanggal, GETDATE()) AS days_ago
FROM transaksi_pengiriman t
LEFT JOIN master_customer c ON t.id_customer = c.id_customer
WHERE nomor_transaksi LIKE 'TRX-%'
ORDER BY tanggal DESC;

-- ========================================
-- STEP 4: GENERATE MONTHLY INVOICE (TEST)
-- ========================================
PRINT 'Step 4: Generating Monthly Invoice...';

-- Convert DATE to INT format YYYYMM
DECLARE @periode_int INT = YEAR(@current_month_start) * 100 + MONTH(@current_month_start);

EXEC sp_generate_invoice_bulanan 
    @bulan = @current_month_start,
    @id_customer = NULL,
    @created_by = 'SYSTEM';

-- Verify invoices
SELECT 
    nomor_invoice,
    nama_customer,
    min_contract_vol,
    delivered_volume,
    billable_volume,
    billing_type,
    total_tagihan,
    status_payment
FROM invoice_bulanan
WHERE periode_bulan = @periode_int;

-- ========================================
-- STEP 5: INSERT SAMPLE OVERDUE INVOICE (FOR TOKEN AGING TEST)
-- ========================================
PRINT 'Step 5: Creating Overdue Invoice for Token Aging Test...';

DECLARE @test_customer_id INT = (SELECT TOP 1 id_customer FROM master_customer WHERE payment_terms = 'POSTPAID' AND is_active = 1 ORDER BY id_customer DESC);
DECLARE @test_customer_name NVARCHAR(100) = (SELECT nama_customer FROM master_customer WHERE id_customer = @test_customer_id);
DECLARE @last_month DATE = DATEADD(MONTH, -1, @current_month_start);
DECLARE @last_month_int INT = YEAR(@last_month) * 100 + MONTH(@last_month);

-- Check if periode_tahun column exists
DECLARE @has_periode_tahun BIT = 0;
IF EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'periode_tahun')
    SET @has_periode_tahun = 1;

-- Generate invoice number
DECLARE @overdue_invoice_no VARCHAR(50) = 'INV-' + FORMAT(@last_month, 'yyyyMM') + '-' + RIGHT('0000' + CAST(@test_customer_id AS VARCHAR), 4);

-- Check if invoice already exists
IF NOT EXISTS (SELECT 1 FROM invoice_bulanan WHERE nomor_invoice = @overdue_invoice_no)
BEGIN
    IF @has_periode_tahun = 1
    BEGIN
        INSERT INTO invoice_bulanan (
            nomor_invoice, id_customer, nama_customer, periode_bulan, periode_tahun,
            min_contract_vol, delivered_volume, billable_volume,
            harga_per_sm3, subtotal_gas, total_biaya_kirim, total_tagihan,
            sisa_piutang, status_payment, billing_type,
            invoice_date, due_date, created_by, created_date
        )
        VALUES (
            @overdue_invoice_no,
            @test_customer_id,
            @test_customer_name,
            @last_month_int,
            YEAR(@last_month),
            50.0,
            30.0,
            50.0,  -- Take-or-pay triggered (delivered < min)
            15000,
            750000,  -- 50 × 15000
            300000,
            1050000,
            1050000,  -- Full amount outstanding
            'UNPAID',
            'TAKE_OR_PAY',
            DATEADD(MONTH, -1, GETDATE()),
            DATEADD(DAY, -15, GETDATE()),  -- Overdue by 15 days
            'SYSTEM',
            DATEADD(MONTH, -1, GETDATE())
        );
    END
    ELSE
    BEGIN
        INSERT INTO invoice_bulanan (
            nomor_invoice, id_customer, nama_customer, periode_bulan,
            min_contract_vol, delivered_volume, billable_volume,
            harga_per_sm3, subtotal_gas, total_biaya_kirim, total_tagihan,
            sisa_piutang, status_payment, billing_type,
            invoice_date, due_date, created_by, created_date
        )
        VALUES (
            @overdue_invoice_no,
            @test_customer_id,
            @test_customer_name,
            @last_month_int,
            50.0,
            30.0,
            50.0,
            15000,
            750000,
            300000,
            1050000,
            1050000,
            'UNPAID',
            'TAKE_OR_PAY',
            DATEADD(MONTH, -1, GETDATE()),
            DATEADD(DAY, -15, GETDATE()),
            'SYSTEM',
            DATEADD(MONTH, -1, GETDATE())
        );
    END
END
ELSE
    PRINT 'Overdue invoice ' + @overdue_invoice_no + ' already exists, skipping...';

-- Update customer token_aging
UPDATE master_customer
SET token_aging = 'TUNGGAK1',  -- 1 overdue invoice
    current_outstanding = 1050000
WHERE id_customer = @test_customer_id;

PRINT 'Overdue Invoice Created for Customer ID: ' + CAST(@test_customer_id AS VARCHAR);

-- Verify
SELECT 
    c.id_customer,
    c.nama_customer,
    c.token_aging,
    COUNT(i.id_invoice) AS overdue_invoices,
    SUM(i.sisa_piutang) AS total_outstanding
FROM master_customer c
LEFT JOIN invoice_bulanan i ON c.id_customer = i.id_customer
    AND i.status_payment = 'UNPAID'
    AND i.due_date < GETDATE()
WHERE c.id_customer = @test_customer_id
GROUP BY c.id_customer, c.nama_customer, c.token_aging;

-- ========================================
-- STEP 6: INSERT SAMPLE ALERTS
-- ========================================
PRINT 'Step 6: Creating Sample Alerts...';

-- Alert 1: CRITICAL - Tabung Siluman
INSERT INTO alert_system (
    alert_type, alert_level, id_customer, 
    alert_title, alert_message, suggested_action,
    status_alert, is_read, alert_date
)
SELECT TOP 1
    'TABUNG_SILUMAN',
    'CRITICAL',
    c.id_customer,
    'Tabung Siluman Detected - ' + c.nama_customer,
    'Rack ' + t.no_rack + ' telah berada di customer selama ' + 
    CAST(DATEDIFF(DAY, t.tanggal, GETDATE()) AS VARCHAR) + ' hari tanpa konfirmasi pengambilan. ' +
    'Potensi kehilangan revenue: Rp ' + FORMAT(t.volume_sm3_final * c.harga_per_sm3, 'N0'),
    'Hubungi customer segera untuk jadwalkan pengambilan. PIC: ' + c.pic + ', Telp: ' + c.telpon_fax,
    'ACTIVE',
    0,
    GETDATE()
FROM transaksi_pengiriman t
INNER JOIN master_customer c ON t.id_customer = c.id_customer
WHERE DATEDIFF(DAY, t.tanggal, GETDATE()) > 30
  AND t.status_pengiriman = 'ON_DELIVERY';

-- Alert 2: WARNING - Contract Below Minimum
INSERT INTO alert_system (
    alert_type, alert_level, id_customer,
    alert_title, alert_message, suggested_action,
    status_alert, is_read, alert_date
)
SELECT TOP 1
    'CONTRACT',
    'WARNING',
    c.id_customer,
    'Kontrak Belum Terpenuhi - ' + c.nama_customer,
    'Customer baru memenuhi ' + 
    CAST(CAST((ISNULL(l.delivered_volume, 0) / NULLIF(c.min_contract_vol, 0) * 100) AS INT) AS VARCHAR) + 
    '% dari minimum kontrak bulan ' + FORMAT(@current_month_start, 'MMMM yyyy') + 
    ' (Delivered: ' + CAST(ISNULL(l.delivered_volume, 0) AS VARCHAR) + ' Sm³, Min: ' + 
    CAST(c.min_contract_vol AS VARCHAR) + ' Sm³)',
    'Hubungi customer untuk jadwalkan pengiriman tambahan. ' +
    'Racks needed: ' + CAST(CEILING((c.min_contract_vol - ISNULL(l.delivered_volume, 0)) / 
    CASE c.kereta WHEN 'RR' THEN 28.8 WHEN 'RC' THEN 19.2 ELSE 25.0 END) AS VARCHAR),
    'ACTIVE',
    0,
    GETDATE()
FROM master_customer c
LEFT JOIN log_volume_bulanan l ON c.id_customer = l.id_customer 
    AND l.periode_bulan = @periode_int
WHERE c.is_active = 1
  AND c.payment_terms = 'POSTPAID'
  AND ISNULL(l.delivered_volume, 0) < c.min_contract_vol
ORDER BY (c.min_contract_vol - ISNULL(l.delivered_volume, 0)) DESC;

-- Alert 3: INFO - Payment Received
INSERT INTO alert_system (
    alert_type, alert_level, id_customer,
    alert_title, alert_message, suggested_action,
    status_alert, is_read, alert_date
)
VALUES (
    'PAYMENT',
    'INFO',
    NULL,
    'System Ready',
    'Rack Cradle System v3.0 berhasil di-setup dengan ' + 
    CAST((SELECT COUNT(*) FROM master_rack) AS VARCHAR) + ' racks, ' +
    CAST((SELECT COUNT(*) FROM master_customer WHERE payment_terms IS NOT NULL) AS VARCHAR) + ' customers aktif, ' +
    'dan ' + CAST((SELECT COUNT(*) FROM transaksi_pengiriman) AS VARCHAR) + ' transaksi sample.',
    'System siap digunakan. Pastikan semua module ditest sebelum production.',
    'ACTIVE',
    0,
    GETDATE()
);

PRINT 'Sample Alerts Created: 3 alerts';

-- Verify alerts
SELECT 
    alert_type,
    alert_level,
    alert_title,
    LEFT(alert_message, 100) AS alert_message_preview,
    status_alert,
    is_read
FROM alert_system
ORDER BY 
    CASE alert_level 
        WHEN 'CRITICAL' THEN 1
        WHEN 'WARNING' THEN 2
        WHEN 'INFO' THEN 3
    END,
    alert_date DESC;

-- ========================================
-- STEP 7: UPDATE RACK STATUS LOG
-- ========================================
PRINT 'Step 7: Creating Rack Status Logs...';

-- Log for transactions
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'rack_status_log') AND type = 'U')
BEGIN
    INSERT INTO rack_status_log (
        id_rack, status_from, status_to, id_transaksi, keterangan, created_by
    )
    SELECT 
        t.id_rack,
        CASE 
            WHEN t.status_pengiriman = 'DELIVERED' THEN 'DI_CUSTOMER'
            ELSE 'TERSEDIA'
        END,
        CASE 
            WHEN t.status_pengiriman = 'ON_DELIVERY' THEN 'ON_DELIVERY'
            WHEN t.status_pengiriman = 'DELIVERED' THEN 'TERSEDIA'
            ELSE 'ON_DELIVERY'
        END,
        t.id_transaksi,
        'Perubahan status dari transaksi ' + t.nomor_transaksi,
        'SYSTEM'
    FROM transaksi_pengiriman t
    WHERE t.id_rack IS NOT NULL
      AND NOT EXISTS (
          SELECT 1 FROM rack_status_log 
          WHERE id_transaksi = t.id_transaksi
      );
    
    PRINT 'Rack Status Logs Created';
END
ELSE
    PRINT 'WARNING: rack_status_log table not found.';

-- ========================================
-- FINAL VERIFICATION
-- ========================================
PRINT '========================================';
PRINT 'FINAL VERIFICATION:';
PRINT '========================================';

-- Count all records
SELECT 'master_rack' AS table_name, COUNT(*) AS record_count FROM master_rack
UNION ALL
SELECT 'master_customer (with payment)', COUNT(*) FROM master_customer WHERE payment_terms IS NOT NULL
UNION ALL
SELECT 'transaksi_pengiriman', COUNT(*) FROM transaksi_pengiriman
UNION ALL
SELECT 'invoice_bulanan', COUNT(*) FROM invoice_bulanan
UNION ALL
SELECT 'payment_history', COUNT(*) FROM payment_history
UNION ALL
SELECT 'log_volume_bulanan', COUNT(*) FROM log_volume_bulanan
UNION ALL
SELECT 'rack_status_log', COUNT(*) FROM rack_status_log
UNION ALL
SELECT 'alert_system', COUNT(*) FROM alert_system;

-- Dashboard stats
PRINT '========================================';
PRINT 'Dashboard Statistics:';
EXEC sp_get_dashboard_stats_v2 @tanggal = @today;

-- Tabung Siluman Detection
PRINT '========================================';
PRINT 'Tabung Siluman Detection:';
EXEC sp_detect_tabung_siluman @threshold_days = 30;

PRINT '========================================';
PRINT 'Sample Data Insertion COMPLETED!';
PRINT 'System ready for testing.';
PRINT '========================================';
