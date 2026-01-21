-- ========================================
-- RACK CRADLE SYSTEM V3.0 - MASTER INSTALLATION SCRIPT
-- Database: UJI_DB
-- Execution: Copy paste script ini langsung ke SQL Server Management Studio
-- Estimated Time: 2-3 minutes
-- ========================================

USE [UJI_DB]
GO

PRINT '╔════════════════════════════════════════════════════════════════╗';
PRINT '║  RACK CRADLE SYSTEM V3.0 - COMPLETE INSTALLATION              ║';
PRINT '║  Database: UJI_DB                                              ║';
PRINT '║  Date: 2026-01-21                                              ║';
PRINT '╚════════════════════════════════════════════════════════════════╝';
PRINT '';

-- ========================================
-- SECTION 1: ALTER EXISTING TABLES
-- ========================================
PRINT '┌────────────────────────────────────────────────────────────────┐';
PRINT '│ STEP 1: ALTER master_customer (Add Payment & Contract Columns)│';
PRINT '└────────────────────────────────────────────────────────────────┘';

-- Add zona column
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'zona')
BEGIN
    ALTER TABLE master_customer ADD zona VARCHAR(50) NULL;
    PRINT '✓ Added column: zona';
END
ELSE
    PRINT '○ Column exists: zona';

-- Add min_contract_vol
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'min_contract_vol')
BEGIN
    ALTER TABLE master_customer ADD min_contract_vol DECIMAL(18,2) DEFAULT 0;
    PRINT '✓ Added column: min_contract_vol';
END
ELSE
    PRINT '○ Column exists: min_contract_vol';

-- Add max_contract_vol
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'max_contract_vol')
BEGIN
    ALTER TABLE master_customer ADD max_contract_vol DECIMAL(18,2) DEFAULT 0;
    PRINT '✓ Added column: max_contract_vol';
END
ELSE
    PRINT '○ Column exists: max_contract_vol';

-- Add target_contract_vol
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'target_contract_vol')
BEGIN
    ALTER TABLE master_customer ADD target_contract_vol DECIMAL(18,2) DEFAULT 0;
    PRINT '✓ Added column: target_contract_vol';
END
ELSE
    PRINT '○ Column exists: target_contract_vol';

-- Add payment_terms
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'payment_terms')
BEGIN
    ALTER TABLE master_customer ADD payment_terms VARCHAR(20) DEFAULT 'POSTPAID';
    PRINT '✓ Added column: payment_terms';
END
ELSE
    PRINT '○ Column exists: payment_terms';

-- Add token_aging
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'token_aging')
BEGIN
    ALTER TABLE master_customer ADD token_aging VARCHAR(20) DEFAULT 'LUNAS';
    PRINT '✓ Added column: token_aging';
END
ELSE
    PRINT '○ Column exists: token_aging';

-- Add credit_limit
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'credit_limit')
BEGIN
    ALTER TABLE master_customer ADD credit_limit DECIMAL(18,2) DEFAULT 0;
    PRINT '✓ Added column: credit_limit';
END
ELSE
    PRINT '○ Column exists: credit_limit';

-- Add current_outstanding
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'current_outstanding')
BEGIN
    ALTER TABLE master_customer ADD current_outstanding DECIMAL(18,2) DEFAULT 0;
    PRINT '✓ Added column: current_outstanding';
END
ELSE
    PRINT '○ Column exists: current_outstanding';

-- Add pic (Person In Charge) if not exists
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'pic')
BEGIN
    ALTER TABLE master_customer ADD pic NVARCHAR(100) NULL;
    PRINT '✓ Added column: pic';
END
ELSE
    PRINT '○ Column exists: pic';

-- Add telpon_fax if not exists
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'telpon_fax')
BEGIN
    ALTER TABLE master_customer ADD telpon_fax NVARCHAR(50) NULL;
    PRINT '✓ Added column: telpon_fax';
END
ELSE
    PRINT '○ Column exists: telpon_fax';

-- Add kereta (jenis rack: RR/RC) if not exists
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_customer' AND COLUMN_NAME = 'kereta')
BEGIN
    ALTER TABLE master_customer ADD kereta NVARCHAR(10) DEFAULT 'RR';
    PRINT '✓ Added column: kereta';
END
ELSE
    PRINT '○ Column exists: kereta';

PRINT '';
PRINT '┌────────────────────────────────────────────────────────────────┐';
PRINT '│ STEP 2: ALTER transaksi_pengiriman (Add Rack & Volume Columns)│';
PRINT '└────────────────────────────────────────────────────────────────┘';

-- Add id_rack
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'transaksi_pengiriman' AND COLUMN_NAME = 'id_rack')
BEGIN
    ALTER TABLE transaksi_pengiriman ADD id_rack INT NULL;
    PRINT '✓ Added column: id_rack';
END
ELSE
    PRINT '○ Column exists: id_rack';

-- Add no_rack
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'transaksi_pengiriman' AND COLUMN_NAME = 'no_rack')
BEGIN
    ALTER TABLE transaksi_pengiriman ADD no_rack VARCHAR(50) NULL;
    PRINT '✓ Added column: no_rack';
END
ELSE
    PRINT '○ Column exists: no_rack';

-- Add volume_sm3_flowmeter
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'transaksi_pengiriman' AND COLUMN_NAME = 'volume_sm3_flowmeter')
BEGIN
    ALTER TABLE transaksi_pengiriman ADD volume_sm3_flowmeter DECIMAL(18,2) NULL;
    PRINT '✓ Added column: volume_sm3_flowmeter';
END
ELSE
    PRINT '○ Column exists: volume_sm3_flowmeter';

-- Add volume_sm3_final
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'transaksi_pengiriman' AND COLUMN_NAME = 'volume_sm3_final')
BEGIN
    ALTER TABLE transaksi_pengiriman ADD volume_sm3_final DECIMAL(18,2) NULL;
    PRINT '✓ Added column: volume_sm3_final';
END
ELSE
    PRINT '○ Column exists: volume_sm3_final';

-- Add tekanan_serah_terima
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'transaksi_pengiriman' AND COLUMN_NAME = 'tekanan_serah_terima')
BEGIN
    ALTER TABLE transaksi_pengiriman ADD tekanan_serah_terima DECIMAL(10,2) NULL;
    PRINT '✓ Added column: tekanan_serah_terima';
END
ELSE
    PRINT '○ Column exists: tekanan_serah_terima';

-- Add tanggal_serah_terima
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'transaksi_pengiriman' AND COLUMN_NAME = 'tanggal_serah_terima')
BEGIN
    ALTER TABLE transaksi_pengiriman ADD tanggal_serah_terima DATETIME NULL;
    PRINT '✓ Added column: tanggal_serah_terima';
END
ELSE
    PRINT '○ Column exists: tanggal_serah_terima';

-- Add keterangan
IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'transaksi_pengiriman' AND COLUMN_NAME = 'keterangan')
BEGIN
    ALTER TABLE transaksi_pengiriman ADD keterangan TEXT NULL;
    PRINT '✓ Added column: keterangan';
END
ELSE
    PRINT '○ Column exists: keterangan';

-- Modify id_rc to allow NULL (if exists and NOT NULL)
IF EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'transaksi_pengiriman' AND COLUMN_NAME = 'id_rc' AND IS_NULLABLE = 'NO')
BEGIN
    ALTER TABLE transaksi_pengiriman ALTER COLUMN id_rc INT NULL;
    PRINT '✓ Modified column: id_rc (allow NULL)';
END
ELSE IF EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'transaksi_pengiriman' AND COLUMN_NAME = 'id_rc')
    PRINT '○ Column already nullable: id_rc';
ELSE
    PRINT '○ Column not found: id_rc';

GO

PRINT '';
PRINT '┌────────────────────────────────────────────────────────────────┐';
PRINT '│ STEP 2B: ALTER master_rack (Add missing columns)              │';
PRINT '└────────────────────────────────────────────────────────────────┘';

-- Add missing columns to existing master_rack table
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'master_rack') AND type = 'U')
BEGIN
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_rack' AND COLUMN_NAME = 'jenis_rack')
    BEGIN
        ALTER TABLE master_rack ADD jenis_rack VARCHAR(10) DEFAULT 'RR';
        PRINT '✓ Added column: master_rack.jenis_rack';
    END
    ELSE
        PRINT '○ Column exists: master_rack.jenis_rack';
    
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_rack' AND COLUMN_NAME = 'kapasitas_m3')
    BEGIN
        ALTER TABLE master_rack ADD kapasitas_m3 DECIMAL(10,2) DEFAULT 0;
        PRINT '✓ Added column: master_rack.kapasitas_m3';
    END
    ELSE
        PRINT '○ Column exists: master_rack.kapasitas_m3';
    
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_rack' AND COLUMN_NAME = 'tekanan_terakhir')
    BEGIN
        ALTER TABLE master_rack ADD tekanan_terakhir DECIMAL(10,2) DEFAULT 0;
        PRINT '✓ Added column: master_rack.tekanan_terakhir';
    END
    ELSE
        PRINT '○ Column exists: master_rack.tekanan_terakhir';
    
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_rack' AND COLUMN_NAME = 'tanggal_filling_terakhir')
    BEGIN
        ALTER TABLE master_rack ADD tanggal_filling_terakhir DATETIME NULL;
        PRINT '✓ Added column: master_rack.tanggal_filling_terakhir';
    END
    ELSE
        PRINT '○ Column exists: master_rack.tanggal_filling_terakhir';
    
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'master_rack' AND COLUMN_NAME = 'volume_sm3_estimated')
    BEGIN
        ALTER TABLE master_rack ADD volume_sm3_estimated DECIMAL(18,2) DEFAULT 0;
        PRINT '✓ Added column: master_rack.volume_sm3_estimated';
    END
    ELSE
        PRINT '○ Column exists: master_rack.volume_sm3_estimated';
END
ELSE
    PRINT '○ Table master_rack will be created in next step';

GO

PRINT '';
PRINT '┌────────────────────────────────────────────────────────────────┐';
PRINT '│ STEP 2C: ALTER rack_status_log (Add missing columns)          │';
PRINT '└────────────────────────────────────────────────────────────────┘';

-- Add missing columns to existing rack_status_log table
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'rack_status_log') AND type = 'U')
BEGIN
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'rack_status_log' AND COLUMN_NAME = 'status_from')
    BEGIN
        ALTER TABLE rack_status_log ADD status_from VARCHAR(20) NULL;
        PRINT '✓ Added column: rack_status_log.status_from';
    END
    ELSE
        PRINT '○ Column exists: rack_status_log.status_from';
    
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'rack_status_log' AND COLUMN_NAME = 'status_to')
    BEGIN
        ALTER TABLE rack_status_log ADD status_to VARCHAR(20) NULL;
        PRINT '✓ Added column: rack_status_log.status_to';
    END
    ELSE
        PRINT '○ Column exists: rack_status_log.status_to';
    
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'rack_status_log' AND COLUMN_NAME = 'id_transaksi')
    BEGIN
        ALTER TABLE rack_status_log ADD id_transaksi INT NULL;
        PRINT '✓ Added column: rack_status_log.id_transaksi';
    END
    ELSE
        PRINT '○ Column exists: rack_status_log.id_transaksi';
    
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'rack_status_log' AND COLUMN_NAME = 'tanggal_perubahan')
    BEGIN
        ALTER TABLE rack_status_log ADD tanggal_perubahan DATETIME DEFAULT GETDATE();
        PRINT '✓ Added column: rack_status_log.tanggal_perubahan';
    END
    ELSE
        PRINT '○ Column exists: rack_status_log.tanggal_perubahan';
    
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'rack_status_log' AND COLUMN_NAME = 'keterangan')
    BEGIN
        ALTER TABLE rack_status_log ADD keterangan TEXT NULL;
        PRINT '✓ Added column: rack_status_log.keterangan';
    END
    ELSE
        PRINT '○ Column exists: rack_status_log.keterangan';
    
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'rack_status_log' AND COLUMN_NAME = 'created_by')
    BEGIN
        ALTER TABLE rack_status_log ADD created_by VARCHAR(50) NULL;
        PRINT '✓ Added column: rack_status_log.created_by';
    END
    ELSE
        PRINT '○ Column exists: rack_status_log.created_by';
END
ELSE
    PRINT '○ Table rack_status_log will be created in next step';

GO

PRINT '';
PRINT '┌────────────────────────────────────────────────────────────────┐';
PRINT '│ STEP 2D: ALTER invoice_bulanan (Add missing columns)          │';
PRINT '└────────────────────────────────────────────────────────────────┘';

-- Add missing columns to existing invoice_bulanan table
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'invoice_bulanan') AND type = 'U')
BEGIN
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'nomor_invoice')
    BEGIN
        ALTER TABLE invoice_bulanan ADD nomor_invoice VARCHAR(50) NULL;
        PRINT '✓ Added column: invoice_bulanan.nomor_invoice';
    END
    ELSE PRINT '○ Column exists: invoice_bulanan.nomor_invoice';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'nama_customer')
    BEGIN
        ALTER TABLE invoice_bulanan ADD nama_customer NVARCHAR(100) NULL;
        PRINT '✓ Added column: invoice_bulanan.nama_customer';
    END
    ELSE PRINT '○ Column exists: invoice_bulanan.nama_customer';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'delivered_volume')
    BEGIN
        ALTER TABLE invoice_bulanan ADD delivered_volume DECIMAL(18,2) DEFAULT 0;
        PRINT '✓ Added column: invoice_bulanan.delivered_volume';
    END
    ELSE PRINT '○ Column exists: invoice_bulanan.delivered_volume';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'billable_volume')
    BEGIN
        ALTER TABLE invoice_bulanan ADD billable_volume DECIMAL(18,2) DEFAULT 0;
        PRINT '✓ Added column: invoice_bulanan.billable_volume';
    END
    ELSE PRINT '○ Column exists: invoice_bulanan.billable_volume';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'billing_type')
    BEGIN
        ALTER TABLE invoice_bulanan ADD billing_type VARCHAR(20) DEFAULT 'ACTUAL_USAGE';
        PRINT '✓ Added column: invoice_bulanan.billing_type';
    END
    ELSE PRINT '○ Column exists: invoice_bulanan.billing_type';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'invoice_date')
    BEGIN
        ALTER TABLE invoice_bulanan ADD invoice_date DATETIME DEFAULT GETDATE();
        PRINT '✓ Added column: invoice_bulanan.invoice_date';
    END
    ELSE PRINT '○ Column exists: invoice_bulanan.invoice_date';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'due_date')
    BEGIN
        ALTER TABLE invoice_bulanan ADD due_date DATETIME NULL;
        PRINT '✓ Added column: invoice_bulanan.due_date';
    END
    ELSE PRINT '○ Column exists: invoice_bulanan.due_date';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'total_tagihan')
    BEGIN
        ALTER TABLE invoice_bulanan ADD total_tagihan DECIMAL(18,2) DEFAULT 0;
        PRINT '✓ Added column: invoice_bulanan.total_tagihan';
    END
    ELSE PRINT '○ Column exists: invoice_bulanan.total_tagihan';

    -- Simply ensure periode_bulan exists as DATE - skip conversion if already correct type
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'periode_bulan')
    BEGIN
        ALTER TABLE invoice_bulanan ADD periode_bulan DATE NULL;
        PRINT '✓ Added column: invoice_bulanan.periode_bulan';
    END
    ELSE PRINT '○ Column exists: invoice_bulanan.periode_bulan';
    
    -- Allow NULL for periode_tahun (if exists and NOT NULL)
    IF EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'periode_tahun' AND IS_NULLABLE = 'NO')
    BEGIN
        ALTER TABLE invoice_bulanan ALTER COLUMN periode_tahun INT NULL;
        PRINT '✓ Modified column: invoice_bulanan.periode_tahun (allow NULL)';
    END
    ELSE IF EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'periode_tahun')
        PRINT '○ Column already nullable: periode_tahun';
    ELSE
        PRINT '○ Column not found: periode_tahun';
END
ELSE
    PRINT '○ Table invoice_bulanan will be created in next step';

GO

PRINT '';
PRINT '┌────────────────────────────────────────────────────────────────┐';
PRINT '│ STEP 2E: ALTER log_volume_bulanan (Add missing columns)       │';
PRINT '└────────────────────────────────────────────────────────────────┘';

-- Add missing columns to existing log_volume_bulanan table
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'log_volume_bulanan') AND type = 'U')
BEGIN
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'log_volume_bulanan' AND COLUMN_NAME = 'delivered_volume')
    BEGIN
        ALTER TABLE log_volume_bulanan ADD delivered_volume DECIMAL(18,2) DEFAULT 0;
        PRINT '✓ Added column: log_volume_bulanan.delivered_volume';
    END
    ELSE PRINT '○ Column exists: log_volume_bulanan.delivered_volume';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'log_volume_bulanan' AND COLUMN_NAME = 'invoiced_volume')
    BEGIN
        ALTER TABLE log_volume_bulanan ADD invoiced_volume DECIMAL(18,2) DEFAULT 0;
        PRINT '✓ Added column: log_volume_bulanan.invoiced_volume';
    END
    ELSE PRINT '○ Column exists: log_volume_bulanan.invoiced_volume';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'log_volume_bulanan' AND COLUMN_NAME = 'fulfillment_percentage')
    BEGIN
        ALTER TABLE log_volume_bulanan ADD fulfillment_percentage DECIMAL(5,2) DEFAULT 0;
        PRINT '✓ Added column: log_volume_bulanan.fulfillment_percentage';
    END
    ELSE PRINT '○ Column exists: log_volume_bulanan.fulfillment_percentage';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'log_volume_bulanan' AND COLUMN_NAME = 'status_contract')
    BEGIN
        ALTER TABLE log_volume_bulanan ADD status_contract VARCHAR(20) DEFAULT 'PENDING';
        PRINT '✓ Added column: log_volume_bulanan.status_contract';
    END
    ELSE PRINT '○ Column exists: log_volume_bulanan.status_contract';

    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'log_volume_bulanan' AND COLUMN_NAME = 'updated_date')
    BEGIN
        ALTER TABLE log_volume_bulanan ADD updated_date DATETIME NULL;
        PRINT '✓ Added column: log_volume_bulanan.updated_date';
    END
    ELSE PRINT '○ Column exists: log_volume_bulanan.updated_date';

    -- Simply ensure periode_bulan exists as DATE - skip conversion if already correct type
    IF NOT EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'log_volume_bulanan' AND COLUMN_NAME = 'periode_bulan')
    BEGIN
        ALTER TABLE log_volume_bulanan ADD periode_bulan DATE NULL;
        PRINT '✓ Added column: log_volume_bulanan.periode_bulan';
    END
    ELSE PRINT '○ Column exists: log_volume_bulanan.periode_bulan';
    
    -- Allow NULL for periode_tahun (if exists and NOT NULL)
    IF EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'log_volume_bulanan' AND COLUMN_NAME = 'periode_tahun' AND IS_NULLABLE = 'NO')
    BEGIN
        ALTER TABLE log_volume_bulanan ALTER COLUMN periode_tahun INT NULL;
        PRINT '✓ Modified column: log_volume_bulanan.periode_tahun (allow NULL)';
    END
    ELSE IF EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'log_volume_bulanan' AND COLUMN_NAME = 'periode_tahun')
        PRINT '○ Column already nullable: log_volume_bulanan.periode_tahun';
    ELSE
        PRINT '○ Column not found: log_volume_bulanan.periode_tahun';
END
ELSE
    PRINT '○ Table log_volume_bulanan will be created in next step';

GO

-- ========================================
-- SECTION 2: CREATE NEW TABLES
-- ========================================
PRINT '';
PRINT '┌────────────────────────────────────────────────────────────────┐';
PRINT '│ STEP 3: CREATE NEW TABLES (6 Tables)                          │';
PRINT '└────────────────────────────────────────────────────────────────┘';

-- Table 1: master_rack
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'master_rack') AND type = 'U')
BEGIN
    CREATE TABLE master_rack (
        id_rack INT IDENTITY(1,1) PRIMARY KEY,
        no_rack VARCHAR(50) NOT NULL UNIQUE,
        jenis_rack VARCHAR(10) NOT NULL,
        kapasitas_m3 DECIMAL(10,2) NOT NULL,
        status_rack VARCHAR(20) DEFAULT 'TERSEDIA',
        tekanan_terakhir DECIMAL(10,2) DEFAULT 0,
        tanggal_filling_terakhir DATETIME NULL,
        volume_sm3_estimated DECIMAL(18,2) DEFAULT 0,
        is_active BIT DEFAULT 1,
        created_date DATETIME DEFAULT GETDATE(),
        updated_date DATETIME NULL
    );
    PRINT '✓ Created table: master_rack';
END
ELSE
    PRINT '○ Table exists: master_rack';

-- Table 2: invoice_bulanan
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'invoice_bulanan') AND type = 'U')
BEGIN
    CREATE TABLE invoice_bulanan (
        id_invoice INT IDENTITY(1,1) PRIMARY KEY,
        nomor_invoice VARCHAR(50) NOT NULL UNIQUE,
        id_customer INT NOT NULL,
        nama_customer NVARCHAR(100) NOT NULL,
        periode_bulan DATE NOT NULL,
        min_contract_vol DECIMAL(18,2) DEFAULT 0,
        delivered_volume DECIMAL(18,2) DEFAULT 0,
        billable_volume DECIMAL(18,2) DEFAULT 0,
        harga_per_sm3 DECIMAL(18,2) DEFAULT 0,
        subtotal_gas DECIMAL(18,2) DEFAULT 0,
        total_biaya_kirim DECIMAL(18,2) DEFAULT 0,
        total_tagihan DECIMAL(18,2) DEFAULT 0,
        sisa_piutang DECIMAL(18,2) DEFAULT 0,
        status_payment VARCHAR(20) DEFAULT 'UNPAID',
        billing_type VARCHAR(20) DEFAULT 'ACTUAL_USAGE',
        invoice_date DATETIME DEFAULT GETDATE(),
        due_date DATETIME NULL,
        payment_date DATETIME NULL,
        created_by VARCHAR(50) NULL,
        created_date DATETIME DEFAULT GETDATE(),
        updated_date DATETIME NULL
    );
    PRINT '✓ Created table: invoice_bulanan';
END
ELSE
    PRINT '○ Table exists: invoice_bulanan';

-- Table 3: payment_history
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'payment_history') AND type = 'U')
BEGIN
    CREATE TABLE payment_history (
        id_payment INT IDENTITY(1,1) PRIMARY KEY,
        id_invoice INT NOT NULL,
        payment_date DATE NOT NULL,
        payment_amount DECIMAL(18,2) NOT NULL,
        payment_method VARCHAR(50) NULL,
        payment_reference VARCHAR(100) NULL,
        keterangan TEXT NULL,
        created_by VARCHAR(50) NULL,
        created_date DATETIME DEFAULT GETDATE()
    );
    PRINT '✓ Created table: payment_history';
END
ELSE
    PRINT '○ Table exists: payment_history';

-- Table 4: log_volume_bulanan
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'log_volume_bulanan') AND type = 'U')
BEGIN
    CREATE TABLE log_volume_bulanan (
        id_log INT IDENTITY(1,1) PRIMARY KEY,
        id_customer INT NOT NULL,
        periode_bulan DATE NOT NULL,
        min_contract_vol DECIMAL(18,2) DEFAULT 0,
        delivered_volume DECIMAL(18,2) DEFAULT 0,
        invoiced_volume DECIMAL(18,2) DEFAULT 0,
        fulfillment_percentage DECIMAL(5,2) DEFAULT 0,
        status_contract VARCHAR(20) DEFAULT 'PENDING',
        created_date DATETIME DEFAULT GETDATE(),
        updated_date DATETIME NULL
    );
    PRINT '✓ Created table: log_volume_bulanan';
END
ELSE
    PRINT '○ Table exists: log_volume_bulanan';

-- Table 5: rack_status_log
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'rack_status_log') AND type = 'U')
BEGIN
    CREATE TABLE rack_status_log (
        id_log INT IDENTITY(1,1) PRIMARY KEY,
        id_rack INT NOT NULL,
        status_from VARCHAR(20) NULL,
        status_to VARCHAR(20) NOT NULL,
        id_transaksi INT NULL,
        tanggal_perubahan DATETIME DEFAULT GETDATE(),
        keterangan TEXT NULL,
        created_by VARCHAR(50) NULL
    );
    PRINT '✓ Created table: rack_status_log';
END
ELSE
    PRINT '○ Table exists: rack_status_log';

-- Table 6: alert_system
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'alert_system') AND type = 'U')
BEGIN
    CREATE TABLE alert_system (
        id_alert INT IDENTITY(1,1) PRIMARY KEY,
        alert_type VARCHAR(50) NOT NULL,
        alert_level VARCHAR(20) NOT NULL,
        id_customer INT NULL,
        alert_title NVARCHAR(200) NOT NULL,
        alert_message NVARCHAR(MAX) NULL,
        suggested_action NVARCHAR(MAX) NULL,
        status_alert VARCHAR(20) DEFAULT 'ACTIVE',
        is_read BIT DEFAULT 0,
        alert_date DATETIME DEFAULT GETDATE(),
        resolved_date DATETIME NULL,
        resolved_by VARCHAR(50) NULL,
        resolution_notes TEXT NULL
    );
    PRINT '✓ Created table: alert_system';
END
ELSE
    PRINT '○ Table exists: alert_system';

GO

-- ========================================
-- SECTION 3: CREATE INDEXES
-- ========================================
PRINT '';
PRINT '┌────────────────────────────────────────────────────────────────┐';
PRINT '│ STEP 4: CREATE INDEXES (9 Indexes)                            │';
PRINT '└────────────────────────────────────────────────────────────────┘';

-- Index 1: invoice_bulanan - customer & periode
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_invoice_customer_periode')
BEGIN
    CREATE INDEX IX_invoice_customer_periode ON invoice_bulanan(id_customer, periode_bulan);
    PRINT '✓ Created index: IX_invoice_customer_periode';
END
ELSE
    PRINT '○ Index exists: IX_invoice_customer_periode';

-- Index 2: invoice_bulanan - status_payment
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_invoice_status')
BEGIN
    CREATE INDEX IX_invoice_status ON invoice_bulanan(status_payment);
    PRINT '✓ Created index: IX_invoice_status';
END
ELSE
    PRINT '○ Index exists: IX_invoice_status';

-- Index 3: payment_history - invoice
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_payment_invoice')
BEGIN
    CREATE INDEX IX_payment_invoice ON payment_history(id_invoice);
    PRINT '✓ Created index: IX_payment_invoice';
END
ELSE
    PRINT '○ Index exists: IX_payment_invoice';

-- Index 4: log_volume_bulanan - customer & periode
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_log_volume_customer_periode')
BEGIN
    CREATE INDEX IX_log_volume_customer_periode ON log_volume_bulanan(id_customer, periode_bulan);
    PRINT '✓ Created index: IX_log_volume_customer_periode';
END
ELSE
    PRINT '○ Index exists: IX_log_volume_customer_periode';

-- Index 5: rack_status_log - rack
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_rack_log_rack')
BEGIN
    CREATE INDEX IX_rack_log_rack ON rack_status_log(id_rack);
    PRINT '✓ Created index: IX_rack_log_rack';
END
ELSE
    PRINT '○ Index exists: IX_rack_log_rack';

-- Index 6: rack_status_log - transaction
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_rack_log_transaksi')
BEGIN
    CREATE INDEX IX_rack_log_transaksi ON rack_status_log(id_transaksi);
    PRINT '✓ Created index: IX_rack_log_transaksi';
END
ELSE
    PRINT '○ Index exists: IX_rack_log_transaksi';

-- Index 7: alert_system - status
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_alert_status')
BEGIN
    CREATE INDEX IX_alert_status ON alert_system(status_alert);
    PRINT '✓ Created index: IX_alert_status';
END
ELSE
    PRINT '○ Index exists: IX_alert_status';

-- Index 8: alert_system - customer
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_alert_customer')
BEGIN
    CREATE INDEX IX_alert_customer ON alert_system(id_customer);
    PRINT '✓ Created index: IX_alert_customer';
END
ELSE
    PRINT '○ Index exists: IX_alert_customer';

-- Index 9: master_rack - status
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_rack_status')
BEGIN
    CREATE INDEX IX_rack_status ON master_rack(status_rack);
    PRINT '✓ Created index: IX_rack_status';
END
ELSE
    PRINT '○ Index exists: IX_rack_status';

GO

-- ========================================
-- SECTION 4: CREATE STORED PROCEDURES
-- ========================================
PRINT '';
PRINT '┌────────────────────────────────────────────────────────────────┐';
PRINT '│ STEP 5: CREATE STORED PROCEDURES (4 Procedures)               │';
PRINT '└────────────────────────────────────────────────────────────────┘';

-- SP 1: sp_get_dashboard_stats_v2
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
PRINT '✓ Created procedure: sp_get_dashboard_stats_v2';

-- SP 2: sp_detect_tabung_siluman
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'sp_detect_tabung_siluman') AND type = 'P')
    DROP PROCEDURE sp_detect_tabung_siluman;
GO

CREATE PROCEDURE sp_detect_tabung_siluman
    @threshold_days INT = 30
AS
BEGIN
    SET NOCOUNT ON;
    
    SELECT 
        t.id_transaksi,
        t.nomor_transaksi,
        c.nama_customer,
        t.id_rack,
        t.no_rack,
        ISNULL(r.jenis_rack, 'UNKNOWN') AS jenis_rack,
        t.tanggal AS tanggal_kirim,
        t.jam_kirim,
        DATEDIFF(DAY, t.tanggal, GETDATE()) AS days_missing,
        t.tekanan_serah_terima AS tekanan_kirim,
        t.volume_sm3_flowmeter,
        (ISNULL(t.volume_sm3_final, t.sm3) * ISNULL(c.harga_per_sm3, 15000)) AS potential_revenue_loss,
        ISNULL(c.zona, c.kota) AS zona,
        c.alamat,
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
PRINT '✓ Created procedure: sp_detect_tabung_siluman';

-- SP 3: sp_generate_invoice_bulanan
IF EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'sp_generate_invoice_bulanan') AND type = 'P')
    DROP PROCEDURE sp_generate_invoice_bulanan;
GO

CREATE PROCEDURE sp_generate_invoice_bulanan
    @bulan DATE,
    @id_customer INT = NULL,
    @created_by NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;
    BEGIN TRY
        BEGIN TRANSACTION;
        
        -- Convert DATE to INT format YYYYMM for compatibility with existing INT columns
        DECLARE @periode_int INT = YEAR(@bulan) * 100 + MONTH(@bulan);
        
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
            ISNULL(SUM(ISNULL(t.volume_sm3_final, t.sm3)), 0),
            ISNULL(c.harga_per_sm3, 15000),
            ISNULL(SUM(t.biaya_kirim), 0)
        FROM master_customer c
        LEFT JOIN transaksi_pengiriman t ON c.id_customer = t.id_customer
            AND YEAR(t.tanggal) = YEAR(@bulan)
            AND MONTH(t.tanggal) = MONTH(@bulan)
            AND t.status_pengiriman IN ('DELIVERED', 'COMPLETED')
        WHERE c.is_active = 1
          AND (@id_customer IS NULL OR c.id_customer = @id_customer)
          AND c.payment_terms = 'POSTPAID'
        GROUP BY c.id_customer, c.nama_customer, c.min_contract_vol, c.harga_per_sm3;
        
        UPDATE @invoice_data
        SET billable_volume = CASE 
                WHEN delivered_volume < min_contract_vol AND min_contract_vol > 0 THEN min_contract_vol
                ELSE delivered_volume
            END,
            billing_type = CASE 
                WHEN delivered_volume < min_contract_vol AND min_contract_vol > 0 THEN 'TAKE_OR_PAY'
                ELSE 'ACTUAL_USAGE'
            END;
        
        UPDATE @invoice_data
        SET subtotal_gas = billable_volume * harga_per_sm3,
            total_tagihan = (billable_volume * harga_per_sm3) + total_biaya_kirim;
        
        -- Check if periode_tahun column exists
        DECLARE @has_periode_tahun BIT = 0;
        IF EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'invoice_bulanan' AND COLUMN_NAME = 'periode_tahun')
            SET @has_periode_tahun = 1;
        
        IF @has_periode_tahun = 1
        BEGIN
            INSERT INTO invoice_bulanan (
                nomor_invoice, id_customer, nama_customer, periode_bulan, periode_tahun,
                min_contract_vol, delivered_volume, billable_volume,
                harga_per_sm3, subtotal_gas, total_biaya_kirim, total_tagihan,
                sisa_piutang, status_payment, billing_type,
                invoice_date, due_date, created_by
            )
            SELECT 
                'INV-' + FORMAT(@bulan, 'yyyyMM') + '-' + RIGHT('0000' + CAST(inv.id_customer AS NVARCHAR), 4),
                inv.id_customer,
                inv.nama_customer,
                @periode_int,
                YEAR(@bulan),
                inv.min_contract_vol,
                inv.delivered_volume,
                inv.billable_volume,
                inv.harga_per_sm3,
                inv.subtotal_gas,
                inv.total_biaya_kirim,
                inv.total_tagihan,
                inv.total_tagihan,
                'UNPAID',
                inv.billing_type,
                GETDATE(),
                DATEADD(DAY, 30, GETDATE()),
                @created_by
            FROM @invoice_data inv
            WHERE NOT EXISTS (
                SELECT 1 FROM invoice_bulanan 
                WHERE id_customer = inv.id_customer 
                  AND periode_bulan = @periode_int
            );
        END
        ELSE
        BEGIN
            INSERT INTO invoice_bulanan (
                nomor_invoice, id_customer, nama_customer, periode_bulan,
                min_contract_vol, delivered_volume, billable_volume,
                harga_per_sm3, subtotal_gas, total_biaya_kirim, total_tagihan,
                sisa_piutang, status_payment, billing_type,
                invoice_date, due_date, created_by
            )
            SELECT 
                'INV-' + FORMAT(@bulan, 'yyyyMM') + '-' + RIGHT('0000' + CAST(inv.id_customer AS NVARCHAR), 4),
                inv.id_customer,
                inv.nama_customer,
                @periode_int,
                inv.min_contract_vol,
                inv.delivered_volume,
                inv.billable_volume,
                inv.harga_per_sm3,
                inv.subtotal_gas,
                inv.total_biaya_kirim,
                inv.total_tagihan,
                inv.total_tagihan,
                'UNPAID',
                inv.billing_type,
                GETDATE(),
                DATEADD(DAY, 30, GETDATE()),
                @created_by
            FROM @invoice_data inv
            WHERE NOT EXISTS (
                SELECT 1 FROM invoice_bulanan 
                WHERE id_customer = inv.id_customer 
                  AND periode_bulan = @periode_int
            );
        END
        
        
        -- Check if periode_tahun exists in log_volume_bulanan
        DECLARE @has_periode_tahun_log BIT = 0;
        IF EXISTS (SELECT * FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'log_volume_bulanan' AND COLUMN_NAME = 'periode_tahun')
            SET @has_periode_tahun_log = 1;
        
        -- MERGE with or without periode_tahun
        MERGE INTO log_volume_bulanan AS target
        USING (
            SELECT 
                id_customer,
                min_contract_vol,
                delivered_volume,
                billable_volume
            FROM @invoice_data
        ) AS source
        ON target.id_customer = source.id_customer 
           AND target.periode_bulan = @periode_int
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
            VALUES (source.id_customer, @periode_int, source.min_contract_vol, source.delivered_volume, source.billable_volume,
                    CASE WHEN source.min_contract_vol > 0 THEN (source.delivered_volume / source.min_contract_vol * 100) ELSE 100 END,
                    CASE 
                        WHEN source.delivered_volume >= source.min_contract_vol THEN 'FULFILLED'
                        WHEN source.delivered_volume >= source.min_contract_vol * 0.8 THEN 'ON_TRACK'
                        WHEN source.delivered_volume >= source.min_contract_vol * 0.5 THEN 'AT_RISK'
                        ELSE 'BELOW_MIN'
                    END);
        
        INSERT INTO alert_system (alert_type, alert_level, id_customer, alert_title, alert_message, suggested_action)
        SELECT 
            'CONTRACT',
            CASE 
                WHEN inv.delivered_volume < inv.min_contract_vol * 0.5 THEN 'CRITICAL'
                WHEN inv.delivered_volume < inv.min_contract_vol * 0.8 THEN 'WARNING'
                ELSE 'INFO'
            END,
            inv.id_customer,
            'Kontrak Belum Terpenuhi - ' + inv.nama_customer,
            'Customer ' + inv.nama_customer + ' hanya memenuhi ' + 
            CAST(CAST((inv.delivered_volume / NULLIF(inv.min_contract_vol, 0) * 100) AS INT) AS NVARCHAR) + 
            '% dari minimum kontrak bulan ' + FORMAT(@bulan, 'MMMM yyyy') + 
            ' (Delivered: ' + CAST(inv.delivered_volume AS NVARCHAR) + ' Sm³, Min: ' + CAST(inv.min_contract_vol AS NVARCHAR) + ' Sm³)',
            'Hubungi customer untuk jadwalkan pengiriman tambahan. Dikenakan biaya take-or-pay untuk kekurangan volume.'
        FROM @invoice_data inv
        WHERE inv.delivered_volume < inv.min_contract_vol AND inv.min_contract_vol > 0;
        
        COMMIT TRANSACTION;
        
        SELECT 
            nomor_invoice,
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
        WHERE i.periode_bulan = @periode_int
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
PRINT '✓ Created procedure: sp_generate_invoice_bulanan';

-- SP 4: sp_early_warning_contract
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
    
    IF @days_remaining <= @days_before_month_end
    BEGIN
        SELECT 
            c.id_customer,
            c.nama_customer,
            c.zona,
            c.min_contract_vol,
            ISNULL(SUM(ISNULL(t.volume_sm3_final, t.sm3)), 0) AS delivered_volume,
            c.min_contract_vol - ISNULL(SUM(ISNULL(t.volume_sm3_final, t.sm3)), 0) AS volume_shortfall,
            CASE 
                WHEN c.min_contract_vol > 0 THEN 
                    CAST(ISNULL(SUM(ISNULL(t.volume_sm3_final, t.sm3)), 0) / c.min_contract_vol * 100 AS DECIMAL(5,2))
                ELSE 100
            END AS fulfillment_percentage,
            CEILING((c.min_contract_vol - ISNULL(SUM(ISNULL(t.volume_sm3_final, t.sm3)), 0)) / 25.0) AS racks_needed,
            (c.min_contract_vol - ISNULL(SUM(ISNULL(t.volume_sm3_final, t.sm3)), 0)) * c.harga_per_sm3 AS potential_revenue,
            CASE 
                WHEN ISNULL(SUM(ISNULL(t.volume_sm3_final, t.sm3)), 0) >= c.min_contract_vol THEN 'FULFILLED'
                WHEN ISNULL(SUM(ISNULL(t.volume_sm3_final, t.sm3)), 0) >= c.min_contract_vol * 0.8 THEN 'NEAR_FULFILLED'
                WHEN ISNULL(SUM(ISNULL(t.volume_sm3_final, t.sm3)), 0) >= c.min_contract_vol * 0.5 THEN 'AT_RISK'
                ELSE 'CRITICAL'
            END AS warning_level,
            c.token_aging,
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
                 c.harga_per_sm3, c.token_aging
        HAVING ISNULL(SUM(ISNULL(t.volume_sm3_final, t.sm3)), 0) < c.min_contract_vol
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
PRINT '✓ Created procedure: sp_early_warning_contract';

GO

-- ========================================
-- FINAL VERIFICATION
-- ========================================
PRINT '';
PRINT '╔════════════════════════════════════════════════════════════════╗';
PRINT '║  INSTALLATION VERIFICATION                                     ║';
PRINT '╚════════════════════════════════════════════════════════════════╝';
PRINT '';

-- Count tables
DECLARE @table_count INT;
SELECT @table_count = COUNT(*) 
FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_NAME IN ('master_rack', 'invoice_bulanan', 'payment_history', 'log_volume_bulanan', 'rack_status_log', 'alert_system');
PRINT 'New Tables Created: ' + CAST(@table_count AS VARCHAR) + ' / 6';

-- Count stored procedures
DECLARE @sp_count INT;
SELECT @sp_count = COUNT(*) 
FROM INFORMATION_SCHEMA.ROUTINES 
WHERE ROUTINE_TYPE = 'PROCEDURE' 
  AND ROUTINE_NAME IN ('sp_get_dashboard_stats_v2', 'sp_detect_tabung_siluman', 'sp_generate_invoice_bulanan', 'sp_early_warning_contract');
PRINT 'Stored Procedures Created: ' + CAST(@sp_count AS VARCHAR) + ' / 4';

-- Count indexes
DECLARE @index_count INT;
SELECT @index_count = COUNT(*) 
FROM sys.indexes 
WHERE name IN (
    'IX_invoice_customer_periode', 'IX_invoice_status', 'IX_payment_invoice',
    'IX_log_volume_customer_periode', 'IX_rack_log_rack', 'IX_rack_log_transaksi',
    'IX_alert_status', 'IX_alert_customer', 'IX_rack_status'
);
PRINT 'Indexes Created: ' + CAST(@index_count AS VARCHAR) + ' / 9';

-- Count master_customer columns
DECLARE @customer_col_count INT;
SELECT @customer_col_count = COUNT(*) 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_NAME = 'master_customer' 
  AND COLUMN_NAME IN ('zona', 'payment_terms', 'token_aging', 'credit_limit', 'current_outstanding', 'min_contract_vol', 'max_contract_vol', 'target_contract_vol', 'pic', 'telpon_fax', 'kereta');
PRINT 'master_customer Columns Added: ' + CAST(@customer_col_count AS VARCHAR) + ' / 11';

-- Count transaksi_pengiriman columns
DECLARE @transaksi_col_count INT;
SELECT @transaksi_col_count = COUNT(*) 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_NAME = 'transaksi_pengiriman' 
  AND COLUMN_NAME IN ('id_rack', 'no_rack', 'volume_sm3_flowmeter', 'volume_sm3_final', 'tekanan_serah_terima', 'tanggal_serah_terima', 'keterangan');
PRINT 'transaksi_pengiriman Columns Added: ' + CAST(@transaksi_col_count AS VARCHAR) + ' / 7';

PRINT '';
PRINT '╔════════════════════════════════════════════════════════════════╗';
PRINT '║  INSTALLATION COMPLETED SUCCESSFULLY!                          ║';
PRINT '║                                                                 ║';
PRINT '║  Next Steps:                                                   ║';
PRINT '║  1. Run SAMPLE_DATA_INSERT.sql for test data                  ║';
PRINT '║  2. Run PREDICTIVE_DELIVERY_SYSTEM.sql for traffic analysis   ║';
PRINT '║  3. Test stored procedures                                     ║';
PRINT '║  4. Access controllers via browser                             ║';
PRINT '║                                                                 ║';
PRINT '║  System Status: READY FOR TESTING ✓                           ║';
PRINT '╚════════════════════════════════════════════════════════════════╝';
PRINT '';

-- Display sample test commands
PRINT '-- QUICK TEST COMMANDS:';
PRINT '';
PRINT '-- Test Dashboard Stats:';
PRINT 'EXEC sp_get_dashboard_stats_v2 @tanggal = CAST(GETDATE() AS DATE);';
PRINT '';
PRINT '-- Test Tabung Siluman:';
PRINT 'EXEC sp_detect_tabung_siluman @threshold_days = 30;';
PRINT '';
PRINT '-- Test Early Warning:';
PRINT 'EXEC sp_early_warning_contract @days_before_month_end = 5;';
PRINT '';
PRINT '-- Test Predictive Delivery (after running PREDICTIVE_DELIVERY_SYSTEM.sql):';
PRINT 'EXEC sp_predict_delivery_schedule @delivery_date = CAST(DATEADD(DAY, 1, GETDATE()) AS DATE), @zona = NULL, @id_customer = NULL, @departure_time = ''08:00'';';
PRINT '';
PRINT '-- Test Invoice Generation (will run after sample data):';
PRINT 'EXEC sp_generate_invoice_bulanan @bulan = ''2026-01-01'', @id_customer = NULL, @created_by = ''ADMIN'';';
PRINT '';
