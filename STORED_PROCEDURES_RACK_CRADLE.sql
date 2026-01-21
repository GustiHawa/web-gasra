-- ========================================
-- STORED PROCEDURES FOR RACK CRADLE SYSTEM
-- Database: UJI_DB
-- Created: 2026-01-21
-- ========================================

USE [UJI_DB]
GO

-- ========================================
-- SP 1: GET DASHBOARD STATISTICS
-- ========================================
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'sp_get_dashboard_stats_v2') AND type = 'P')
    DROP PROCEDURE sp_get_dashboard_stats_v2;
GO

CREATE PROCEDURE sp_get_dashboard_stats_v2
    @tanggal DATE = NULL
AS
BEGIN
    SET NOCOUNT ON;
    
    IF @tanggal IS NULL
        SET @tanggal = CAST(GETDATE() AS DATE);
    
    DECLARE @bulan_ini DATE = DATEFROMPARTS(YEAR(@tanggal), MONTH(@tanggal), 1);
    
    SELECT 
        -- Pengiriman Hari Ini
        (SELECT COUNT(*) FROM transaksi_pengiriman 
         WHERE CAST(tanggal AS DATE) = @tanggal) AS total_pengiriman_hari_ini,
        
        (SELECT ISNULL(SUM(ISNULL(volume_sm3_final, sm3)), 0) FROM transaksi_pengiriman 
         WHERE CAST(tanggal AS DATE) = @tanggal) AS total_sm3_hari_ini,
        
        (SELECT COUNT(DISTINCT ISNULL(c.zona, 'UNKNOWN')) FROM transaksi_pengiriman t
         LEFT JOIN master_customer c ON t.id_customer = c.id_customer
         WHERE CAST(t.tanggal AS DATE) = @tanggal) AS zona_aktif,
        
        -- On-Time Rate
        (SELECT CASE 
            WHEN COUNT(*) = 0 THEN 100.0
            ELSE CAST(SUM(CASE WHEN status_pengiriman = 'DELIVERED' THEN 1 ELSE 0 END) * 100.0 / COUNT(*) AS DECIMAL(5,2))
         END FROM transaksi_pengiriman 
         WHERE CAST(tanggal AS DATE) = @tanggal) AS on_time_rate,
        
        -- Rack Status
        (SELECT COUNT(*) FROM master_rack WHERE status_rack = 'TERSEDIA' AND is_active = 1) AS rack_tersedia,
        (SELECT COUNT(*) FROM master_rack WHERE status_rack = 'FILLING' AND is_active = 1) AS rack_filling,
        (SELECT COUNT(*) FROM master_rack WHERE status_rack = 'ON_DELIVERY' AND is_active = 1) AS rack_on_delivery,
        (SELECT COUNT(*) FROM master_rack WHERE status_rack = 'DI_CUSTOMER' AND is_active = 1) AS rack_di_customer,
        
        -- Monthly Stats
        (SELECT COUNT(*) FROM transaksi_pengiriman 
         WHERE tanggal >= @bulan_ini AND tanggal < DATEADD(MONTH, 1, @bulan_ini)) AS total_pengiriman_bulan_ini,
        
        (SELECT ISNULL(SUM(ISNULL(volume_sm3_final, sm3)), 0) FROM transaksi_pengiriman 
         WHERE tanggal >= @bulan_ini AND tanggal < DATEADD(MONTH, 1, @bulan_ini)) AS total_sm3_bulan_ini,
        
        (SELECT ISNULL(SUM(total_biaya), 0) FROM transaksi_pengiriman 
         WHERE tanggal >= @bulan_ini AND tanggal < DATEADD(MONTH, 1, @bulan_ini)) AS total_revenue_bulan_ini,
        
        -- Alerts
        (SELECT COUNT(*) FROM alert_system 
         WHERE status_alert = 'ACTIVE' AND alert_level = 'CRITICAL') AS critical_alerts,
        
        (SELECT COUNT(*) FROM alert_system 
         WHERE status_alert = 'ACTIVE' AND alert_level = 'WARNING') AS warning_alerts,
        
        -- Tabung Siluman
        (SELECT COUNT(*) FROM transaksi_pengiriman 
         WHERE status_pengiriman IN ('ON_DELIVERY', 'SCHEDULED')
         AND DATEDIFF(DAY, tanggal, GETDATE()) > 30) AS tabung_siluman_count;
END
GO

PRINT 'SP sp_get_dashboard_stats_v2 created successfully';
GO

-- ========================================
-- SP 2: DETECT MISSING RACK (TABUNG SILUMAN)
-- ========================================
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'sp_detect_tabung_siluman') AND type = 'P')
    DROP PROCEDURE sp_detect_tabung_siluman;
GO

CREATE PROCEDURE sp_detect_tabung_siluman
    @threshold_days INT = 30
AS
BEGIN
    SET NOCOUNT ON;
    
    -- Find deliveries without confirmation > threshold days
    SELECT 
        t.id_transaksi,
        t.no_transaksi,
        c.nama_customer,
        t.id_rack,
        t.no_rack,
        r.jenis_rack,
        t.tanggal AS tanggal_kirim,
        t.jam_kirim,
        DATEDIFF(DAY, t.tanggal, GETDATE()) AS days_missing,
        t.tekanan_serah_terima AS tekanan_kirim,
        t.volume_sm3_flowmeter,
        (ISNULL(t.volume_sm3_final, t.sm3) * ISNULL(c.harga_per_sm3, 15000)) AS potential_revenue_loss,
        c.zona,
        c.alamat,
        c.telpon_fax,
        c.pic,
        CASE 
            WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 60 THEN 'CRITICAL'
            WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 45 THEN 'HIGH'
            WHEN DATEDIFF(DAY, t.tanggal, GETDATE()) > 30 THEN 'MEDIUM'
            ELSE 'LOW'
        END AS alert_level
    FROM transaksi_pengiriman t
    INNER JOIN master_customer c ON t.id_customer = c.id_customer
    LEFT JOIN master_rack r ON t.id_rack = r.id_rack
    WHERE t.status_pengiriman IN ('ON_DELIVERY', 'SCHEDULED')
      AND ISNULL(t.tanggal_serah_terima, '9999-12-31') = '9999-12-31'
      AND DATEDIFF(DAY, t.tanggal, GETDATE()) > @threshold_days
    ORDER BY days_missing DESC;
END
GO

PRINT 'SP sp_detect_tabung_siluman created successfully';
GO

-- ========================================
-- SP 3: GENERATE MONTHLY INVOICE
-- ========================================
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'sp_generate_invoice_bulanan') AND type = 'P')
    DROP PROCEDURE sp_generate_invoice_bulanan;
GO

CREATE PROCEDURE sp_generate_invoice_bulanan
    @bulan DATE,  -- Format: 2024-01-01 untuk Januari 2024
    @id_customer INT = NULL,  -- NULL = semua customer
    @created_by NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;
    BEGIN TRY
        BEGIN TRANSACTION;
        
        -- Calculate delivered volume per customer
        DECLARE @invoice_data TABLE (
            id_customer INT,
            nama_customer NVARCHAR(100),
            min_contract_vol DECIMAL(18,2),
            delivered_volume DECIMAL(18,2),
            billable_volume DECIMAL(18,2),
            harga_per_sm3 DECIMAL(18,2),
            subtotal_gas DECIMAL(18,2),
            total_biaya_kirim DECIMAL(18,2),
            total_tagihan DECIMAL(18,2),
            billing_type NVARCHAR(20)
        );
        
        INSERT INTO @invoice_data (id_customer, nama_customer, min_contract_vol, delivered_volume, harga_per_sm3, total_biaya_kirim)
        SELECT 
            c.id_customer,
            c.nama_customer,
            ISNULL(c.min_contract_vol, 0),
            ISNULL(SUM(t.volume_sm3_final), 0),
            ISNULL(c.harga_per_sm3, 15000),
            ISNULL(SUM(t.biaya_kirim), 0)
        FROM master_customer c
        LEFT JOIN transaksi_pengiriman t ON c.id_customer = t.id_customer
            AND YEAR(t.tanggal) = YEAR(@bulan)
            AND MONTH(t.tanggal) = MONTH(@bulan)
            AND t.status_pengiriman IN ('DELIVERED', 'COMPLETED')
        WHERE c.is_active = 1
          AND (@id_customer IS NULL OR c.id_customer = @id_customer)
          AND c.payment_terms = 'POSTPAID'  -- Only postpaid customers
        GROUP BY c.id_customer, c.nama_customer, c.min_contract_vol, c.harga_per_sm3;
        
        -- Apply take-or-pay logic
        UPDATE @invoice_data
        SET billable_volume = CASE 
                WHEN delivered_volume < min_contract_vol AND min_contract_vol > 0 THEN min_contract_vol
                ELSE delivered_volume
            END,
            billing_type = CASE 
                WHEN delivered_volume < min_contract_vol AND min_contract_vol > 0 THEN 'TAKE_OR_PAY'
                ELSE 'ACTUAL_USAGE'
            END;
        
        -- Calculate totals
        UPDATE @invoice_data
        SET subtotal_gas = billable_volume * harga_per_sm3,
            total_tagihan = (billable_volume * harga_per_sm3) + total_biaya_kirim;
        
        -- Insert into invoice_bulanan
        INSERT INTO invoice_bulanan (
            no_invoice, id_customer, nama_customer, periode_bulan,
            min_contract_vol, delivered_volume, billable_volume,
            harga_per_sm3, subtotal_gas, total_biaya_kirim, total_tagihan,
            sisa_piutang, status_payment, billing_type,
            invoice_date, due_date, created_by
        )
        SELECT 
            'INV-' + FORMAT(@bulan, 'yyyyMM') + '-' + RIGHT('0000' + CAST(id_customer AS NVARCHAR), 4),
            id_customer,
            nama_customer,
            @bulan,
            min_contract_vol,
            delivered_volume,
            billable_volume,
            harga_per_sm3,
            subtotal_gas,
            total_biaya_kirim,
            total_tagihan,
            total_tagihan, -- Initial sisa_piutang = total_tagihan
            'UNPAID',
            billing_type,
            GETDATE(),
            DATEADD(DAY, 30, GETDATE()),
            @created_by
        FROM @invoice_data
        WHERE NOT EXISTS (
            SELECT 1 FROM invoice_bulanan 
            WHERE id_customer = [@invoice_data].id_customer 
              AND periode_bulan = @bulan
        );
        
        -- Update log_volume_bulanan
        MERGE INTO log_volume_bulanan AS target
        USING @invoice_data AS source
        ON target.id_customer = source.id_customer AND target.periode_bulan = @bulan
        WHEN MATCHED THEN
            UPDATE SET 
                delivered_volume = source.delivered_volume,
                invoiced_volume = source.billable_volume,
                fulfillment_percentage = CASE 
                    WHEN source.min_contract_vol > 0 THEN (source.delivered_volume / source.min_contract_vol * 100)
                    ELSE 100
                END,
                status_contract = CASE 
                    WHEN source.delivered_volume >= source.min_contract_vol THEN 'FULFILLED'
                    WHEN source.delivered_volume >= source.min_contract_vol * 0.8 THEN 'ON_TRACK'
                    WHEN source.delivered_volume >= source.min_contract_vol * 0.5 THEN 'AT_RISK'
                    ELSE 'BELOW_MIN'
                END,
                updated_date = GETDATE()
        WHEN NOT MATCHED THEN
            INSERT (id_customer, periode_bulan, min_contract_vol, delivered_volume, invoiced_volume, fulfillment_percentage, status_contract)
            VALUES (source.id_customer, @bulan, source.min_contract_vol, source.delivered_volume, source.billable_volume,
                    CASE WHEN source.min_contract_vol > 0 THEN (source.delivered_volume / source.min_contract_vol * 100) ELSE 100 END,
                    CASE 
                        WHEN source.delivered_volume >= source.min_contract_vol THEN 'FULFILLED'
                        WHEN source.delivered_volume >= source.min_contract_vol * 0.8 THEN 'ON_TRACK'
                        WHEN source.delivered_volume >= source.min_contract_vol * 0.5 THEN 'AT_RISK'
                        ELSE 'BELOW_MIN'
                    END);
        
        -- Create alerts for customers below minimum
        INSERT INTO alert_system (alert_type, alert_level, id_customer, alert_title, alert_message, suggested_action)
        SELECT 
            'CONTRACT',
            CASE 
                WHEN delivered_volume < min_contract_vol * 0.5 THEN 'CRITICAL'
                WHEN delivered_volume < min_contract_vol * 0.8 THEN 'WARNING'
                ELSE 'INFO'
            END,
            id_customer,
            'Kontrak Belum Terpenuhi - ' + nama_customer,
            'Customer ' + nama_customer + ' hanya memenuhi ' + 
            CAST(CAST((delivered_volume / NULLIF(min_contract_vol, 0) * 100) AS INT) AS NVARCHAR) + 
            '% dari minimum kontrak bulan ' + FORMAT(@bulan, 'MMMM yyyy') + 
            ' (Delivered: ' + CAST(delivered_volume AS NVARCHAR) + ' Sm³, Min: ' + CAST(min_contract_vol AS NVARCHAR) + ' Sm³)',
            'Hubungi customer untuk jadwalkan pengiriman tambahan. Dikenakan biaya take-or-pay untuk kekurangan volume.'
        FROM @invoice_data
        WHERE delivered_volume < min_contract_vol AND min_contract_vol > 0;
        
        COMMIT TRANSACTION;
        
        -- Return invoice summary
        SELECT 
            no_invoice,
            i.nama_customer,
            i.periode_bulan,
            i.min_contract_vol,
            i.delivered_volume,
            i.billable_volume,
            i.harga_per_sm3,
            i.subtotal_gas,
            i.total_biaya_kirim,
            i.total_tagihan,
            i.billing_type,
            i.invoice_date,
            i.due_date,
            c.payment_terms,
            c.token_aging
        FROM invoice_bulanan i
        INNER JOIN master_customer c ON i.id_customer = c.id_customer
        WHERE i.periode_bulan = @bulan
          AND (@id_customer IS NULL OR i.id_customer = @id_customer)
        ORDER BY i.nama_customer;
        
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION;
        
        DECLARE @ErrorMessage NVARCHAR(4000) = ERROR_MESSAGE();
        RAISERROR (@ErrorMessage, 16, 1);
    END CATCH
END
GO

PRINT 'SP sp_generate_invoice_bulanan created successfully';
GO

-- ========================================
-- SP 4: EARLY WARNING SYSTEM
-- ========================================
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'sp_early_warning_contract') AND type = 'P')
    DROP PROCEDURE sp_early_warning_contract;
GO

CREATE PROCEDURE sp_early_warning_contract
    @days_before_month_end INT = 5
AS
BEGIN
    SET NOCOUNT ON;
    
    DECLARE @current_date DATE = GETDATE();
    DECLARE @end_of_month DATE = EOMONTH(@current_date);
    DECLARE @days_remaining INT = DATEDIFF(DAY, @current_date, @end_of_month);
    DECLARE @current_month DATE = DATEFROMPARTS(YEAR(@current_date), MONTH(@current_date), 1);
    
    -- Only run if within warning period
    IF @days_remaining <= @days_before_month_end
    BEGIN
        SELECT 
            c.id_customer,
            c.nama_customer,
            c.zona,
            c.min_contract_vol,
            ISNULL(SUM(t.volume_sm3_final), 0) AS delivered_volume,
            c.min_contract_vol - ISNULL(SUM(t.volume_sm3_final), 0) AS volume_shortfall,
            CASE 
                WHEN c.min_contract_vol > 0 THEN 
                    CAST(ISNULL(SUM(t.volume_sm3_final), 0) / c.min_contract_vol * 100 AS DECIMAL(5,2))
                ELSE 100
            END AS fulfillment_percentage,
            CEILING((c.min_contract_vol - ISNULL(SUM(t.volume_sm3_final), 0)) / 
                CASE c.kereta 
                    WHEN 'RR' THEN 28.8
                    WHEN 'RC' THEN 19.2
                    ELSE 25.0
                END) AS racks_needed,
            (c.min_contract_vol - ISNULL(SUM(t.volume_sm3_final), 0)) * c.harga_per_sm3 AS potential_revenue,
            CASE 
                WHEN ISNULL(SUM(t.volume_sm3_final), 0) >= c.min_contract_vol THEN 'FULFILLED'
                WHEN ISNULL(SUM(t.volume_sm3_final), 0) >= c.min_contract_vol * 0.8 THEN 'NEAR_FULFILLED'
                WHEN ISNULL(SUM(t.volume_sm3_final), 0) >= c.min_contract_vol * 0.5 THEN 'AT_RISK'
                ELSE 'CRITICAL'
            END AS warning_level,
            c.token_aging,
            c.pic,
            c.telpon_fax,
            @days_remaining AS days_remaining
        FROM master_customer c
        LEFT JOIN transaksi_pengiriman t ON c.id_customer = t.id_customer
            AND YEAR(t.tanggal) = YEAR(@current_date)
            AND MONTH(t.tanggal) = MONTH(@current_date)
            AND t.status_pengiriman IN ('DELIVERED', 'COMPLETED')
        WHERE c.is_active = 1
          AND c.min_contract_vol > 0
          AND c.payment_terms = 'POSTPAID'
        GROUP BY c.id_customer, c.nama_customer, c.zona, c.min_contract_vol, 
                 c.harga_per_sm3, c.kereta, c.token_aging, c.pic, c.telpon_fax
        HAVING ISNULL(SUM(t.volume_sm3_final), 0) < c.min_contract_vol
        ORDER BY fulfillment_percentage, volume_shortfall DESC;
    END
    ELSE
    BEGIN
        SELECT 
            'Masih ' + CAST(@days_remaining AS NVARCHAR) + ' hari sampai akhir bulan. Early warning akan aktif ' + 
            CAST(@days_before_month_end AS NVARCHAR) + ' hari sebelum akhir bulan.' AS message;
    END
END
GO

PRINT 'SP sp_early_warning_contract created successfully';
PRINT '========================================';
PRINT 'All Stored Procedures created successfully!';
PRINT '========================================';
GO
